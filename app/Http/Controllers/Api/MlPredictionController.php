<?php

namespace App\Http\Controllers\Api;

use App\Enums\JsonTable;
use App\Http\Requests\Api\MlPredictionRequest;
use Illuminate\Http\JsonResponse;

class MlPredictionController extends JsonResourceController
{
    protected function table(): JsonTable
    {
        return JsonTable::MlPredictions;
    }

    public function index(): JsonResponse
    {
        return $this->listRecords();
    }

    public function store(MlPredictionRequest $request): JsonResponse
    {
        return $this->storeRecord($request);
    }

    public function show(string $id): JsonResponse
    {
        return $this->showRecord($id);
    }

    public function update(MlPredictionRequest $request, string $id): JsonResponse
    {
        return $this->updateRecord($request, $id);
    }

    public function destroy(string $id): JsonResponse
    {
        return $this->destroyRecord($id);
    }
}
