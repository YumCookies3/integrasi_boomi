<?php

namespace App\Http\Requests\Api;

use App\Enums\JsonTable;
use App\Rules\JsonRecordExists;
use App\Services\JsonDatabaseService;
use Illuminate\Validation\Validator;

class ChallengeRequest extends JsonResourceFormRequest
{
    protected function table(): JsonTable
    {
        return JsonTable::Challenges;
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function schemaRules(JsonDatabaseService $database): array
    {
        return [
            'category_id' => ['required', 'integer', new JsonRecordExists(JsonTable::WasteCategories, $database)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'target_kg' => ['required', 'numeric', 'gt:0'],
            'reward_points' => ['required', 'integer', 'min:0'],
            'badge_reward' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'difficulty' => ['required', 'string', 'max:50'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return list<callable(Validator): void>
     */
    protected function additionalAfterCallbacks(JsonDatabaseService $database): array
    {
        return [
            function (Validator $validator) use ($database): void {
                if ($validator->errors()->hasAny(['start_date', 'end_date'])) {
                    return;
                }

                $routeId = $this->route('challenge');
                $existing = is_numeric($routeId)
                    ? $database->find(JsonTable::Challenges, (int) $routeId)
                    : null;

                $startDate = $this->input('start_date') ?? ($existing['start_date'] ?? null);
                $endDate = $this->input('end_date') ?? ($existing['end_date'] ?? null);

                if (! is_string($startDate) || ! is_string($endDate)) {
                    return;
                }

                if (strtotime($endDate) < strtotime($startDate)) {
                    $validator->errors()->add(
                        'end_date',
                        'The end date field must be a date after or equal to start date.'
                    );
                }
            },
        ];
    }
}
