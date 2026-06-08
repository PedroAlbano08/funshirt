<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth', 'user.type:A'])->group(function () {
    Route::get('/admin', function () {
        return 'Área do Administrador';
    })->name('admin.dashboard');
});

Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{image}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');

Route::patch('/cart/{key}', [CartController::class, 'update'])->name('cart.update');

Route::delete('/cart/{key}', [CartController::class, 'remove'])->name('cart.remove');

Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

Route::middleware(['auth', 'user.type:F'])->group(function () {
    Route::get('/employee', function () {
        return 'Área do Funcionário';
    })->name('employee.dashboard');
});

Route::middleware(['auth', 'user.type:C'])->group(function () {
    Route::get('/customer', function () {
        return 'Área do Cliente';
    })->name('customer.dashboard');
});
Route::middleware(['auth', 'user.type:A'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

Route::middleware(['auth', 'user.type:F'])->group(function () {
    Route::get('/employee', function () {
        return view('employee.dashboard');
    })->name('employee.dashboard');
});

Route::middleware(['auth', 'user.type:C'])->group(function () {
    Route::get('/customer', function () {
        return view('customer.dashboard');
    })->name('customer.dashboard');
});


require __DIR__.'/auth.php';
