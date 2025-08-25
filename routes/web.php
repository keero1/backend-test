<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/info', function () {
    return response()->json([
        'message' => 'Laravel API',
        'version' => '1.0',
        'endpoints' => [
            'health' => '/api/health',
            'status' => '/api/v1/status',
            'hello' => '/api/v1/hello',
            'data' => '/api/v1/data',
            'echo' => '/api/v1/echo (POST)'
        ],
        'docs' => 'Visit /api endpoints for API functionality'
    ]);
});
