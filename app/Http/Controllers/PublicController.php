<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Halaman Beranda
    public function index()
    {
        // Ambil 5 berita terbaru untuk ditampilkan di beranda
        $latestArticles = Article::latest()->take(5)->get();
        return view('welcome', compact('latestArticles'));
    }

    // Halaman daftar semua berita
    public function articles()
    {
        $articles = Article::latest()->paginate(10);
        return view('public.articles.index', compact('articles'));
    }

    // Halaman detail berita
    public function showArticle(Article $article)
    {
        return view('public.articles.show', compact('article'));
    }
}
