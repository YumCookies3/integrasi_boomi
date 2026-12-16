<?php

namespace App\Enums;

enum JsonTable: string
{
    case WasteCategories = 'waste_categories';
    case WasteItems = 'waste_items';
    case HandlingMethods = 'handling_methods';
    case Users = 'users';
    case EcoActions = 'eco_actions';
    case Challenges = 'challenges';
    case UserChallenges = 'user_challenges';
    case ChatbotLogs = 'chatbot_logs';
    case MlPredictions = 'ml_predictions';

    public function filename(): string
    {
        return "{$this->value}.json";
    }

    public function label(): string
    {
        return match ($this) {
            self::WasteCategories => 'Waste category',
            self::WasteItems => 'Waste item',
            self::HandlingMethods => 'Handling method',
            self::Users => 'User',
            self::EcoActions => 'Eco action',
            self::Challenges => 'Challenge',
            self::UserChallenges => 'User challenge',
            self::ChatbotLogs => 'Chatbot log',
            self::MlPredictions => 'ML prediction',
        };
    }

    /**
     * Return the 10 data fields defined by the 90-field PRD schema for this JSON file.
     *
     * @return list<string>
     */
    public function fields(): array
    {
        return match ($this) {
            self::WasteCategories => [
                'name',
                'slug',
                'description',
                'color_hex',
                'icon',
                'bin_color',
                'is_recyclable',
                'decomposition_unit',
                'sort_order',
                'is_active',
            ],
            self::WasteItems => [
                'category_id',
                'method_id',
                'nama',
                'durasi',
                'satuan',
                'risk_level',
                'impact_summary',
                'image_url',
                'is_hazardous',
                'is_active',
            ],
            self::HandlingMethods => [
                'name',
                'slug',
                'short_guide',
                'steps',
                'tools_needed',
                'difficulty_level',
                'eco_impact_score',
                'estimated_time',
                'icon',
                'is_active',
            ],
            self::Users => [
                'name',
                'email',
                'password_hash',
                'role',
                'school_or_community',
                'city',
                'total_points',
                'badge_level',
                'avatar_url',
                'is_active',
            ],
            self::EcoActions => [
                'user_id',
                'waste_item_id',
                'method_id',
                'weight_kg',
                'points_earned',
                'action_date',
                'location',
                'proof_image_url',
                'verification_status',
                'notes',
            ],
            self::Challenges => [
                'category_id',
                'title',
                'description',
                'target_kg',
                'reward_points',
                'badge_reward',
                'start_date',
                'end_date',
                'difficulty',
                'is_active',
            ],
            self::UserChallenges => [
                'user_id',
                'challenge_id',
                'progress_kg',
                'completion_percentage',
                'status',
                'completed_at',
                'reward_claimed',
                'streak_days',
                'rank_position',
                'notes',
            ],
            self::ChatbotLogs => [
                'user_id',
                'waste_item_id',
                'session_id',
                'user_message',
                'bot_response',
                'intent',
                'confidence_score',
                'response_time_ms',
                'is_helpful',
                'language',
            ],
            self::MlPredictions => [
                'user_id',
                'waste_item_id',
                'category_id',
                'input_image_path',
                'predicted_label',
                'confidence_score',
                'model_version',
                'inference_time_ms',
                'is_verified',
                'verified_by',
            ],
        };
    }

    /**
     * Return foreign key mappings (`column => target JsonTable`) for this JSON file.
     *
     * @return array<string, self>
     */
    public function foreignKeys(): array
    {
        return match ($this) {
            self::WasteItems => [
                'category_id' => self::WasteCategories,
                'method_id' => self::HandlingMethods,
            ],
            self::EcoActions => [
                'user_id' => self::Users,
                'waste_item_id' => self::WasteItems,
                'method_id' => self::HandlingMethods,
            ],
            self::Challenges => [
                'category_id' => self::WasteCategories,
            ],
            self::UserChallenges => [
                'user_id' => self::Users,
                'challenge_id' => self::Challenges,
            ],
            self::ChatbotLogs => [
                'user_id' => self::Users,
                'waste_item_id' => self::WasteItems,
            ],
            self::MlPredictions => [
                'user_id' => self::Users,
                'waste_item_id' => self::WasteItems,
                'category_id' => self::WasteCategories,
            ],
            default => [],
        };
    }
}
