<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\JsonDatabaseService;
use Illuminate\Http\JsonResponse;

class IntegratedController extends Controller
{
    public function __construct(private JsonDatabaseService $database) {}

    public function dashboard(): JsonResponse
    {
        $dashboard = $this->database->getIntegratedDashboard();

        return response()->json([
            'status' => 'success',
            'message' => 'Integrated dashboard data retrieved successfully.',
            'meta' => $dashboard['meta'],
            'data' => $dashboard['data'],
        ]);
    }

    public function userSummary(string $id): JsonResponse
    {
        if (filter_var($id, FILTER_VALIDATE_INT) === false) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found.',
            ], 404);
        }

        $summary = $this->database->getUserSummary((int) $id);

        if ($summary === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Integrated user summary retrieved successfully.',
            'data' => $summary,
        ]);
    }
}
