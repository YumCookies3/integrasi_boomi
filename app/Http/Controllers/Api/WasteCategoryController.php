<?php

namespace App\Http\Controllers\Api;

use App\Enums\JsonTable;
use App\Http\Requests\Api\WasteCategoryRequest;
use Illuminate\Http\JsonResponse;

class WasteCategoryController extends JsonResourceController
{
    protected function table(): JsonTable
    {
        return JsonTable::WasteCategories;
    }

    public function index(): JsonResponse
    {
        return $this->listRecords();
    }

    public function store(WasteCategoryRequest $request): JsonResponse
    {
        return $this->storeRecord($request);
    }

    public function show(string $id): JsonResponse
    {
        return $this->showRecord($id);
    }

    public function update(WasteCategoryRequest $request, string $id): JsonResponse
    {
        return $this->updateRecord($request, $id);
    }

    public function destroy(string $id): JsonResponse
    {
        return $this->destroyRecord($id);
    }
}
