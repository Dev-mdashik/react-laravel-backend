<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskListController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('get-task-list', [TaskListController::class, 'index']);
Route::post('create-task', [TaskListController::class, 'store']);
Route::get('get-task-list/{id}', [TaskListController::class, 'edit']);
Route::put('update-task-list/{id}', [TaskListController::class, 'update']);
Route::delete('delete-task-list/{id}', [TaskListController::class, 'destroy']);

