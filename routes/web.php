<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\SettingController; // Tambahkan ini
use App\Http\Controllers\SuperAdmin\UserManagementController;

/*
|--------------------------------------------------------------------------
| Rute Website P3IKM
|--------------------------------------------------------------------------
*/

// == BAGIAN PUBLIK ==
// Rute untuk landing page utama yang bisa diakses semua orang.
Route::get('/', [HomeController::class, 'index'])->name('home');

// Rute untuk menampilkan detail artikel (ketika tombol "Baca Selengkapnya" diklik)
// Kita akan buat controller baru yang lebih simpel untuk ini jika diperlukan.
// Untuk sekarang kita bisa arahkan ke ArticleController.
Route::get('/berita/{article:slug}', [ArticleController::class, 'showPublic'])->name('public.articles.show');


// == BAGIAN OTENTIKASI ==
// Termasuk rute login, logout, register, dll.
require __DIR__ . '/auth.php';


// == BAGIAN PENGGUNA TERDAFTAR ==
// Rute untuk halaman profil pengguna yang sudah login.
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// == BAGIAN ADMIN ==
// Semua rute di sini hanya bisa diakses oleh pengguna dengan role 'admin' atau 'superadmin'.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin, arahkan langsung ke daftar artikel.
    Route::get('/dashboard', [ArticleController::class, 'index'])->name('dashboard');

    // Rute untuk mengelola Artikel (Berita).
    Route::resource('articles', ArticleController::class);

    // Rute untuk mengelola Pengaturan Website (seperti "Tentang Kami").
    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});


// == BAGIAN SUPER ADMIN ==
// Rute ini hanya bisa diakses oleh pengguna dengan role 'superadmin'.
Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    
    // Rute untuk mengelola Pengguna (Admin).
    Route::resource('users', UserManagementController::class);

});