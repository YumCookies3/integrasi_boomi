<?php

namespace App\Http\Controllers\Api;

use App\Enums\JsonTable;
use App\Http\Requests\Api\EcoActionRequest;
use Illuminate\Http\JsonResponse;

class EcoActionController extends JsonResourceController
{
    protected function table(): JsonTable
    {
        return JsonTable::EcoActions;
    }

    public function index(): JsonResponse
    {
        return $this->listRecords();
    }

    public function store(EcoActionRequest $request): JsonResponse
    {
        return $this->storeRecord($request);
    }

    public function show(string $id): JsonResponse
    {
        return $this->showRecord($id);
    }

    public function update(EcoActionRequest $request, string $id): JsonResponse
    {
        return $this->updateRecord($request, $id);
    }

    public function destroy(string $id): JsonResponse
    {
        return $this->destroyRecord($id);
    }
}
