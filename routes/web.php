<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Middleware\AdminAuth;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Admin auth
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin (protected)
Route::middleware(AdminAuth::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/new', [AdminController::class, 'create'])->name('create');
    Route::post('/new', [AdminController::class, 'store'])->name('store');
    Route::get('/edit/{slug}', [AdminController::class, 'edit'])->name('edit');
    Route::put('/edit/{slug}', [AdminController::class, 'update'])->name('update');
    Route::delete('/posts/{slug}', [AdminController::class, 'destroy'])->name('destroy');
});
