<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\AiChatController;

/*
|--------------------------------------------------------------------------
| Public Routes (Bisa Diakses Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/berita', [PostController::class, 'index'])->name('public.berita.index');
Route::get('/berita/post/{slug}', [PostController::class, 'showPost'])->name('public.berita.show');

Route::get('/status-laporan', function () {
    return view('statuses');
});

/*
|--------------------------------------------------------------------------
| Protected Routes (Wajib Login / Auth Middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // Fitur Chat dengan AI
    Route::get('/ai-chat', [AiChatController::class, 'index'])->name('ai.chat');
    Route::post('/ai-chat/send', [AiChatController::class, 'sendMessage'])->name('ai.chat.send');

    // Fitur Pelaporan Aduan
    Route::get('/laporkan', [ReportController::class, 'create'])->name('reports');
    Route::post('/laporkan', [ReportController::class, 'store']);

    // Manajemen Profile User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Berita Dashboard Admin (Menggunakan Explicit Route Model Binding 'post')
    Route::resource('dashboard/berita', PostController::class)
        ->names('berita')
        ->parameters([
            'berita' => 'post:slug'
        ]);
});

/*
|--------------------------------------------------------------------------
| Dashboard & Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__ . '/auth.php';