<?php

use App\Http\Controllers\BoardController;
use App\Http\Controllers\ColumnController;
use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    // Authenticated user info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Boards routes
    Route::apiResource('boards', BoardController::class);

    // Nested columns under a board
    Route::get('boards/{board}/columns', [ColumnController::class, 'index']);
    Route::post('boards/{board}/columns', [ColumnController::class, 'store']);

    // Columns CRUD (individual)
    Route::apiResource('columns', ColumnController::class)->except(['index', 'store']);

    // Nested tasks under a column
    Route::get('columns/{column}/tasks', [TaskController::class, 'index']);
    Route::post('columns/{column}/tasks', [TaskController::class, 'store']);

    // Tasks CRUD (individual)
    Route::apiResource('tasks', TaskController::class)->except(['index', 'store']);
});
