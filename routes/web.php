<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\loginController;


// Mostrar vista login


// Registro
Route::post('/registro', [RegisterController::class, 'store'])->name('registro.store');

// Login REAL
Route::post('/login', [loginController::class, 'login'])->name('login');

// Productos públicos
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/bebidas', [ProductController::class, 'bebidas'])->name('products.bebidas');
Route::get('/products/comidas', [ProductController::class, 'comidas'])->name('products.comidas');

// Admin protegido
Route::middleware(['usuario'])->group(function () {
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
});

Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');


// Rutas CRUD completas con resource
Route::resource('products', ProductController::class);


