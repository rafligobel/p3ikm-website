<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SuperAdmin\UserManagementController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';


Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/berita', [PublicController::class, 'articles'])->name('public.articles.index');
Route::get('/berita/{article:slug}', [PublicController::class, 'showArticle'])->name('public.articles.show');




// Rute untuk Halaman Admin yang bisa diakses oleh 'admin' dan 'superadmin'
Route::middleware(['auth', 'verified', \App\Http\Middleware\AdminMiddleware::class])
    ->prefix('admin') // Kita tambahkan prefix 'admin'
    ->name('admin.') // dan name 'admin.'
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Rute Resource untuk Berita/Artikel
        Route::resource('articles', ArticleController::class);

        // Nanti kita akan tambahkan rute manajemen konten di sini
        // Contoh:
        // Route::get('/admin/berita', [BeritaController::class, 'index'])->name('admin.berita.index');
    });


// Rute Khusus untuk Super Admin
Route::middleware(['auth', 'verified', \App\Http\Middleware\SuperAdminMiddleware::class])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        // Rute resource untuk manajemen user/admin
        Route::resource('users', UserManagementController::class);
    });
