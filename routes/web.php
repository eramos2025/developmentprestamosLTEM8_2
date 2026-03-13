<?php

//Importa las Rutas de los Controladores

use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SedeController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\TipoPrestamoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\InversionistaController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\PrestamoArchivoController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\AprobacionPrestamoController;

//Librerias
use Illuminate\Support\Facades\Route;
USE Illuminate\Support\Facades\Auth;

Route::get('/',[App\Http\Controllers\AdminController::class, 'index'])->name('admin.index')->middleware('auth');

Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home'); // no modifico el /home
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('admin.index')->middleware('auth');

// RUTAS MODULO :: Admin :: X Revisar
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Rutas del panel Admin
| Middleware:
|   - auth      → usuario autenticado
|   - sede      → verifica que Asistente/Agente tengan sede asignada
|--------------------------------------------------------------------------
*/


//Route::middleware(['auth'])
Route::middleware(['auth', 'sede'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () { 

        // ── Sedes — solo ADMINISTRADOR ──────────────────────────────────────
        Route::middleware('permission:sedes.index')
            ->group(function () {
                Route::resource('sedes', SedeController::class);
            });
        //Route::resource('sedes', SedeController::class);

        // ── Configuración — solo ADMINISTRADOR ──────────────────────────────
        Route::middleware('permission:configuracion.index')
            ->group(function () {
            Route::resource('configuraciones', ConfiguracionController::class);
                //->only(['index','show','edit','update']);
            });

        /*
        |---------------------------------------------------------------------
        | MÓDULO: Roles
        | Acceso: ADMINISTRADOR, SUPERVISOR
        | Nota: permisos granulares (create/edit/destroy) en el constructor
        |       del RoleController.
        |---------------------------------------------------------------------
        */
        Route::middleware('permission:roles.index')
            ->group(function () {
            Route::resource('roles', RoleController::class);
                //->only(['index','show','edit','update']);
            });

        /*
        |---------------------------------------------------------------------
        | MÓDULO: Usuarios
        | Acceso: ADMINISTRADOR, SUPERVISOR
        |---------------------------------------------------------------------
        */
        Route::middleware('permission:usuarios.index')
            ->group(function () {
            Route::resource('usuarios', UsuarioController::class);
                //->only(['index','show','edit','update']);
            });

        // Empresarios - Clientes
        Route::resource('clientes', ClienteController::class);
            //->only(['index','show','edit','update']);

        // Empresarios - Clientes - Ruta para eliminar archivo individual / Eliminar archivo de cliente 
        Route::delete('clientes/archivos/{id}', [ClienteController::class, 'deleteArchivo'])
            ->name('clientes.archivo.delete');

        // Inversionista
        Route::resource('inversionistas', InversionistaController::class);
            //->only(['index','show','edit','update']);


            
        /*
        |---------------------------------------------------------------------
        | MÓDULO: Tipo Préstamos
        | Acceso: ADMINISTRADOR, SUPERVISOR
        |---------------------------------------------------------------------
        */
        Route::middleware('permission:tiposprestamos.index')
            ->group(function () {

                Route::resource('tiposprestamos', TipoPrestamoController::class);

                // API interna — misma protección del módulo
                // Permiso: tiposprestamos.ver-api
                Route::middleware('permission:tiposprestamos.ver-api')
                    ->prefix('api')
                    ->group(function () {

                        Route::get(
                            'tiposprestamos/{id}/frecuencias',
                            [TipoPrestamoController::class, 'obtenerFrecuencias']
                        );

                        Route::put(
                            'tiposprestamos/{id}/frecuencias',
                            [TipoPrestamoController::class, 'actualizarFrecuencias']
                        );

                        Route::get(
                            'tiposprestamos/{id}/obtenerFrecuenciasHabilitadas',
                            [TipoPrestamoController::class, 'obtenerFrecuenciasHabilitadas']
                        );

                    });
            });


        /*
        |---------------------------------------------------------------------
        | MÓDULO: Préstamos
        | Acceso: ADMINISTRADOR, SUPERVISOR, ASISTENTE, AGENTE
        |---------------------------------------------------------------------
        */
        Route::middleware('permission:prestamos.index')
            ->group(function () {

                // Calculadora — debe ir ANTES del resource para evitar conflicto
                // con la ruta prestamos/{prestamo} (Route Model Binding)
                // Permiso: prestamos.calculadora
                Route::get(
                    'prestamos/calculadora',
                    [PrestamoController::class, 'createCalculadora']
                )->name('prestamos.createCalculadora')
                 ->middleware('permission:prestamos.calculadora');

                // CRUD principal
                Route::resource('prestamos', PrestamoController::class);

                // AJAX — requieren permiso prestamos.ajax
                Route::middleware('permission:prestamos.ajax')
                    ->group(function () {

                        Route::get(
                            'prestamos/clientes/{id}',
                            [PrestamoController::class, 'obtenerClienete']
                        )->name('prestamos.clientes.obtenerClienete');

                        Route::get(
                            'prestamos/inversionistas/{id}',
                            [PrestamoController::class, 'obtenerInversionista']
                        )->name('prestamos.inversionistas.obtenerInversionista');

                        Route::post(
                            'prestamos/calcular',
                            [PrestamoController::class, 'calcularPrestamo']
                        )->name('prestamos.calcular');

                    });

                // Archivos del préstamo
                Route::middleware('permission:prestamos.archivos.store')
                    ->post(
                        'prestamos/archivos/{prestamo}/store',
                        [PrestamoArchivoController::class, 'store']
                    )->name('prestamos.archivos.store');

                Route::middleware('permission:prestamos.archivos.download')
                    ->get(
                        'prestamos/archivos/{archivo}/download',
                        [PrestamoArchivoController::class, 'download']
                    )->name('prestamos.archivos.download');

                Route::middleware('permission:prestamos.archivos.destroy')
                    ->delete(
                        'prestamos/archivos/{archivo}',
                        [PrestamoArchivoController::class, 'destroy']
                    )->name('prestamos.archivos.destroy');

            });



        // Pagos
        Route::resource('pagos', PagoController::class)
            ->only(['index','show','edit','update','destroy']);

        // Pagos - Formulario para registrar pago de una cuota específica
        Route::get(
            'prestamos/{prestamo_id}/pagos/{pago_id}/create',
            [PagoController::class, 'create']
        )->name('pagos.create');

        // Pagos - Guardar el registro del pago
        Route::post(
            'prestamos/{prestamo_id}/pagos/{pago_id}',
            [PagoController::class, 'store']
        )->name('pagos.store');

        // Pagos - Ver / Imprimir comprobante
        Route::get(
            'pagos/{id}/comprobante',
            [PagoController::class, 'comprobante']
        )->name('pagos.comprobante');

        // Pagos - Anular pago
        Route::post(
            'pagos/{id}/anular',
            [PagoController::class, 'anular']
        )->name('pagos.anular');

        // Pagos - Archivos de pagos
        Route::post(
            'pagos/{pago}/archivos',
            [PagoController::class, 'subirArchivos']
        )->name('pagos.archivos.subir');

        Route::delete(
            'pagos/{pago}/archivos/{archivo}',
            [PagoController::class, 'eliminarArchivo']
        )->name('pagos.archivos.eliminar');


        // Módulo Aprobaciones de Préstamos
        Route::prefix('aprobaciones')->name('aprobaciones.')->group(function () {

            // Lista de préstamos pendientes
            Route::get(
                '/',
                [AprobacionPrestamoController::class, 'index']
            )->name('index');

            // Ver detalle para aprobación
            Route::get(
                '{id}',
                [AprobacionPrestamoController::class, 'show']
            )->name('show');

            // Asignar préstamo
            Route::post(
                '{id}/asignar',
                [AprobacionPrestamoController::class, 'asignar']
            )->name('asignar');

            // Aprobar préstamo
            Route::post(
                '{id}/aprobar',
                [AprobacionPrestamoController::class, 'aprobar']
            )->name('aprobar');

            // Rechazar préstamo
            Route::post(
                '{id}/rechazar',
                [AprobacionPrestamoController::class, 'rechazar']
            )->name('rechazar');

            // Cambiar prioridad
            Route::post(
                '{id}/prioridad',
                [AprobacionPrestamoController::class, 'cambiarPrioridad']
            )->name('cambiar-prioridad');

            // Historial de aprobaciones
            Route::get(
                'historial/todos',
                [AprobacionPrestamoController::class, 'historial']
            )->name('historial');

            // Mis préstamos asignados
            Route::get(
                'mis/asignados',
                [AprobacionPrestamoController::class, 'misAsignados']
            )->name('mis-asignados');

            });


        });

