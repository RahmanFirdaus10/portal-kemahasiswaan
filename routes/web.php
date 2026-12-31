<?php

use App\Http\Controllers\Admin\ClubController;
use App\Http\Controllers\Admin\ClubEventController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/ukm', [PublicController::class, 'clubs'])->name('clubs');
Route::get('/ukm/{club}', [PublicController::class, 'club'])->name('clubs.show');
Route::get('/agenda', [PublicController::class, 'events'])->name('events');
Route::get('/info/{post}', [PublicController::class, 'post'])->name('posts.show');

// Login admin (maksimal 5 percobaan per menit)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// CRUD admin: wajib login DAN is_admin
Route::middleware(['auth', AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/clubs');
    Route::resource('clubs', ClubController::class)->except('show')->parameters(['clubs' => 'club:id']);
    Route::resource('events', ClubEventController::class)->except('show');
    Route::resource('posts', PostController::class)->except('show');
});
