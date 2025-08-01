<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>P3IKM - Website Organisasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://via.placeholder.com/1920x600.png/333/fff?text=Selamat+Datang');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 8rem 0;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><b>P3IKM</b></a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.articles.index') }}">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Galeri</a></li>
                </ul>
                <div class="d-flex">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-light">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary me-2">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <header class="hero text-center">
        <div class="container">
            <h1 class="display-4">Website Resmi P3IKM</h1>
            <p class="lead">Pusat Informasi, Kegiatan, dan Manajemen Organisasi.</p>
        </div>
    </header>

    <main class="container my-5">
        <h2 class="text-center mb-4">Berita Terbaru</h2>
        <div class="row">
            @forelse ($latestArticles as $article)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $article->title }}</h5>
                            <p class="card-text">{{ Str::limit($article->content, 120) }}</p>
                            <a href="{{ route('public.articles.show', $article->slug) }}" class="btn btn-primary">Baca
                                Selengkapnya</a>
                        </div>
                        <div class="card-footer text-muted">
                            Diposting pada {{ $article->created_at->format('d M Y') }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="col text-center">
                    <p>Belum ada berita yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('public.articles.index') }}" class="btn btn-outline-dark">Lihat Semua Berita</a>
        </div>
    </main>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        <p>&copy; {{ date('Y') }} P3IKM. All Rights Reserved.</p>
    </footer>

</body>

</html>
