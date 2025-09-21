<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [Homecontroller::class, 'index'])->name('home');
Route::get('product', [ProductController::class, 'index'])->name('product');
Route::get('about', [Aboutcontroller::class, 'index'])->name('about');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

route::prefix('administrator')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {
        route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        // data user
        route::prefix('user')
            ->name('user.')
            ->group(function () {
                route::get('/', [UserController::class, 'index'])->name('index');
            });

        // data category
        route::prefix('category')
            ->name('category.')
            ->group(function () {
                route::get('/', [CategoryController::class, 'index'])->name('index');
                route::post('/store', [CategoryController::class, 'store'])->name('store');
                route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('edit');
                route::put('/update/{id}', [CategoryController::class, 'update'])->name('update');
                route::delete('/destroy/{id}', [CategoryController::class, 'destroy'])->name('destroy');
            });

        // data product
        route::prefix('product')
            ->name('product.')
            ->group(function () {
                route::get('/', [AdminProductController::class, 'index'])->name('index');
                route::post('/store', [AdminProductController::class, 'store'])->name('store');
                route::get('/edit/{id}', [AdminProductController::class, 'edit'])->name('edit');
                route::put('/update/{id}', [AdminProductController::class, 'update'])->name('update');
                route::delete('/destroy/{id}', [AdminProductController::class, 'destroy'])->name('destroy');
            });
    });

// route::get('/dashboard', [DashboardController::class, 'index'])
//     ->middleware(['auth'])
//     ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
