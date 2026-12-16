<?php

namespace Tests\Feature\Http\Controllers\Api;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class IntegratedControllerTest extends TestCase
{
    public function test_dashboard_endpoint_returns_waste_items_joined_with_categories_methods_and_challenges(): void
    {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();

        $response = $this->getJson('/api/integrated/dashboard');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('meta.total_waste_categories', 4)
            ->assertJsonPath('meta.total_handling_methods', 4)
            ->assertJsonPath('meta.total_waste_items', 4)
            ->assertJsonPath('meta.total_users', 3)
            ->assertJsonPath('meta.total_eco_actions', 3)
            ->assertJsonPath('meta.total_challenges', 3)
            ->assertJsonPath('meta.total_user_challenges', 3)
            ->assertJsonPath('meta.total_chatbot_logs', 3)
            ->assertJsonPath('meta.total_ml_predictions', 3)
            ->assertJsonPath('data.0.nama', 'Botol Plastik PET')
            ->assertJsonPath('data.0.category.name', 'Sampah Plastik')
            ->assertJsonPath('data.0.handling_method.name', 'Ecobrick & Daur Ulang PET')
            ->assertJsonPath('data.0.related_challenges.0.title', 'Tantangan Bebas Botol Plastik 30 Hari');
    }

    public function test_user_summary_endpoint_joins_user_with_eco_actions_challenges_chatbot_logs_and_ml_predictions(): void
    {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();

        $response = $this->getJson('/api/integrated/users/1/summary');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', 1)
            ->assertJsonPath('data.name', 'Rani Putri')
            ->assertJsonPath('data.stats.eco_actions_count', 2)
            ->assertJsonPath('data.stats.total_weight_kg', 6.5)
            ->assertJsonPath('data.stats.total_points_earned', 285)
            ->assertJsonPath('data.stats.user_challenges_count', 2)
            ->assertJsonPath('data.stats.completed_challenges_count', 1)
            ->assertJsonPath('data.stats.chatbot_logs_count', 2)
            ->assertJsonPath('data.stats.ml_predictions_count', 2)
            ->assertJsonPath('data.eco_actions.0.waste_item.nama', 'Botol Plastik PET')
            ->assertJsonPath('data.eco_actions.0.handling_method.slug', 'ecobrick-daur-ulang-pet')
            ->assertJsonPath('data.user_challenges.0.challenge.title', 'Tantangan Bebas Botol Plastik 30 Hari')
            ->assertJsonPath('data.user_challenges.0.challenge.category.slug', 'sampah-plastik')
            ->assertJsonPath('data.chatbot_logs.0.waste_item.nama', 'Botol Plastik PET')
            ->assertJsonPath('data.ml_predictions.0.category.name', 'Sampah Plastik');
    }

    public function test_user_summary_returns_404_when_user_does_not_exist(): void
    {
        Storage::fake('json_data');
        $this->artisan('json-db:seed')->assertSuccessful();

        $response = $this->getJson('/api/integrated/users/999/summary');

        $response->assertNotFound()
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('message', 'User not found.');
    }
}
