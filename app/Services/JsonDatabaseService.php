<?php

namespace App\Services;

use App\Enums\JsonTable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class JsonDatabaseService
{
    public const DISK = 'json_data';

    /**
     * Retrieve all records from the given JSON table sorted deterministically by ID.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function all(JsonTable $table): Collection
    {
        $disk = Storage::disk(self::DISK);

        if (! $disk->exists($table->filename())) {
            return collect();
        }

        $decoded = json_decode($disk->get($table->filename()), true);

        if (! is_array($decoded)) {
            return collect();
        }

        return collect($decoded)
            ->filter(fn (mixed $row): bool => is_array($row))
            ->sortBy(fn (array $row): int => (int) ($row['id'] ?? 0))
            ->values();
    }

    /**
     * Retrieve all records indexed by their integer ID.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function keyById(JsonTable $table): Collection
    {
        return $this->all($table)->keyBy(fn (array $row): int => (int) ($row['id'] ?? 0));
    }

    /**
     * Find a single record by ID.
     *
     * @return array<string, mixed>|null
     */
    public function find(JsonTable $table, int $id): ?array
    {
        return $this->keyById($table)->get($id);
    }

    /**
     * Determine whether a record with the given ID exists in the target JSON file.
     */
    public function exists(JsonTable $table, int $id): bool
    {
        return $this->keyById($table)->has($id);
    }

    /**
     * Determine whether an email address already exists in users.json.
     */
    public function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $normalizedEmail = Str::lower($email);

        return $this->all(JsonTable::Users)->contains(
            function (array $user) use ($normalizedEmail, $ignoreId): bool {
                if ($ignoreId !== null && (int) ($user['id'] ?? 0) === $ignoreId) {
                    return false;
                }

                return Str::lower((string) ($user['email'] ?? '')) === $normalizedEmail;
            }
        );
    }

    /**
     * Create and persist a new record adhering strictly to the 10-field schema + id + timestamps.
     *
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    public function create(JsonTable $table, array $attributes): array
    {
        $records = $this->all($table);
        $nextId = ((int) ($records->max('id') ?? 0)) + 1;
        $timestamp = now()->toISOString();

        $record = $this->formatRecord(
            table: $table,
            id: $nextId,
            attributes: $attributes,
            createdAt: $timestamp,
            updatedAt: $timestamp,
        );

        $records->push($record);
        $this->persist($table, $records);

        return $record;
    }

    /**
     * Update an existing record by ID and persist changes to disk.
     *
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>|null
     */
    public function update(JsonTable $table, int $id, array $attributes): ?array
    {
        $records = $this->all($table);
        $existing = $records->first(fn (array $row): bool => (int) ($row['id'] ?? 0) === $id);

        if ($existing === null) {
            return null;
        }

        $mergedAttributes = [];
        foreach ($table->fields() as $field) {
            $mergedAttributes[$field] = array_key_exists($field, $attributes)
                ? $attributes[$field]
                : ($existing[$field] ?? null);
        }

        $updatedRecord = $this->formatRecord(
            table: $table,
            id: $id,
            attributes: $mergedAttributes,
            createdAt: (string) ($existing['created_at'] ?? now()->toISOString()),
            updatedAt: now()->toISOString(),
        );

        $updatedCollection = $records->map(
            fn (array $row): array => (int) ($row['id'] ?? 0) === $id ? $updatedRecord : $row
        );

        $this->persist($table, $updatedCollection);

        return $updatedRecord;
    }

    /**
     * Delete a record by ID and persist changes to disk.
     */
    public function delete(JsonTable $table, int $id): bool
    {
        $records = $this->all($table);
        $filtered = $records
            ->reject(fn (array $row): bool => (int) ($row['id'] ?? 0) === $id)
            ->values();

        if ($filtered->count() === $records->count()) {
            return false;
        }

        $this->persist($table, $filtered);

        return true;
    }

    /**
     * Replace all records in a JSON file (used for seeding).
     *
     * @param  list<array<string, mixed>>  $records
     */
    public function replaceAll(JsonTable $table, array $records): void
    {
        $normalized = collect($records)->map(function (array $row, int $index) use ($table): array {
            $timestamp = now()->toISOString();

            return $this->formatRecord(
                table: $table,
                id: (int) ($row['id'] ?? ($index + 1)),
                attributes: $row,
                createdAt: (string) ($row['created_at'] ?? $timestamp),
                updatedAt: (string) ($row['updated_at'] ?? $timestamp),
            );
        });

        $this->persist($table, $normalized);
    }

    /**
     * Build the integrated dashboard payload joining waste_items with waste_categories and handling_methods.
     *
     * @return array{
     *     meta: array<string, int|float>,
     *     data: list<array<string, mixed>>
     * }
     */
    public function getIntegratedDashboard(): array
    {
        $categoriesById = $this->keyById(JsonTable::WasteCategories);
        $methodsById = $this->keyById(JsonTable::HandlingMethods);
        $wasteItems = $this->all(JsonTable::WasteItems);
        $challenges = $this->all(JsonTable::Challenges);
        $ecoActions = $this->all(JsonTable::EcoActions);

        $challengesByCategory = $challenges->groupBy(fn (array $challenge): int => (int) ($challenge['category_id'] ?? 0));

        $joinedItems = $wasteItems->map(function (array $item) use ($categoriesById, $methodsById, $challengesByCategory): array {
            $categoryId = (int) ($item['category_id'] ?? 0);
            $methodId = (int) ($item['method_id'] ?? 0);

            return [
                ...$item,
                'category' => $categoriesById->get($categoryId),
                'handling_method' => $methodsById->get($methodId),
                'related_challenges' => $challengesByCategory->get($categoryId, collect())->values()->all(),
            ];
        })->values()->all();

        return [
            'meta' => [
                'total_waste_categories' => $categoriesById->count(),
                'total_handling_methods' => $methodsById->count(),
                'total_waste_items' => $wasteItems->count(),
                'total_users' => $this->all(JsonTable::Users)->count(),
                'total_eco_actions' => $ecoActions->count(),
                'total_eco_weight_kg' => round((float) $ecoActions->sum('weight_kg'), 2),
                'total_challenges' => $challenges->count(),
                'total_user_challenges' => $this->all(JsonTable::UserChallenges)->count(),
                'total_chatbot_logs' => $this->all(JsonTable::ChatbotLogs)->count(),
                'total_ml_predictions' => $this->all(JsonTable::MlPredictions)->count(),
            ],
            'data' => $joinedItems,
        ];
    }

    /**
     * Build a user profile summary joined with eco_actions, user_challenges, chatbot_logs, and ml_predictions.
     *
     * @return array<string, mixed>|null
     */
    public function getUserSummary(int $userId): ?array
    {
        $user = $this->find(JsonTable::Users, $userId);

        if ($user === null) {
            return null;
        }

        $categoriesById = $this->keyById(JsonTable::WasteCategories);
        $itemsById = $this->keyById(JsonTable::WasteItems);
        $methodsById = $this->keyById(JsonTable::HandlingMethods);
        $challengesById = $this->keyById(JsonTable::Challenges);

        $ecoActions = $this->all(JsonTable::EcoActions)
            ->filter(fn (array $row): bool => (int) ($row['user_id'] ?? 0) === $userId)
            ->map(fn (array $action): array => [
                ...$action,
                'waste_item' => $itemsById->get((int) ($action['waste_item_id'] ?? 0)),
                'handling_method' => $methodsById->get((int) ($action['method_id'] ?? 0)),
            ])
            ->values();

        $userChallenges = $this->all(JsonTable::UserChallenges)
            ->filter(fn (array $row): bool => (int) ($row['user_id'] ?? 0) === $userId)
            ->map(function (array $entry) use ($challengesById, $categoriesById): array {
                $challenge = $challengesById->get((int) ($entry['challenge_id'] ?? 0));

                if (is_array($challenge)) {
                    $challenge = [
                        ...$challenge,
                        'category' => $categoriesById->get((int) ($challenge['category_id'] ?? 0)),
                    ];
                }

                return [
                    ...$entry,
                    'challenge' => $challenge,
                ];
            })
            ->values();

        $chatbotLogs = $this->all(JsonTable::ChatbotLogs)
            ->filter(fn (array $row): bool => (int) ($row['user_id'] ?? 0) === $userId)
            ->map(fn (array $log): array => [
                ...$log,
                'waste_item' => $itemsById->get((int) ($log['waste_item_id'] ?? 0)),
            ])
            ->values();

        $mlPredictions = $this->all(JsonTable::MlPredictions)
            ->filter(fn (array $row): bool => (int) ($row['user_id'] ?? 0) === $userId)
            ->map(fn (array $prediction): array => [
                ...$prediction,
                'waste_item' => $itemsById->get((int) ($prediction['waste_item_id'] ?? 0)),
                'category' => $categoriesById->get((int) ($prediction['category_id'] ?? 0)),
            ])
            ->values();

        return [
            ...$user,
            'stats' => [
                'eco_actions_count' => $ecoActions->count(),
                'total_weight_kg' => round((float) $ecoActions->sum('weight_kg'), 2),
                'total_points_earned' => (int) $ecoActions->sum('points_earned'),
                'user_challenges_count' => $userChallenges->count(),
                'completed_challenges_count' => $userChallenges
                    ->filter(fn (array $entry): bool => ($entry['status'] ?? null) === 'completed')
                    ->count(),
                'chatbot_logs_count' => $chatbotLogs->count(),
                'ml_predictions_count' => $mlPredictions->count(),
            ],
            'eco_actions' => $ecoActions->all(),
            'user_challenges' => $userChallenges->all(),
            'chatbot_logs' => $chatbotLogs->all(),
            'ml_predictions' => $mlPredictions->all(),
        ];
    }

    /**
     * Format a record in canonical field order: id, 10 data fields, created_at, updated_at.
     *
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function formatRecord(
        JsonTable $table,
        int $id,
        array $attributes,
        string $createdAt,
        string $updatedAt,
    ): array {
        $record = ['id' => $id];

        foreach ($table->fields() as $field) {
            $record[$field] = $attributes[$field] ?? null;
        }

        $record['created_at'] = $createdAt;
        $record['updated_at'] = $updatedAt;

        return $record;
    }

    /**
     * Persist a collection of records to the JSON file on the configured storage disk.
     *
     * @param  Collection<int, array<string, mixed>>  $records
     */
    private function persist(JsonTable $table, Collection $records): void
    {
        $json = json_encode(
            $records->values()->all(),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION
        );

        Storage::disk(self::DISK)->put($table->filename(), $json."\n");
    }
}
