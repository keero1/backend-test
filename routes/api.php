<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'API is working',
        'timestamp' => now()->toISOString()
    ]);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {
    Route::get('/status', function () {
        return response()->json([
            'api_version' => '1.0',
            'status' => 'active',
            'server_time' => now()->toISOString()
        ]);
    });

    Route::get('/hello', function () {
        return response()->json([
            'message' => 'Hello from Laravel API',
            'version' => '1.0'
        ]);
    });

    Route::get('/data', function () {
        return response()->json([
            'data' => [
                'users' => 150,
                'posts' => 1250,
                'comments' => 5600
            ],
            'generated_at' => now()->toISOString()
        ]);
    });

    Route::post('/echo', function (Request $request) {
        return response()->json([
            'message' => 'Data received successfully',
            'received_data' => $request->all(),
            'timestamp' => now()->toISOString()
        ]);
    });

    Route::apiResource('tasks', TaskController::class);
    
    Route::patch('tasks/{task}/complete', [TaskController::class, 'markCompleted']);
    Route::get('tasks-statistics', [TaskController::class, 'statistics']);
});
