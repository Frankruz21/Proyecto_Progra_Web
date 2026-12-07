<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ModuloController;
use App\Http\Controllers\Admin\LeccionController;
use App\Http\Controllers\Admin\TestimonioController;
use App\Http\Controllers\Cursos\CursoController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Aula\AulaController;
use App\Models\Curso;
use App\Models\Examen;
use App\Http\Controllers\Student;
use App\Http\Controllers\Api\AlumnosCursoController;
use App\Http\Controllers\Manager;
use App\Http\Controllers\Catalogo\DetalleCursoController;
use App\Http\Controllers\Admin\EjercicioCodigoController;
use App\Http\Controllers\Catalogo\CatalogoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\RecursoController;
use App\Http\Controllers\Tutor;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Tutor\PerfilController;

//Rutas Administrador (Manager)
Route::middleware('rol:Administrador')->prefix('manager')->name('manager.')->group(function () {
        Route::get('/dashboard', [Manager\DashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/cupones', [\App\Http\Controllers\CuponesController::class, 'index'])
            ->name('cupones.index');
        Route::get('/cupones/crear', [\App\Http\Controllers\CuponesController::class, 'create'])
            ->name('cupones.create');

        Route::post('/cupones', [\App\Http\Controllers\CuponesController::class, 'store'])
            ->name('cupones.store');

        Route::get('/cupones/{cupones}/editar', [\App\Http\Controllers\CuponesController::class, 'edit'])
            ->name('cupones.edit');

        Route::put('/cupones/{cupones}', [\App\Http\Controllers\CuponesController::class, 'update'])
            ->name('cupones.update');

        Route::patch('/cupones/{cupones}/estado', [\App\Http\Controllers\CuponesController::class, 'toggleEstado'])
            ->name('cupones.estado');

        // Asignación de cupones a usuarios
        Route::get('/cupones/{cupones}/asignar', [\App\Http\Controllers\CuponesController::class, 'asignar'])
            ->name('cupones.asignar');

        Route::post('/cupones/{cupones}/asignar', [\App\Http\Controllers\CuponesController::class, 'guardarAsignacion'])
            ->name('cupones.guardarAsignacion');
        
        Route::get('/aula/{curso}/{leccion?}', [Manager\AulaController::class, 'show'])
            ->name('aula');

        Route::get('/recursos/{recurso}/descargar', [Manager\AulaController::class, 'descargar'])
            ->name('recursos.descargar');
        
        Route::get('/cursos', [Manager\CursoController::class, 'index'])
            ->name('cursos.index');

        Route::patch('/cursos/{curso}/publicar', [Manager\CursoController::class, 'publicar'])
            ->name('cursos.publicar');

        Route::patch('/cursos/{curso}/ocultar', [Manager\CursoController::class, 'ocultar'])
            ->name('cursos.ocultar');
        
        Route::patch('/cursos/{curso}/destacar', [Manager\CursoController::class, 'destacar'])
            ->name('cursos.destacar');
        
        Route::get('/usuarios', [Manager\UsuarioController::class, 'index'])
            ->name('usuarios.index');

        Route::patch('/usuarios/{usuario}/rol', [Manager\UsuarioController::class, 'updateRol'])
            ->name('usuarios.updateRol');

        Route::patch('/usuarios/{usuario}/estado', [Manager\UsuarioController::class, 'cambiarEstado'])
            ->name('usuarios.cambiarEstado');
        
        Route::get('/postulaciones', [Manager\PostulacionController::class, 'index'])
            ->name('postulaciones.index');

        Route::get('/postulaciones/{postulacion}', [Manager\PostulacionController::class, 'show'])
            ->name('postulaciones.show');
        
        Route::patch('/postulaciones/{postulacion}/aprobar', [Manager\PostulacionController::class, 'aprobar'])
            ->name('postulaciones.aprobar');

        Route::patch('/postulaciones/{postulacion}/rechazar', [Manager\PostulacionController::class, 'rechazar'])
            ->name('postulaciones.rechazar');
        
        Route::get('/postulaciones/{postulacion}/curriculum', [Manager\PostulacionController::class, 'descargarCurriculum'])
            ->name('postulaciones.curriculum');
        
        Route::get('/categorias', [Manager\CategoriaController::class, 'index'])
            ->name('categorias.index');

        Route::post('/categorias', [Manager\CategoriaController::class, 'store'])
            ->name('categorias.store');

        Route::put('/categorias/{categoria}', [Manager\CategoriaController::class, 'update'])
            ->name('categorias.update');

        Route::patch('/categorias/{categoria}/estado', [Manager\CategoriaController::class, 'cambiarEstado'])
            ->name('categorias.cambiarEstado');

        Route::delete('/categorias/{categoria}', [Manager\CategoriaController::class, 'destroy'])
            ->name('categorias.destroy');

        // Pagos
        Route::get('/pagos', [Manager\PagoController::class, 'index'])
            ->name('pagos.index');

        Route::get('/pagos/{pago}', [Manager\PagoController::class, 'show'])
            ->name('pagos.show');

        Route::patch('/pagos/{pago}/aprobar', [Manager\PagoController::class, 'aprobar'])
            ->name('pagos.aprobar');

        Route::patch('/pagos/{pago}/rechazar', [Manager\PagoController::class, 'rechazar'])
            ->name('pagos.rechazar');

        // Facturas
        Route::get('/facturas', [Manager\FacturaController::class, 'index'])
            ->name('facturas.index');

        Route::get('/facturas/{factura}', [Manager\FacturaController::class, 'show'])
            ->name('facturas.show');

        Route::get('/facturas/{factura}/imprimir', [Manager\FacturaController::class, 'imprimir'])
            ->name('facturas.imprimir');

        Route::patch('/facturas/{factura}/anular', [Manager\FacturaController::class, 'anular'])
            ->name('facturas.anular');

        Route::post('/ordenes/{orden}/facturar', [Manager\FacturaController::class, 'store'])
            ->name('ordenes.facturar');

        // Rangos CAI
        Route::get('/cai', [Manager\CaiRangoController::class, 'index'])
            ->name('cai.index');

        Route::post('/cai', [Manager\CaiRangoController::class, 'store'])
            ->name('cai.store');

        Route::patch('/cai/{cai}/toggle', [Manager\CaiRangoController::class, 'toggle'])
            ->name('cai.toggle');

        Route::delete('/cai/{cai}', [Manager\CaiRangoController::class, 'destroy'])
            ->name('cai.destroy');

        // Reportes SAR
        Route::get('/reportes/libro-ventas', [Manager\ReporteSarController::class, 'libroVentas'])
            ->name('reportes.libro-ventas');

        Route::get('/reportes/libro-ventas/exportar', [Manager\ReporteSarController::class, 'exportarLibroVentas'])
            ->name('reportes.libro-ventas.exportar');

        Route::get('/reportes/correlativos', [Manager\ReporteSarController::class, 'correlativos'])
            ->name('reportes.correlativos');
    });

//Rutas para instructores
Route::middleware('rol:Instructor')->prefix('admin')->name('admin.')->group(function () {

    //CURSOS
    Route::resource('cursos', CursoController::class)->only(['index', 'store', 'destroy']);
    Route::get('mis-cursos', [CursoController::class, 'index'])->name('cursos.instructor');
    Route::patch('cursos/{curso}/publicar', [CursoController::class, 'publicar'])->name('cursos.publicar');

    // perfil del instructor
    Route::get('/perfil', [PerfilController::class, 'index'])->name('tutor.perfil');  
      
    //matriculados
    Route::middleware('auth')->group(function () {
        Route::get('cursos/{curso}/estudiantes', [CursoController::class, 'estudiantes'])
            ->name('cursos.estudiantes');

        Route::get('cursos/{curso}/estudiantes/data', [AlumnosCursoController::class, 'index'])
            ->name('cursos.estudiantes.data');
    });

    // TESTIMONIOS
    Route::middleware('auth')->group(function () {
        Route::patch('/testimonios/{testimonio}/aprobar', [TestimonioController::class, 'aprobar'])
            ->name('testimonios.aprobar');

        Route::delete('/testimonios/{testimonio}', [TestimonioController::class, 'destroy'])
            ->name('testimonios.destroy');
    });

    //MODULOS
    Route::resource('modulos', ModuloController::class)->except(['create']);
    Route::get('modulos/{modulo}/contenido', [ModuloController::class, 'contenido'])->name('modulos.contenido');
    Route::patch('modulos/{modulo}/toggle', [ModuloController::class, 'toggle'])->name('modulos.toggle');

    // LECCIONES
    Route::resource('lecciones', LeccionController::class)
        ->except(['create'])
        ->parameters(['lecciones' => 'leccion']);

    // EJERCICIOS DE CODIGO 
    Route::get('lecciones/{leccion}/ejercicio-codigo', [EjercicioCodigoController::class, 'create'])
        ->name('ejercicios-codigo.crear');

    Route::post('lecciones/{leccion}/ejercicio-codigo', [EjercicioCodigoController::class, 'store'])
        ->name('ejercicios-codigo.store');

    //AULA
    Route::get('/aula/{curso_id}/{leccion_id?}', [AulaController::class, 'show'])
        ->name('aula.show');

    // EXAMENES 
    Route::get('lecciones/{leccion}/examen', function ($leccion) {
        $examen = Examen::where('leccion_id', $leccion)
            ->with([
                'preguntas' => fn ($q) => $q->orderBy('id'),
                'preguntas.opciones' => fn ($q) => $q->orderBy('id'),
            ])
            ->first();

        return view('admin.examenes.crear', ['leccionId' => $leccion, 'examen' => $examen]);
    })->name('examenes.crear');

    Route::resource('recursos', RecursoController::class)->only(['index', 'store', 'destroy']);

    //perfil del instructor
    Route::get('/perfil', function () {
        return view('tutor.perfil');
    })->name('tutor.perfil');
});

Route::middleware('auth')->prefix('estudiante')->name('student.')->group(function () {

    Route::get('/dashboard', [Student\DashboardEstController::class, 'index'])->name('dashboard');

    // Mis cursos
    Route::get('/mis-cursos', [Student\CursoEstController::class, 'index'])->name('cursos');

    // Aula virtual
    Route::get('/aula/{curso}/{leccion?}', [Student\AulaEstController::class, 'show'])->name('aula');
    Route::post('/aula/{curso}/{leccion}/marcar', [Student\AulaEstController::class, 'marcar'])->name('aula.marcar');
    Route::post('/aula/{curso}/{leccion}/desmarcar', [Student\AulaEstController::class, 'desmarcar'])->name('aula.desmarcar');

    // Recursos
    Route::get('/recursos', [Student\RecursoEstController::class, 'index'])->name('recursos');
    Route::get('/recursos/{recurso}/descargar', [Student\RecursoEstController::class, 'descargar'])->name('recursos.descargar');

    // Certificados
    Route::get('/certificados', [Student\CertificadoEstController::class, 'index'])->name('certificados');
    Route::get('/certificados/{certificado}/ver', [Student\CertificadoEstController::class, 'ver'])->name('certificados.ver');
    Route::get('/certificados/{certificado}/descargar', [Student\CertificadoEstController::class, 'descargar'])->name('certificados.descargar');

    // Facturas
    Route::get('/facturas', [Student\FacturaEstController::class, 'index'])->name('facturas');
    Route::get('/facturas/{factura}/descargar', [Student\FacturaEstController::class, 'descargar'])->name('facturas.descargar');

    // Perfil
    Route::get('/perfil', [Student\PerfilEstController::class, 'index'])->name('perfil');

    Route::post('/aula/{curso}/testimonios', [Student\TestimonioEstController::class, 'store'])->name('testimonios.store');
    Route::patch('/testimonios/{testimonio}', [Student\TestimonioEstController::class, 'update'])->name('testimonios.update');
    Route::delete('/testimonios/{testimonio}', [Student\TestimonioEstController::class, 'destroy'])->name('testimonios.destroy');

    Route::post('/postulacion-instructor',
        [Student\PostulacionInstructorController::class, 'store']
    )->name('postulacion.store');

    Route::get('/examen/{examen}', [Student\ExamenEstController::class, 'show'])->name('examen.resolver');
    Route::post('/examen/{examen}/iniciar', [Student\ExamenEstController::class, 'iniciar'])->name('examen.iniciar');
    Route::post('/examen/intentos/{intento}/responder', [Student\ExamenEstController::class, 'responder'])->name('examen.responder');
});

//Home Publico
Route::get('/', [HomeController::class, 'index'])
    ->name('public.home');

// Login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.post');

// Registro
Route::get('/registro', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/registro', [RegisterController::class, 'register'])->name('register.post');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');


// ========================================
// VISTAS DE PRUEBA DEL CATÁLOGO PÚBLICO
// ========================================

// Catálogo público: las tarjetas se cargan por la API; el controlador marca los cursos del usuario.
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');

// Alias de las antiguas vistas de prueba (se conservan los nombres por si algún enlace los usa).
Route::redirect('/catalogo-demo', '/catalogo')->name('catalogo.demo');
Route::redirect('/catalogo/demo', '/catalogo')->name('catalogo.show.demo');

// Carrito de compras (solo con sesión iniciada)
Route::middleware('auth')->prefix('carrito')->name('carrito.')->group(function () {
    Route::get('/', [CarritoController::class, 'index'])->name('index');
    Route::get('/continuar', [CarritoController::class, 'continuar'])->name('continuar');
    Route::post('/cursos/{curso}', [CarritoController::class, 'agregar'])->whereNumber('curso')->name('agregar');
    Route::delete('/items/{item}', [CarritoController::class, 'quitar'])->whereNumber('item')->name('quitar');
    Route::delete('/', [CarritoController::class, 'vaciar'])->name('vaciar');
    Route::post('/carrito/cupon', [CarritoController::class, 'aplicarCupon'])
        ->middleware('throttle:10,1')
        ->name('cupon.aplicar');
    Route::delete('/carrito/cupon', [CarritoController::class, 'quitarCupon'])
        ->name('cupon.quitar');
});

// Checkout (requiere sesión)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('checkout.store');

    // Confirmación de compra (de una orden concreta)
    Route::get('/confirmacion/{orden}', [CheckoutController::class, 'confirmacion'])
        ->whereNumber('orden')
        ->name('checkout.confirmation');
});

// Ruta del detalle del curso
Route::get('/catalogo/{slug}', DetalleCursoController::class)->name('catalogo.show');