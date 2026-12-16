<?php

namespace App\Http\Requests\Api;

use App\Enums\JsonTable;
use App\Rules\UniqueJsonUserEmail;
use App\Services\JsonDatabaseService;

class UserRequest extends JsonResourceFormRequest
{
    protected function table(): JsonTable
    {
        return JsonTable::Users;
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function schemaRules(JsonDatabaseService $database): array
    {
        $routeId = $this->route('user');
        $ignoreUserId = is_numeric($routeId) ? (int) $routeId : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', new UniqueJsonUserEmail($database, $ignoreUserId)],
            'password_hash' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:50'],
            'school_or_community' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'total_points' => ['required', 'integer', 'min:0'],
            'badge_level' => ['required', 'string', 'max:100'],
            'avatar_url' => ['required', 'string', 'max:500'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
