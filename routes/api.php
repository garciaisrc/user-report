<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\Controltareas;

Route::post('register', [UserAuthController::class, 'register']); // Ruta para registrar usuarios
Route::post('login', [UserAuthController::class, 'login']);       // Ruta para iniciar sesión
Route::middleware('auth:sanctum')->post('logout', [UserAuthController::class, 'logout']); // Ruta para cerrar sesión, protegida por Sanctum
Route::get('/users', [UserAuthController::class, 'listUsers'])->middleware('auth:sanctum');
Route::put('/user/{id}', [UserAuthController::class, 'updateUser'])->middleware('auth:sanctum');// Modificar usuario
Route::delete('/user/{id}', [UserAuthController::class, 'deleteUser'])->middleware('auth:sanctum');
Route::get('tasks',[Controltareas::class, 'index'])->name('tareas.index');
Route::post('tasks',[Controltareas::class,'store'])->name('tareas.store');
Route::put('tasks/{id}', [Controltareas::class, 'update'])->name('tareas.update');
Route::delete('tasks/{id}', [Controltareas::class, 'destroy'])->name('tareas.destroy');


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});