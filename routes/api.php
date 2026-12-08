<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

##  Route::get('/projects',[
//    ProjectController::class, 'index'
//  ]);
Route::apiResource('projects', ProjectController::class); //registra todas as operações crud
Route::apiResource('categories', CategoryController::class);
Route::apiResource('tasks', TaskController::class);

