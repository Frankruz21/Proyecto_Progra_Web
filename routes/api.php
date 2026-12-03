<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RecursoApiController;
use App\Http\Controllers\Api\LeccionController;

use App\Http\Controllers\Api\CursoEstudianteController;
use App\Http\Controllers\Api\CursoCatalogoController;

//examens
use App\Http\Controllers\Api\ExamenController;
use App\Http\Controllers\Api\PreguntaExamenController;
use App\Http\Controllers\Api\AlumnosCursoControllerr;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('lecciones', LeccionController::class)
    ->parameters(['lecciones' => 'leccion']);

Route::get('/lecciones/{leccion_id}/recursos', [RecursoApiController::class, 'index']);
Route::post('/recursos', [RecursoApiController::class, 'store']);
Route::delete('/recursos/{id}', [RecursoApiController::class, 'destroy']);


Route::get('/estudiante/cursos', [CursoEstudianteController::class, 'index']);


Route::prefix('catalogo')->group(function () {
    Route::get('/cursos', [CursoCatalogoController::class, 'index'])->name('api.catalogo.cursos.index');
    Route::get('/cursos/{slug}', [CursoCatalogoController::class, 'show'])->name('api.catalogo.cursos.show');
    Route::get('/filtros', [CursoCatalogoController::class, 'filtros'])->name('api.catalogo.filtros.index');
});


//examenes
Route::apiResource('examenes', ExamenController::class)
    ->parameters(['examenes' => 'examen']);

Route::apiResource('examenes.preguntas', PreguntaExamenController::class)
    ->shallow()
    ->parameters(['examenes' => 'examen']);

Route::get('cursos/{curso}/estudiantes', [AlumnosCursoControllerr::class, 'index']);
