<?php

namespace App\Http\Requests\Api;

use App\Enums\JsonTable;
use App\Rules\JsonRecordExists;
use App\Services\JsonDatabaseService;

class WasteItemRequest extends JsonResourceFormRequest
{
    protected function table(): JsonTable
    {
        return JsonTable::WasteItems;
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function schemaRules(JsonDatabaseService $database): array
    {
        return [
            'category_id' => ['required', 'integer', new JsonRecordExists(JsonTable::WasteCategories, $database)],
            'method_id' => ['required', 'integer', new JsonRecordExists(JsonTable::HandlingMethods, $database)],
            'nama' => ['required', 'string', 'max:255'],
            'durasi' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:50'],
            'risk_level' => ['required', 'string', 'max:50'],
            'impact_summary' => ['required', 'string'],
            'image_url' => ['required', 'string', 'max:500'],
            'is_hazardous' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
