<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [
    AuthController::class, 'register',
])->middleware('throttle:10,1'); // escolhi limitar as requisições do usuário para 10 a cada minuto, boas práticas;

Route::post('/login', [
    AuthController::class, 'login',
])->middleware('throttle:5,1'); // cinco por minuto;

Route::middleware('auth:sanctum')->group(function () { // aqui estamos protegendo as nossas rotas pela middleware sanctum, nada acessa isso aqui sem token;
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [
        AuthController::class, 'logout',   // logout é obviamente atrelado ao usuário registrado e logado;
    ]);
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('tasks', TaskController::class);
    Route::apiResource('categories', CategoryController::class)
        ->only('index', 'show', 'store'); // qualquer usuario pode excluir e editar categorias mas isso afetaria as categorias dos outros usuários. Aqui eu restrinjo o que pode ser feito com categories por enquanto

});
