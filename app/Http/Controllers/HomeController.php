<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Setting;
// Asumsikan Anda akan membuat Model ini nanti
// use App\Models\Activity; 
// use App\Models\Gallery;

class HomeController extends Controller
{
    /**
     * Menyiapkan dan menampilkan data untuk landing page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // 1. Mengambil 3 artikel (berita) terbaru
        $latestArticles = Article::latest()->take(3)->get();

        // 2. Mengambil teks "Tentang Kami" dari database
        $aboutUs = Setting::where('key', 'about_us')->first();

        // 3. Mengambil 4 kegiatan terbaru (LENGKAPI)
        // Catatan: Baris ini bisa diaktifkan setelah Anda membuat Model 'Activity'
        // $latestActivities = \App\Models\Activity::latest()->take(4)->get();

        // 4. Mengambil 6 foto galeri terbaru (LENGKAPI)
        // Catatan: Baris ini bisa diaktifkan setelah Anda membuat Model 'Gallery'
        // $galleryItems = \App\Models\Gallery::latest()->take(6)->get();

        // 5. Mengirim semua data ke view 'welcome'
        return view('welcome', [
            'latestArticles' => $latestArticles,
            'aboutUs'        => $aboutUs,
            // 'latestActivities' => $latestActivities, // Data untuk section kegiatan
            // 'galleryItems'     => $galleryItems,     // Data untuk section galeri
        ]);
    }
}
