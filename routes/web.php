<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\Api\CartController; 
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Models\Product;


// ruta de la página principal (mostrará la vista SPA)
Route::get('/', function () {
    return view('app'); // usa la plantilla `app.blade.php` existente
})->name('home');

// todas las rutas relacionadas con admin viven dentro del prefijo `api`
Route::prefix('api')->name('api.')->middleware('web')->group(function () {
    // --- RUTAS PÚBLICAS DE LA API ---
    Route::get('/products', action: [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{slug}', action: [ProductController::class, 'show'])->name('products.show');

    Route::post('/cart/validate', [CartController::class, 'validate'])->name('cart.validate');
    
    Route::post('/checkout/intent', [CheckoutController::class, 'createIntent'])->name('checkout.createIntent');
    Route::post('/checkout/confirm', [CheckoutController::class, 'confirm'])->name('checkout.confirm');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    // --- RUTAS DE AUTENTICACIÓN DE LA API ---
    Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
    Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register');

    // --- RUTAS PROTEGIDAS DE LA API ---
    Route::middleware('auth:web')->group(function () {
        Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
        Route::get('/user', function (Request $request) {
            return $request->user();
        })->name('user');

        // CRUD de Productos (admin)
        Route::get('/admin/products/list', [AdminProductController::class, 'list'])->name('admin.products.list');
        Route::post('/admin/products', [AdminProductController::class, 'store'])->name('admin.products.store');
        Route::put('/admin/products/{id}', [AdminProductController::class, 'update'])->name('admin.products.update');
        Route::delete('/admin/products/{id}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');
    });
});

// SPA catch-all: cualquier otra URL la maneja la app Vue
Route::get('/{any}', function () {
    return view('app'); // redirige a la vista principal de Vue
})->where('any', '.*');
