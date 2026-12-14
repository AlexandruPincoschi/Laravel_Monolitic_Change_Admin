<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\PagesController::class, 'home'])->name('home');


use App\Http\Controllers\UserController;
use App\Http\Controllers\PeticioneController;
use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Http\Controllers\CategoriaController;

Route::controller(CategoriaController::class)->group(function () {
    Route::get('categorias', 'index');
    Route::get('categoria/{categoria}', 'show');
    Route::post('categoria', 'store');
    Route::get('categoria/{id}/peticiones', 'listPeticiones');
});
Route::controller(UserController::class)->group(function () {
    Route::get('users', 'index');
    Route::get('user/{user}', 'show');
    Route::post('user', 'register');
    Route::get('user/{id}/peticiones', 'listPeticiones');
});
Route::controller(PeticioneController::class)->group(function () {
    Route::get('peticiones', 'index');
    Route::get('peticion/{peticion}', 'show');
    Route::post('peticion', 'create');
    Route::post('peticion', 'store');
    Route::post('user/{user}/peticiones/{peticione}/firmar', 'firmar');
    Route::get('peticion/{id}/categoria', 'verCategoria');
    Route::get('peticion/{id}/firmantes', 'verFirmantes');
    Route::put('peticion/{id}/estado', 'updateEstado');
    Route::put('peticion/{id}', 'update');
    Route::delete('peticion/{id}', 'destroy');
});

Route::get('/users/firmas', [UserController::class, 'peticionesFirmadas'])->middleware('auth');

Route::controller(PeticioneController::class)->group(function () {
    Route::get('peticiones/index', 'index')->name('peticiones.index');
    Route::get('mispeticiones', 'listMine')->name('peticiones.mine');
    Route::get('peticionesfirmadas', 'peticionesFirmadas')->name('peticiones.peticionesfirmadas');
    Route::get('peticion/add', 'create')->name('peticiones.create');
    Route::get('peticiones/edit/{id}', 'edit')->name('peticiones.edit');
    Route::get('peticiones/{id}', 'show')->name('peticiones.show');
    Route::post('peticion', 'store')->name('peticiones.store');
    Route::put('peticiones/{id}', 'update')->name('peticiones.update');
    Route::delete('peticiones/{id}', 'delete')->name('peticiones.delete');
    Route::post('peticiones/firmar/{id}', 'firmar')->name('peticiones.firmar');
});
