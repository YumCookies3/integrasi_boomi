<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Enums\JsonTable;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class JsonResourceCrudTest extends TestCase
{
    /**
     * @return array<string, array{
     *     endpoint: string,
     *     table: JsonTable,
     *     seededCount: int,
     *     validPayload: array<string, mixed>,
     *     updatePayload: array<string, mixed>,
     *     missingField: string
     * }>
     */
    public static function resourceCrudProvider(): array
    {
        return [
            'waste-categories' => [
                'endpoint' => '/api/waste-categories',
                'table' => JsonTable::WasteCategories,
                'seededCount' => 4,
                'validPayload' => [
                    'name' => 'Logam & Kaleng',
                    'slug' => 'logam-dan-kaleng',
                    'description' => 'Kaleng minuman aluminium dan kemasan logam rumah tangga.',
                    'color_hex' => '#64748B',
                    'icon' => 'can',
                    'bin_color' => 'Abu-abu',
                    'is_recyclable' => true,
                    'decomposition_unit' => 'tahun',
                    'sort_order' => 5,
                    'is_active' => true,
                ],
                'updatePayload' => [
                    'bin_color' => 'Perak',
                    'sort_order' => 6,
                ],
                'missingField' => 'color_hex',
            ],
            'handling-methods' => [
                'endpoint' => '/api/handling-methods',
                'table' => JsonTable::HandlingMethods,
                'seededCount' => 4,
                'validPayload' => [
                    'name' => 'Press Kaleng Aluminium',
                    'slug' => 'press-kaleng-aluminium',
                    'short_guide' => 'Bilas dan pipihkan kaleng aluminium sebelum disetor.',
                    'steps' => ['Bilas bagian dalam kaleng.', 'Pipihkan kaleng secara vertikal.'],
                    'tools_needed' => ['Air bersih', 'Alat press kaleng'],
                    'difficulty_level' => 'easy',
                    'eco_impact_score' => 90,
                    'estimated_time' => '10 menit',
                    'icon' => 'hammer',
                    'is_active' => true,
                ],
                'updatePayload' => [
                    'eco_impact_score' => 94,
                    'difficulty_level' => 'medium',
                ],
                'missingField' => 'steps',
            ],
            'waste-items' => [
                'endpoint' => '/api/waste-items',
                'table' => JsonTable::WasteItems,
                'seededCount' => 4,
                'validPayload' => [
                    'category_id' => 1,
                    'method_id' => 1,
                    'nama' => 'Gelas Plastik PP',
                    'durasi' => 250,
                    'satuan' => 'tahun',
                    'risk_level' => 'medium',
                    'impact_summary' => 'Menumpuk di saluran drainase kota bila tidak dipilah.',
                    'image_url' => '/images/waste/gelas-pp.png',
                    'is_hazardous' => false,
                    'is_active' => true,
                ],
                'updatePayload' => [
                    'nama' => 'Gelas Plastik PP Bersih',
                    'durasi' => 300,
                ],
                'missingField' => 'impact_summary',
            ],
            'users' => [
                'endpoint' => '/api/users',
                'table' => JsonTable::Users,
                'seededCount' => 3,
                'validPayload' => [
                    'name' => 'Budi Santoso',
                    'email' => 'budi.santoso@sampahpintar.id',
                    'password_hash' => '$2y$12$examplehashedpasswordvalue1234567890',
                    'role' => 'student',
                    'school_or_community' => 'SMA Negeri 3 Palembang',
                    'city' => 'Palembang',
                    'total_points' => 150,
                    'badge_level' => 'Eco Starter',
                    'avatar_url' => '/images/avatars/budi.png',
                    'is_active' => true,
                ],
                'updatePayload' => [
                    'total_points' => 320,
                    'badge_level' => 'Green Guardian',
                ],
                'missingField' => 'school_or_community',
            ],
            'eco-actions' => [
                'endpoint' => '/api/eco-actions',
                'table' => JsonTable::EcoActions,
                'seededCount' => 3,
                'validPayload' => [
                    'user_id' => 1,
                    'waste_item_id' => 1,
                    'method_id' => 1,
                    'weight_kg' => 1.8,
                    'points_earned' => 90,
                    'action_date' => '2026-12-10',
                    'location' => 'Bank Sampah Unit Talang Semut',
                    'proof_image_url' => '/images/proofs/setor-004.jpg',
                    'verification_status' => 'verified',
                    'notes' => null,
                ],
                'updatePayload' => [
                    'verification_status' => 'approved',
                    'notes' => 'Diverifikasi oleh koordinator lapangan.',
                ],
                'missingField' => 'notes',
            ],
            'challenges' => [
                'endpoint' => '/api/challenges',
                'table' => JsonTable::Challenges,
                'seededCount' => 3,
                'validPayload' => [
                    'category_id' => 3,
                    'title' => 'Pilah Kardus Sekolah',
                    'description' => 'Kumpulkan 10 kg kardus kering dari kegiatan sekolah.',
                    'target_kg' => 10.0,
                    'reward_points' => 350,
                    'badge_reward' => 'Paper Saver',
                    'start_date' => '2026-12-10',
                    'end_date' => '2026-12-25',
                    'difficulty' => 'easy',
                    'is_active' => true,
                ],
                'updatePayload' => [
                    'reward_points' => 400,
                ],
                'missingField' => 'badge_reward',
            ],
            'user-challenges' => [
                'endpoint' => '/api/user-challenges',
                'table' => JsonTable::UserChallenges,
                'seededCount' => 3,
                'validPayload' => [
                    'user_id' => 3,
                    'challenge_id' => 2,
                    'progress_kg' => 2.0,
                    'completion_percentage' => 25.0,
                    'status' => 'in_progress',
                    'completed_at' => null,
                    'reward_claimed' => false,
                    'streak_days' => 3,
                    'rank_position' => null,
                    'notes' => null,
                ],
                'updatePayload' => [
                    'progress_kg' => 7.5,
                    'completion_percentage' => 93.75,
                    'status' => 'in_progress',
                ],
                'missingField' => 'completed_at',
            ],
            'chatbot-logs' => [
                'endpoint' => '/api/chatbot-logs',
                'table' => JsonTable::ChatbotLogs,
                'seededCount' => 3,
                'validPayload' => [
                    'user_id' => 2,
                    'waste_item_id' => 3,
                    'session_id' => 'sess-sp-20261210-99',
                    'user_message' => 'Apakah kardus berminyak bekas pizza bisa didaur ulang?',
                    'bot_response' => 'Bagian kardus yang terkena minyak sebaiknya dipotong dan dikomposkan, sedangkan bagian kering tetap dapat didaur ulang.',
                    'intent' => 'ask_contamination_rule',
                    'confidence_score' => 0.95,
                    'response_time_ms' => 280,
                    'is_helpful' => true,
                    'language' => 'id',
                ],
                'updatePayload' => [
                    'is_helpful' => false,
                ],
                'missingField' => 'intent',
            ],
            'ml-predictions' => [
                'endpoint' => '/api/ml-predictions',
                'table' => JsonTable::MlPredictions,
                'seededCount' => 3,
                'validPayload' => [
                    'user_id' => 3,
                    'waste_item_id' => 2,
                    'category_id' => 2,
                    'input_image_path' => 'uploads/scans/scan-organik-004.jpg',
                    'predicted_label' => 'Sisa Sayuran & Kulit Buah',
                    'confidence_score' => 0.92,
                    'model_version' => 'mobilenetv3-sampah-v2.1',
                    'inference_time_ms' => 81,
                    'is_verified' => false,
                    'verified_by' => null,
                ],
                'updatePayload' => [
                    'is_verified' => true,
                    'verified_by' => 'Nadia Kusuma',
                ],
                'missingField' => 'verified_by',
            ],
        ];
    }

    /**
     * @return array<string, array{
     *     endpoint: string,
     *     payload: array<string, mixed>,
     *     invalidField: string,
     *     expectedMessage: string
     * }>
     */
    public static function invalidForeignKeyProvider(): array
    {
        return [
            'waste-items invalid category_id' => [
                'endpoint' => '/api/waste-items',
                'payload' => [
                    'category_id' => 999,
                    'method_id' => 1,
                    'nama' => 'Botol Kaca',
                    'durasi' => 1000,
                    'satuan' => 'tahun',
                    'risk_level' => 'medium',
                    'impact_summary' => 'Pecahan kaca berbahaya bagi petugas pengangkut.',
                    'image_url' => '/images/waste/botol-kaca.png',
                    'is_hazardous' => false,
                    'is_active' => true,
                ],
                'invalidField' => 'category_id',
                'expectedMessage' => 'The selected category id does not exist in waste_categories.',
            ],
            'eco-actions invalid user_id' => [
                'endpoint' => '/api/eco-actions',
                'payload' => [
                    'user_id' => 999,
                    'waste_item_id' => 1,
                    'method_id' => 1,
                    'weight_kg' => 1.5,
                    'points_earned' => 75,
                    'action_date' => '2026-12-10',
                    'location' => 'Bank Sampah Unit',
                    'proof_image_url' => '/images/proofs/test.jpg',
                    'verification_status' => 'pending',
                    'notes' => null,
                ],
                'invalidField' => 'user_id',
                'expectedMessage' => 'The selected user id does not exist in users.',
            ],
            'challenges invalid category_id' => [
                'endpoint' => '/api/challenges',
                'payload' => [
                    'category_id' => 999,
                    'title' => 'Challenge Baru',
                    'description' => 'Deskripsi challenge.',
                    'target_kg' => 5.0,
                    'reward_points' => 100,
                    'badge_reward' => 'Starter',
                    'start_date' => '2026-12-10',
                    'end_date' => '2026-12-20',
                    'difficulty' => 'easy',
                    'is_active' => true,
                ],
                'invalidField' => 'category_id',
                'expectedMessage' => 'The selected category id does not exist in waste_categories.',
            ],
            'user-challenges invalid challenge_id' => [
                'endpoint' => '/api/user-challenges',
                'payload' => [
                    'user_id' => 1,
                    'challenge_id' => 999,
                    'progress_kg' => 1.0,
                    'completion_percentage' => 20.0,
                    'status' => 'in_progress',
                    'completed_at' => null,
                    'reward_claimed' => false,
                    'streak_days' => 1,
                    'rank_position' => null,
                    'notes' => null,
                ],
                'invalidField' => 'challenge_id',
                'expectedMessage' => 'The selected challenge id does not exist in challenges.',
            ],
            'chatbot-logs invalid waste_item_id' => [
                'endpoint' => '/api/chatbot-logs',
                'payload' => [
                    'user_id' => 1,
                    'waste_item_id' => 999,
                    'session_id' => 'sess-001',
                    'user_message' => 'Halo bot',
                    'bot_response' => 'Halo juga',
                    'intent' => 'greeting',
                    'confidence_score' => 0.99,
                    'response_time_ms' => 120,
                    'is_helpful' => true,
                    'language' => 'id',
                ],
                'invalidField' => 'waste_item_id',
                'expectedMessage' => 'The selected waste item id does not exist in waste_items.',
            ],
            'ml-predictions invalid category_id' => [
                'endpoint' => '/api/ml-predictions',
                'payload' => [
                    'user_id' => 1,
                    'waste_item_id' => 1,
                    'category_id' => 999,
                    'input_image_path' => 'uploads/test.jpg',
                    'predicted_label' => 'Botol PET',
                    'confidence_score' => 0.88,
                    'model_version' => 'v1.0',
                    'inference_time_ms' => 55,
                    'is_verified' => false,
                    'verified_by' => null,
                ],
                'invalidField' => 'category_id',
                'expectedMessage' => 'The selected category id does not exist in waste_categories.',
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $validPayload
     * @param  array<string, mixed>  $updatePayload
     */
    #[DataProvider('resourceCrudProvider')]
    public function test_lists_all_records_for_resource_and_returns_200(
        string $endpoint,
        JsonTable $table,
        int $seededCount,
        array $validPayload,
        array $updatePayload,
        string $missingField,
    ): void {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();

        $response = $this->getJson($endpoint);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('count', $seededCount)
            ->assertJsonCount($seededCount, 'data');
    }

    /**
     * @param  array<string, mixed>  $validPayload
     * @param  array<string, mixed>  $updatePayload
     */
    #[DataProvider('resourceCrudProvider')]
    public function test_shows_single_record_by_id_and_returns_200(
        string $endpoint,
        JsonTable $table,
        int $seededCount,
        array $validPayload,
        array $updatePayload,
        string $missingField,
    ): void {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();

        $response = $this->getJson("{$endpoint}/1");

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', 1);
    }

    /**
     * @param  array<string, mixed>  $validPayload
     * @param  array<string, mixed>  $updatePayload
     */
    #[DataProvider('resourceCrudProvider')]
    public function test_returns_404_when_record_does_not_exist(
        string $endpoint,
        JsonTable $table,
        int $seededCount,
        array $validPayload,
        array $updatePayload,
        string $missingField,
    ): void {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();

        $response = $this->getJson("{$endpoint}/999");

        $response->assertNotFound()
            ->assertJsonPath('status', 'error');
    }

    /**
     * @param  array<string, mixed>  $validPayload
     * @param  array<string, mixed>  $updatePayload
     */
    #[DataProvider('resourceCrudProvider')]
    public function test_valid_payload_creates_record_with_exact_10_field_schema_and_returns_201(
        string $endpoint,
        JsonTable $table,
        int $seededCount,
        array $validPayload,
        array $updatePayload,
        string $missingField,
    ): void {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();
        $this->travelTo('2026-12-10 05:00:00');
        $expectedId = $seededCount + 1;

        $response = $this->postJson($endpoint, $validPayload);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', $expectedId)
            ->assertJsonPath('data.created_at', '2026-12-10T05:00:00.000000Z');

        $persistedRecords = json_decode(Storage::disk('json_data')->get($table->filename()), true);
        $this->assertCount($expectedId, $persistedRecords);
        $createdRecord = $persistedRecords[$seededCount];
        $this->assertSame(['id', ...$table->fields(), 'created_at', 'updated_at'], array_keys($createdRecord));
    }

    /**
     * @param  array<string, mixed>  $validPayload
     * @param  array<string, mixed>  $updatePayload
     */
    #[DataProvider('resourceCrudProvider')]
    public function test_returns_422_and_does_not_persist_when_required_schema_field_is_missing(
        string $endpoint,
        JsonTable $table,
        int $seededCount,
        array $validPayload,
        array $updatePayload,
        string $missingField,
    ): void {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();
        $beforeContent = Storage::disk('json_data')->get($table->filename());
        unset($validPayload[$missingField]);

        $response = $this->postJson($endpoint, $validPayload);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([$missingField]);
        $this->assertSame($beforeContent, Storage::disk('json_data')->get($table->filename()));
    }

    /**
     * @param  array<string, mixed>  $validPayload
     * @param  array<string, mixed>  $updatePayload
     */
    #[DataProvider('resourceCrudProvider')]
    public function test_updates_record_persists_changes_to_json_and_returns_200(
        string $endpoint,
        JsonTable $table,
        int $seededCount,
        array $validPayload,
        array $updatePayload,
        string $missingField,
    ): void {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();
        $this->travelTo('2026-12-10 06:30:00');

        $response = $this->putJson("{$endpoint}/1", $updatePayload);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', 1)
            ->assertJsonPath('data.updated_at', '2026-12-10T06:30:00.000000Z');

        $persistedRecords = json_decode(Storage::disk('json_data')->get($table->filename()), true);
        $updatedRecord = $persistedRecords[0];
        foreach ($updatePayload as $field => $expectedValue) {
            $this->assertSame($expectedValue, $updatedRecord[$field]);
        }
    }

    /**
     * @param  array<string, mixed>  $validPayload
     * @param  array<string, mixed>  $updatePayload
     */
    #[DataProvider('resourceCrudProvider')]
    public function test_deletes_record_persists_removal_to_json_and_returns_200(
        string $endpoint,
        JsonTable $table,
        int $seededCount,
        array $validPayload,
        array $updatePayload,
        string $missingField,
    ): void {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();

        $response = $this->deleteJson("{$endpoint}/1");

        $response->assertOk()
            ->assertJsonPath('status', 'success');

        $persistedRecords = json_decode(Storage::disk('json_data')->get($table->filename()), true);
        $this->assertCount($seededCount - 1, $persistedRecords);
        $this->assertNotContains(1, array_column($persistedRecords, 'id'));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    #[DataProvider('invalidForeignKeyProvider')]
    public function test_returns_422_when_foreign_key_reference_does_not_exist(
        string $endpoint,
        array $payload,
        string $invalidField,
        string $expectedMessage,
    ): void {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();

        $response = $this->postJson($endpoint, $payload);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([$invalidField => $expectedMessage]);
    }

    public function test_returns_422_when_creating_user_with_duplicate_email(): void
    {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();

        $response = $this->postJson('/api/users', [
            'name' => 'Duplikat Rani',
            'email' => 'rani.putri@sampahpintar.id',
            'password_hash' => 'hash123',
            'role' => 'student',
            'school_or_community' => 'SMAN 1',
            'city' => 'Palembang',
            'total_points' => 0,
            'badge_level' => 'Starter',
            'avatar_url' => '/images/avatars/default.png',
            'is_active' => true,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email' => 'The email has already been taken.']);
    }

    public function test_allows_updating_user_with_same_existing_email_and_returns_200(): void
    {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();

        $response = $this->putJson('/api/users/1', [
            'email' => 'rani.putri@sampahpintar.id',
            'total_points' => 900,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.total_points', 900);
    }

    public function test_returns_422_when_challenge_end_date_precedes_start_date(): void
    {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();

        $response = $this->postJson('/api/challenges', [
            'category_id' => 1,
            'title' => 'Challenge Tanggal Salah',
            'description' => 'Tanggal selesai sebelum tanggal mulai.',
            'target_kg' => 5.0,
            'reward_points' => 200,
            'badge_reward' => 'Tester',
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-10',
            'difficulty' => 'easy',
            'is_active' => true,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'end_date' => 'The end date field must be a date after or equal to start date.',
            ]);
    }

    public function test_returns_422_json_on_api_routes_even_without_accept_json_header(): void
    {
        Storage::fake('json_data');

        $response = $this->post('/api/waste-categories', []);

        $response->assertUnprocessable()
            ->assertHeader('content-type', 'application/json')
            ->assertJsonValidationErrors(['name', 'slug', 'color_hex']);
    }

    public function test_returns_422_when_update_payload_contains_no_valid_schema_fields(): void
    {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();

        $response = $this->putJson('/api/waste-categories/1', [
            'unknown_field' => 'invalid',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'payload' => 'At least one valid schema field must be provided for update.',
            ]);
    }
}
