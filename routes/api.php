<?php

use App\Http\Controllers\Api\ChallengeController;
use App\Http\Controllers\Api\ChatbotLogController;
use App\Http\Controllers\Api\EcoActionController;
use App\Http\Controllers\Api\HandlingMethodController;
use App\Http\Controllers\Api\IntegratedController;
use App\Http\Controllers\Api\MlPredictionController;
use App\Http\Controllers\Api\UserChallengeController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\WasteCategoryController;
use App\Http\Controllers\Api\WasteItemController;
use Illuminate\Support\Facades\Route;

Route::prefix('integrated')->name('integrated.')->group(function (): void {
    Route::get('/dashboard', [IntegratedController::class, 'dashboard'])->name('dashboard');
    Route::get('/users/{id}/summary', [IntegratedController::class, 'userSummary'])->name('users.summary');
});

Route::apiResources([
    'waste-categories' => WasteCategoryController::class,
    'waste-items' => WasteItemController::class,
    'handling-methods' => HandlingMethodController::class,
    'users' => UserController::class,
    'eco-actions' => EcoActionController::class,
    'challenges' => ChallengeController::class,
    'user-challenges' => UserChallengeController::class,
    'chatbot-logs' => ChatbotLogController::class,
    'ml-predictions' => MlPredictionController::class,
]);
