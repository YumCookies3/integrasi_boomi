<?php

namespace App\Http\Requests\Api;

use App\Enums\JsonTable;
use App\Rules\JsonRecordExists;
use App\Services\JsonDatabaseService;

class EcoActionRequest extends JsonResourceFormRequest
{
    protected function table(): JsonTable
    {
        return JsonTable::EcoActions;
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function schemaRules(JsonDatabaseService $database): array
    {
        return [
            'user_id' => ['required', 'integer', new JsonRecordExists(JsonTable::Users, $database)],
            'waste_item_id' => ['required', 'integer', new JsonRecordExists(JsonTable::WasteItems, $database)],
            'method_id' => ['required', 'integer', new JsonRecordExists(JsonTable::HandlingMethods, $database)],
            'weight_kg' => ['required', 'numeric', 'gt:0'],
            'points_earned' => ['required', 'integer', 'min:0'],
            'action_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'proof_image_url' => ['required', 'string', 'max:500'],
            'verification_status' => ['required', 'string', 'max:50'],
            'notes' => ['present', 'nullable', 'string'],
        ];
    }
}
