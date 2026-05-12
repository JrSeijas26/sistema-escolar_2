<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\GestionController;
use App\Http\Controllers\GradoController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\NivelController;
use App\Http\Controllers\ParaleloController;
use App\Http\Controllers\PeriodoController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TurnoController;
use App\Http\Controllers\FormacionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});

Auth::routes(); // O las rutas que uses

Route::middleware('auth')->get('/', [AdminController::class, 'index'])->name('admin.dashboard');

//Rutas para las configuraciones
Route::get('/admin/configuracion', [ConfiguracionController::class, 'index'])->name('admin.configuracion.index')->middleware('auth');
Route::post('/admin/configuracion/create', [ConfiguracionController::class, 'store'])->name('admin.configuracion.store')->middleware('auth');

//Rutas para las gestiones del sistema

Route::get('/admin/gestiones', [GestionController::class, 'index'])->name('admin.gestiones.index')->middleware('auth');
Route::get('/admin/gestiones/create', [GestionController::class, 'create'])->name('admin.gestiones.create')->middleware('auth');
Route::post('/admin/gestiones/create', [GestionController::class, 'store'])->name('admin.gestiones.store')->middleware('auth');
Route::get('/admin/gestiones/edit/{gestion}', [GestionController::class, 'edit'])->name('admin.gestiones.edit')->middleware('auth');
Route::put('/admin/gestiones/{gestion}', [GestionController::class, 'update'])->name('admin.gestiones.update')->middleware('auth');
Route::delete('/admin/gestiones/{gestion}', [GestionController::class, 'destroy'])->name('admin.gestiones.destroy')->middleware('auth');

//Rutas para los periodos del sistema

Route::get('/admin/periodos', [PeriodoController::class, 'index'])->name('admin.periodos.index')->middleware('auth');
Route::get('/admin/periodos/create', [PeriodoController::class, 'create'])->name('admin.periodos.create')->middleware('auth');
Route::post('/admin/periodos/create', [PeriodoController::class, 'store'])->name('admin.periodos.store')->middleware('auth');
Route::get('/admin/periodos/edit/{periodo}', [PeriodoController::class, 'edit'])->name('admin.periodos.edit')->middleware('auth');
Route::put('/admin/periodos/{periodo}', [PeriodoController::class, 'update'])->name('admin.periodos.update')->middleware('auth');
Route::delete('/admin/periodos/{periodo}', [PeriodoController::class, 'destroy'])->name('admin.periodos.destroy')->middleware('auth');

//Rutas para los niveles del sistema

Route::get('/admin/niveles', [NivelController::class, 'index'])->name('admin.niveles.index')->middleware('auth');
Route::get('/admin/niveles/create', [NivelController::class, 'create'])->name('admin.niveles.create')->middleware('auth');
Route::post('/admin/niveles/create', [NivelController::class, 'store'])->name('admin.niveles.store')->middleware('auth');
Route::get('/admin/niveles/edit/{niveles}', [NivelController::class, 'edit'])->name('admin.niveles.edit')->middleware('auth');
Route::put('/admin/niveles/{niveles}', [NivelController::class, 'update'])->name('admin.niveles.update')->middleware('auth');
Route::delete('/admin/niveles/{niveles}', [NivelController::class, 'destroy'])->name('admin.niveles.destroy')->middleware('auth');

//Rutas para los grados del sistema

Route::get('/admin/grados', [GradoController::class, 'index'])->name('admin.grados.index')->middleware('auth');
Route::get('/admin/grados/create', [GradoController::class, 'create'])->name('admin.grados.create')->middleware('auth');
Route::post('/admin/grados/create', [GradoController::class, 'store'])->name('admin.grados.store')->middleware('auth');
Route::get('/admin/grados/edit/{grados}', [GradoController::class, 'edit'])->name('admin.grados.edit')->middleware('auth');
Route::put('/admin/grados/{grados}', [GradoController::class, 'update'])->name('admin.grados.update')->middleware('auth');
Route::delete('/admin/grados/{grados}', [GradoController::class, 'destroy'])->name('admin.grados.destroy')->middleware('auth');

//Rutas para los paralelos del sistema

Route::get('/admin/paralelos', [ParaleloController::class, 'index'])->name('admin.paralelos.index')->middleware('auth');
Route::get('/admin/paralelos/create', [ParaleloController::class, 'create'])->name('admin.paralelos.create')->middleware('auth');
Route::post('/admin/paralelos/create', [ParaleloController::class, 'store'])->name('admin.paralelos.store')->middleware('auth');
Route::get('/admin/paralelos/edit/{paralelos}', [ParaleloController::class, 'edit'])->name('admin.paralelos.edit')->middleware('auth');
Route::put('/admin/paralelos/{paralelos}', [ParaleloController::class, 'update'])->name('admin.paralelos.update')->middleware('auth');
Route::delete('/admin/paralelos/{paralelos}', [ParaleloController::class, 'destroy'])->name('admin.paralelos.destroy')->middleware('auth');

//Rutas para los turnos del sistema

Route::get('/admin/turnos', [TurnoController::class, 'index'])->name('admin.turnos.index')->middleware('auth');
Route::get('/admin/turnos/create', [TurnoController::class, 'create'])->name('admin.turnos.create')->middleware('auth');
Route::post('/admin/turnos/create', [TurnoController::class, 'store'])->name('admin.turnos.store')->middleware('auth');
Route::get('/admin/turnos/edit/{turnos}', [TurnoController::class, 'edit'])->name('admin.turnos.edit')->middleware('auth');
Route::put('/admin/turnos/{turnos}', [TurnoController::class, 'update'])->name('admin.turnos.update')->middleware('auth');
Route::delete('/admin/turnos/{turnos}', [TurnoController::class, 'destroy'])->name('admin.turnos.destroy')->middleware('auth');

//Rutas para las materias del sistema

Route::get('/admin/materias', [MateriaController::class, 'index'])->name('admin.materias.index')->middleware('auth');
Route::get('/admin/materias/create', [MateriaController::class, 'create'])->name('admin.materias.create')->middleware('auth');
Route::post('/admin/materias/create', [MateriaController::class, 'store'])->name('admin.materias.store')->middleware('auth');
Route::get('/admin/materias/edit/{materias}', [MateriaController::class, 'edit'])->name('admin.materias.edit')->middleware('auth');
Route::put('/admin/materias/{materias}', [MateriaController::class, 'update'])->name('admin.materias.update')->middleware('auth');
Route::delete('/admin/materias/{materias}', [MateriaController::class, 'destroy'])->name('admin.materias.destroy')->middleware('auth');

//Rutas para los roles del sistema

Route::get('/admin/roles', [RoleController::class, 'index'])->name('admin.roles.index')->middleware('auth');
Route::get('/admin/roles/create', [RoleController::class, 'create'])->name('admin.roles.create')->middleware('auth');
Route::post('/admin/roles/create', [RoleController::class, 'store'])->name('admin.roles.store')->middleware('auth');
Route::get('/admin/roles/edit/{roles}', [RoleController::class, 'edit'])->name('admin.roles.edit')->middleware('auth');
Route::get('/admin/roles/permisos/edit/{roles}', [RoleController::class, 'permisos'])->name('admin.roles.permisos')->middleware('auth');
Route::put('/admin/roles/{roles}', [RoleController::class, 'update'])->name('admin.roles.update')->middleware('auth');
Route::delete('/admin/roles/{roles}', [RoleController::class, 'destroy'])->name('admin.roles.destroy')->middleware('auth');

//Rutas para el personal administrativo y docente del sistema

Route::get('/admin/personal/{tipo}', [PersonalController::class, 'index'])->name('admin.personal.index')->middleware('auth');
Route::get('/admin/personal/create/{tipo}', [PersonalController::class, 'create'])->name('admin.personal.create')->middleware('auth');
Route::post('/admin/personal/create', [PersonalController::class, 'store'])->name('admin.personal.store')->middleware('auth');
Route::get('/admin/personal/show/{personal}', [PersonalController::class, 'show'])->name('admin.personal.show')->middleware('auth');
Route::get('admin/personal/{id}/edit', [PersonalController::class, 'edit'])->name('admin.personal.edit');
Route::put('admin/personal/{id}', [PersonalController::class, 'update'])->name('admin.personal.update');
Route::delete('/admin/personal/{personal}', [PersonalController::class, 'destroy'])->name('admin.personal.destroy')->middleware('auth');

//Rutas para las formaciones del personal

// REEMPLAZA tus 3 rutas por estas 4:
Route::get('/admin/personal/{personal}/formaciones', [FormacionController::class, 'index'])->name('admin.personal.formaciones.index');
Route::get('/admin/personal/{personal}/formaciones/create', [FormacionController::class, 'create'])->name('admin.formaciones.create')->middleware('auth');
Route::post('/admin/personal/{personal}/formaciones', [FormacionController::class, 'store'])->name('admin.formaciones.store')->middleware('auth');
Route::get('/admin/personal/{personal}/formaciones/{formacion}/edit', [FormacionController::class, 'edit'])
    ->name('admin.formaciones.edit')
    ->middleware('auth');
Route::put('/admin/personal/{personal}/formaciones/{formacion}', [FormacionController::class, 'update'])
    ->name('admin.formaciones.update')
    ->middleware('auth');
Route::delete('/admin/personal/{personal}/formaciones/{formacion}', [FormacionController::class, 'destroy'])
    ->name('admin.formaciones.destroy')
    ->middleware('auth');




