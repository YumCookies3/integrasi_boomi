<?php

namespace App\Http\Controllers\Api;

use App\Enums\JsonTable;
use App\Http\Requests\Api\ChatbotLogRequest;
use Illuminate\Http\JsonResponse;

class ChatbotLogController extends JsonResourceController
{
    protected function table(): JsonTable
    {
        return JsonTable::ChatbotLogs;
    }

    public function index(): JsonResponse
    {
        return $this->listRecords();
    }

    public function store(ChatbotLogRequest $request): JsonResponse
    {
        return $this->storeRecord($request);
    }

    public function show(string $id): JsonResponse
    {
        return $this->showRecord($id);
    }

    public function update(ChatbotLogRequest $request, string $id): JsonResponse
    {
        return $this->updateRecord($request, $id);
    }

    public function destroy(string $id): JsonResponse
    {
        return $this->destroyRecord($id);
    }
}
