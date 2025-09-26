<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TareaApiController;
use App\Http\Controllers\Api\CategoriaApiController;
use App\Http\Controllers\Api\EtiquetaApiController;

Route::get('/ping', function(){ return response()->json(['mensaje'=>'API funcionando']); });

// TAREAS
Route::get('/tareas',[TareaApiController::class,'index']);
Route::get('/tareas/{id}',[TareaApiController::class,'show']);
Route::post('/tareas',[TareaApiController::class,'store']);
Route::put('/tareas/{id}',[TareaApiController::class,'update']);
Route::delete('/tareas/{id}',[TareaApiController::class,'destroy']);

// CATEGORÍAS
Route::get('/categorias',[CategoriaApiController::class,'index']);
Route::get('/categorias/{id}',[CategoriaApiController::class,'show']);
Route::post('/categorias',[CategoriaApiController::class,'store']);
Route::put('/categorias/{id}',[CategoriaApiController::class,'update']);
Route::delete('/categorias/{id}',[CategoriaApiController::class,'destroy']);

// ETIQUETAS
Route::get('/etiquetas',[EtiquetaApiController::class,'index']);
Route::get('/etiquetas/{id}',[EtiquetaApiController::class,'show']);
Route::post('/etiquetas',[EtiquetaApiController::class,'store']);
Route::put('/etiquetas/{id}',[EtiquetaApiController::class,'update']);
Route::delete('/etiquetas/{id}',[EtiquetaApiController::class,'destroy']);

// USUARIO
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;

// Registro / Login / Logout
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

// Posts
Route::apiResource('posts', PostController::class);


