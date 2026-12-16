<?php

namespace App\Http\Requests\Api;

use App\Enums\JsonTable;
use App\Rules\StringOrNumeric;
use App\Rules\StringOrStringList;
use App\Services\JsonDatabaseService;

class HandlingMethodRequest extends JsonResourceFormRequest
{
    protected function table(): JsonTable
    {
        return JsonTable::HandlingMethods;
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function schemaRules(JsonDatabaseService $database): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'short_guide' => ['required', 'string'],
            'steps' => ['required', new StringOrStringList],
            'tools_needed' => ['required', new StringOrStringList],
            'difficulty_level' => ['required', 'string', 'max:50'],
            'eco_impact_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'estimated_time' => ['required', new StringOrNumeric],
            'icon' => ['required', 'string', 'max:100'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
