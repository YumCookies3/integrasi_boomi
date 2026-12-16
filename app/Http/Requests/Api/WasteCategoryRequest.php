<?php

namespace App\Http\Requests\Api;

use App\Enums\JsonTable;
use App\Services\JsonDatabaseService;

class WasteCategoryRequest extends JsonResourceFormRequest
{
    protected function table(): JsonTable
    {
        return JsonTable::WasteCategories;
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function schemaRules(JsonDatabaseService $database): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'color_hex' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'icon' => ['required', 'string', 'max:100'],
            'bin_color' => ['required', 'string', 'max:50'],
            'is_recyclable' => ['required', 'boolean'],
            'decomposition_unit' => ['required', 'string', 'max:50'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
