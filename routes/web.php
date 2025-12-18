<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TiendaController;
use App\Http\Controllers\PerfilController;
use App\Http\Middleware\SoloAdminVendedor;

Route::get('/', function () {
    return view('welcome');
});

// Login y Logout
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// Tienda (Accesible para clientes)
Route::get('/tienda', [TiendaController::class, 'index'])->name('tienda.index');

// Dashboard 
Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'cliente') {
        return redirect()->route('tienda.index');
    }
    if ($user->role === 'vendedor') { 
        return redirect()->route('articulos.index');
    }
    
    // Solo admin ve el dashboard completo
    return app(DashboardController::class)->index();
})->name('dashboard');


Route::middleware(['auth'])->group(function () {
    
    // --- CARRITO DE COMPRAS ---
    Route::get('/carrito', [CarritoController::class, 'ver'])->name('carrito.ver');
    Route::get('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::get('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
    Route::get('/pagar', [CarritoController::class, 'pagar'])->name('carrito.pagar');

    // --- PERFIL DE USUARIO ---
    Route::get('/perfil/password', [PerfilController::class, 'edit'])->name('perfil.password');
    Route::post('/perfil/password', [PerfilController::class, 'update'])->name('perfil.update');

    Route::get('/dashboard/exportar', [DashboardController::class, 'exportarExcel'])->name('dashboard.excel');
});


Route::middleware(['auth', SoloAdminVendedor::class])->group(function () {
    

    Route::get('/articulos/papelera', [ArticuloController::class, 'papelera'])->name('articulos.papelera');
    Route::get('/articulos/restaurar/{id}', [ArticuloController::class, 'restaurar'])->name('articulos.restaurar');
    Route::get('/articulos/exportar', [ArticuloController::class, 'exportarExcel'])->name('articulos.excel');

    Route::get('/articulos', [ArticuloController::class, 'index'])->name('articulos.index');
    Route::get('/articulos/crear', [ArticuloController::class, 'create'])->name('articulos.create');
    Route::post('/articulos/guardar', [ArticuloController::class, 'store'])->name('articulos.store');
    Route::get('/articulos/editar/{id}', [ArticuloController::class, 'edit'])->name('articulos.edit');
    Route::put('/articulos/actualizar/{id}', [ArticuloController::class, 'update'])->name('articulos.update');
    Route::delete('/articulos/eliminar/{id}', [ArticuloController::class, 'destroy'])->name('articulos.destroy');
});