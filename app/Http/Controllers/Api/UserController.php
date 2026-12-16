<?php

namespace App\Http\Controllers\Api;

use App\Enums\JsonTable;
use App\Http\Requests\Api\UserRequest;
use Illuminate\Http\JsonResponse;

class UserController extends JsonResourceController
{
    protected function table(): JsonTable
    {
        return JsonTable::Users;
    }

    public function index(): JsonResponse
    {
        return $this->listRecords();
    }

    public function store(UserRequest $request): JsonResponse
    {
        return $this->storeRecord($request);
    }

    public function show(string $id): JsonResponse
    {
        return $this->showRecord($id);
    }

    public function update(UserRequest $request, string $id): JsonResponse
    {
        return $this->updateRecord($request, $id);
    }

    public function destroy(string $id): JsonResponse
    {
        return $this->destroyRecord($id);
    }
}
