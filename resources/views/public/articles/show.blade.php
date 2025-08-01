{{-- File: resources/views/public/articles/show.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $article->title }} - P3IKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><b>P3IKM</b></a>
        </div>
    </nav>

    <main class="container my-5">
        <article>
            <h1 class="mb-3">{{ $article->title }}</h1>
            <p class="text-muted border-bottom pb-3">
                Ditulis oleh <strong>{{ $article->user->name }}</strong> pada
                {{ $article->created_at->format('l, d F Y') }}
            </p>
            <div class="mt-4" style="line-height: 1.8;">
                {!! nl2br(e($article->content)) !!}
            </div>
        </article>
        <a href="{{ route('public.articles.index') }}" class="btn btn-outline-dark mt-5">&larr; Kembali ke Daftar
            Berita</a>
    </main>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        <p>&copy; {{ date('Y') }} P3IKM. All Rights Reserved.</p>
    </footer>
</body>

</html>
