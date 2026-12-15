<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\PagesController::class, 'home'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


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
    Route::delete('peticiones/{id}', 'destroy')->name('peticiones.delete');
    Route::post('peticiones/firmar/{id}', 'firmar')->name('peticiones.firmar');
});

Route::middleware('admin')->controller(\App\Http\Controllers\Admin\AdminPeticionesController::class)->group(function () {
    Route::get('admin', 'index')->name('admin.home');
    Route::get('admin/peticiones/index', 'index')->name('admin.peticiones.index');
    Route::get('admin/peticiones/{id}', 'show')->name('admin.peticiones.show');
    Route::get('admin/peticion/add', 'create')->name('admin.peticiones.create');
    Route::get('admin/peticiones/edit/{id}', 'edit')->name('admin.peticiones.edit');
    Route::post('admin/peticiones', 'store')->name('admin.peticiones.store');
    Route::delete('admin/peticiones/{id}', 'delete')->name('admin.peticiones.delete');
    Route::put('admin/peticiones/{id}', 'update')->name('admin.peticiones.update');
    Route::put('admin/peticiones/estado/{id}', 'cambiarEstado')->name('admin.peticiones.estado');
});

Route::middleware('admin')->controller(\App\Http\Controllers\Admin\AdminCategoriasController::class)->group(function () {
    Route::get('admin/categorias/index', 'index')->name('admin.categorias.index');
    Route::get('admin/categoria/add', 'create')->name('admin.categorias.create');
    Route::get('admin/categorias/edit/{id}', 'edit')->name('admin.categorias.edit');
    Route::get('admin/categorias/{id}', 'show')->name('admin.categorias.show');
    Route::post('admin/categorias', 'store')->name('admin.categorias.store');
    Route::put('admin/categorias/{id}', 'update')->name('admin.categorias.update');
    Route::delete('admin/categorias/{id}', 'delete')->name('admin.categorias.delete');
});

Route::middleware('admin')->controller(\App\Http\Controllers\Admin\AdminUsersController::class)->group(function () {
    Route::get('admin/users/index', 'index')->name('admin.users.index');
    Route::get('admin/users/edit/{id}', 'edit')->name('admin.users.edit');
    Route::get('admin/users/add', 'create')->name('admin.users.create');
    Route::get('admin/users/{id}', 'show')->name('admin.users.show');
    Route::post('admin/users', 'store')->name('admin.users.store');
    Route::put('admin/users/{id}', 'update')->name('admin.users.update');
    Route::delete('admin/users/{id}', 'delete')->name('admin.users.delete');
});

require __DIR__.'/auth.php';
