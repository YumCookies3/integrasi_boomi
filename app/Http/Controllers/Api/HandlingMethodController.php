<?php

namespace App\Http\Controllers\Api;

use App\Enums\JsonTable;
use App\Http\Requests\Api\HandlingMethodRequest;
use Illuminate\Http\JsonResponse;

class HandlingMethodController extends JsonResourceController
{
    protected function table(): JsonTable
    {
        return JsonTable::HandlingMethods;
    }

    public function index(): JsonResponse
    {
        return $this->listRecords();
    }

    public function store(HandlingMethodRequest $request): JsonResponse
    {
        return $this->storeRecord($request);
    }

    public function show(string $id): JsonResponse
    {
        return $this->showRecord($id);
    }

    public function update(HandlingMethodRequest $request, string $id): JsonResponse
    {
        return $this->updateRecord($request, $id);
    }

    public function destroy(string $id): JsonResponse
    {
        return $this->destroyRecord($id);
    }
}
