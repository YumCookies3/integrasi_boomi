<?php

namespace App\Http\Controllers\Api;

use App\Enums\JsonTable;
use App\Http\Requests\Api\UserChallengeRequest;
use Illuminate\Http\JsonResponse;

class UserChallengeController extends JsonResourceController
{
    protected function table(): JsonTable
    {
        return JsonTable::UserChallenges;
    }

    public function index(): JsonResponse
    {
        return $this->listRecords();
    }

    public function store(UserChallengeRequest $request): JsonResponse
    {
        return $this->storeRecord($request);
    }

    public function show(string $id): JsonResponse
    {
        return $this->showRecord($id);
    }

    public function update(UserChallengeRequest $request, string $id): JsonResponse
    {
        return $this->updateRecord($request, $id);
    }

    public function destroy(string $id): JsonResponse
    {
        return $this->destroyRecord($id);
    }
}
