<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;

// ============================
// Registro y login
// ============================

// Registro
Route::post('/registro', [RegisterController::class, 'store'])->name('registro.store');

// Login
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ============================
// Productos públicos
// ============================

// Lista general
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Productos por categoría (id)
Route::get('/products/categoria/{id}', [ProductController::class, 'byCategory'])->name('products.byCategory');

// Filtros específicos
Route::get('/products/aseo', [ProductController::class, 'aseo'])->name('products.aseo');
Route::get('/products/bebidas', [ProductController::class, 'bebidas'])->name('products.bebidas');
Route::get('/products/comidas', [ProductController::class, 'comidas'])->name('products.comidas');

// ============================
// Categorías
// ============================



// ============================
// Admin protegido (productos)
// ============================

Route::middleware(['usuario'])->group(function () {

    // Crear producto
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');

    // Editar producto
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');

    // Eliminar producto
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
});

// ============================
// Página principal o login
// ============================
Route::get('/index', [LoginController::class, 'index'])->name('login.form');




// Página de categoría dinámica (la vista categories.show)

Route::get('/categories/create', [CategoryController::class, 'create'])
    ->name('categories.create')
    ->middleware('auth');

Route::post('/categories', [CategoryController::class, 'store'])
    ->name('categories.store')
    ->middleware('auth');

    
Route::get('/categories/{id}', [ProductController::class, 'byCategory'])->name('categories.show');



