<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Berita - P3IKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><b>P3IKM</b></a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link active"
                            href="{{ route('public.articles.index') }}">Berita</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-5">
        <h1 class="mb-4">Arsip Berita Organisasi</h1>
        @foreach ($articles as $article)
            <div class="card mb-3">
                <div class="card-body">
                    <h2 class="card-title h4">{{ $article->title }}</h2>
                    <p class="card-text text-muted small">Oleh: {{ $article->user->name }} |
                        {{ $article->created_at->format('d F Y') }}</p>
                    <p class="card-text">{{ Str::limit($article->content, 200) }}</p>
                    <a href="{{ route('public.articles.show', $article->slug) }}" class="btn btn-primary">Baca
                        Selengkapnya</a>
                </div>
            </div>
        @endforeach

        <div class="d-flex justify-content-center">
            {{ $articles->links() }}
        </div>
    </main>

    <footer class="bg-dark text-white text-center p-3 mt-auto">
        <p>&copy; {{ date('Y') }} P3IKM. All Rights Reserved.</p>
    </footer>
</body>

</html>
