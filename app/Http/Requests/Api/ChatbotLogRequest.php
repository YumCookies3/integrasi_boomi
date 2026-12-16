<?php

namespace App\Http\Requests\Api;

use App\Enums\JsonTable;
use App\Rules\JsonRecordExists;
use App\Services\JsonDatabaseService;

class ChatbotLogRequest extends JsonResourceFormRequest
{
    protected function table(): JsonTable
    {
        return JsonTable::ChatbotLogs;
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function schemaRules(JsonDatabaseService $database): array
    {
        return [
            'user_id' => ['required', 'integer', new JsonRecordExists(JsonTable::Users, $database)],
            'waste_item_id' => ['required', 'integer', new JsonRecordExists(JsonTable::WasteItems, $database)],
            'session_id' => ['required', 'string', 'max:100'],
            'user_message' => ['required', 'string'],
            'bot_response' => ['required', 'string'],
            'intent' => ['required', 'string', 'max:100'],
            'confidence_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'response_time_ms' => ['required', 'integer', 'min:0'],
            'is_helpful' => ['required', 'boolean'],
            'language' => ['required', 'string', 'max:20'],
        ];
    }
}
