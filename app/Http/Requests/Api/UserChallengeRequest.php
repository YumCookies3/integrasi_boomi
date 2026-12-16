<?php

namespace App\Http\Requests\Api;

use App\Enums\JsonTable;
use App\Rules\JsonRecordExists;
use App\Services\JsonDatabaseService;

class UserChallengeRequest extends JsonResourceFormRequest
{
    protected function table(): JsonTable
    {
        return JsonTable::UserChallenges;
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function schemaRules(JsonDatabaseService $database): array
    {
        return [
            'user_id' => ['required', 'integer', new JsonRecordExists(JsonTable::Users, $database)],
            'challenge_id' => ['required', 'integer', new JsonRecordExists(JsonTable::Challenges, $database)],
            'progress_kg' => ['required', 'numeric', 'min:0'],
            'completion_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'status' => ['required', 'string', 'max:50'],
            'completed_at' => ['present', 'nullable', 'date'],
            'reward_claimed' => ['required', 'boolean'],
            'streak_days' => ['required', 'integer', 'min:0'],
            'rank_position' => ['present', 'nullable', 'integer', 'min:1'],
            'notes' => ['present', 'nullable', 'string'],
        ];
    }
}
