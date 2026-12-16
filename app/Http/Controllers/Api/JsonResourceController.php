<?php

namespace App\Http\Controllers\Api;

use App\Enums\JsonTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\JsonResourceFormRequest;
use App\Services\JsonDatabaseService;
use Illuminate\Http\JsonResponse;

abstract class JsonResourceController extends Controller
{
    public function __construct(protected JsonDatabaseService $database) {}

    abstract protected function table(): JsonTable;

    protected function listRecords(): JsonResponse
    {
        $records = $this->database->all($this->table())->all();

        return response()->json([
            'status' => 'success',
            'count' => count($records),
            'data' => $records,
        ]);
    }

    protected function storeRecord(JsonResourceFormRequest $request): JsonResponse
    {
        $table = $this->table();
        $record = $this->database->create($table, $request->validatedSchemaAttributes());

        return response()->json([
            'status' => 'success',
            'message' => "{$table->label()} created successfully.",
            'data' => $record,
        ], 201);
    }

    protected function showRecord(string $id): JsonResponse
    {
        $table = $this->table();

        if (filter_var($id, FILTER_VALIDATE_INT) === false) {
            return $this->notFoundResponse($table);
        }

        $record = $this->database->find($table, (int) $id);

        if ($record === null) {
            return $this->notFoundResponse($table);
        }

        return response()->json([
            'status' => 'success',
            'data' => $record,
        ]);
    }

    protected function updateRecord(JsonResourceFormRequest $request, string $id): JsonResponse
    {
        $table = $this->table();

        if (filter_var($id, FILTER_VALIDATE_INT) === false) {
            return $this->notFoundResponse($table);
        }

        $record = $this->database->update($table, (int) $id, $request->validatedSchemaAttributes());

        if ($record === null) {
            return $this->notFoundResponse($table);
        }

        return response()->json([
            'status' => 'success',
            'message' => "{$table->label()} updated successfully.",
            'data' => $record,
        ]);
    }

    protected function destroyRecord(string $id): JsonResponse
    {
        $table = $this->table();

        if (filter_var($id, FILTER_VALIDATE_INT) === false || ! $this->database->delete($table, (int) $id)) {
            return $this->notFoundResponse($table);
        }

        return response()->json([
            'status' => 'success',
            'message' => "{$table->label()} deleted successfully.",
        ]);
    }

    private function notFoundResponse(JsonTable $table): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => "{$table->label()} not found.",
        ], 404);
    }
}
