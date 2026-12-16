<?php

namespace App\Http\Requests\Api;

use App\Enums\JsonTable;
use App\Rules\JsonRecordExists;
use App\Services\JsonDatabaseService;

class MlPredictionRequest extends JsonResourceFormRequest
{
    protected function table(): JsonTable
    {
        return JsonTable::MlPredictions;
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function schemaRules(JsonDatabaseService $database): array
    {
        return [
            'user_id' => ['required', 'integer', new JsonRecordExists(JsonTable::Users, $database)],
            'waste_item_id' => ['required', 'integer', new JsonRecordExists(JsonTable::WasteItems, $database)],
            'category_id' => ['required', 'integer', new JsonRecordExists(JsonTable::WasteCategories, $database)],
            'input_image_path' => ['required', 'string', 'max:500'],
            'predicted_label' => ['required', 'string', 'max:255'],
            'confidence_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'model_version' => ['required', 'string', 'max:50'],
            'inference_time_ms' => ['required', 'integer', 'min:0'],
            'is_verified' => ['required', 'boolean'],
            'verified_by' => ['present', 'nullable', 'string', 'max:255'],
        ];
    }
}
