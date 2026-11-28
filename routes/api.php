<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RecursoApiController;
use App\Http\Controllers\Api\LeccionController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('lecciones', LeccionController::class)
    ->parameters(['lecciones' => 'leccion']);

Route::get('/lecciones/{leccion_id}/recursos', [RecursoApiController::class, 'index']);
Route::post('/recursos', [RecursoApiController::class, 'store']);
Route::delete('/recursos/{id}', [RecursoApiController::class, 'destroy']);

use App\Http\Controllers\Api\CursoEstudianteController;

Route::get('/estudiante/cursos', [CursoEstudianteController::class, 'index']);