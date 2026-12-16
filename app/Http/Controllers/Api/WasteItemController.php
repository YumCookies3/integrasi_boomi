<?php

namespace App\Http\Controllers\Api;

use App\Enums\JsonTable;
use App\Http\Requests\Api\WasteItemRequest;
use Illuminate\Http\JsonResponse;

class WasteItemController extends JsonResourceController
{
    protected function table(): JsonTable
    {
        return JsonTable::WasteItems;
    }

    public function index(): JsonResponse
    {
        return $this->listRecords();
    }

    public function store(WasteItemRequest $request): JsonResponse
    {
        return $this->storeRecord($request);
    }

    public function show(string $id): JsonResponse
    {
        return $this->showRecord($id);
    }

    public function update(WasteItemRequest $request, string $id): JsonResponse
    {
        return $this->updateRecord($request, $id);
    }

    public function destroy(string $id): JsonResponse
    {
        return $this->destroyRecord($id);
    }
}
