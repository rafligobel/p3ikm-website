<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>P3IKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        /* Mendefinisikan Palet Warna dari Logo */
        :root {
            --p3ikm-blue-dark: #0B4C8A;
            --p3ikm-blue-light: #1E90FF;
            --p3ikm-background: #F0F8FF;
            --p3ikm-text-dark: #333;
            --p3ikm-white: #ffffff;
        }

        /* html {
            scroll-behavior: smooth;
        } */

        body {
            font-family: 'Lato', sans-serif;
            /* Font default untuk seluruh isi teks */
            background-color: var(--p3ikm-background);
            color: var(--p3ikm-text-dark);
            font-size: 16px;
            /* Ukuran font dasar agar nyaman dibaca */
        }

        /* Terapkan font khusus untuk semua jenis judul */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .navbar-brand b {
            font-family: 'Montserrat', sans-serif;
        }

        /* Navigasi */
        .navbar {
            background-color: var(--p3ikm-blue-dark);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand img {
            height: 50px;
            margin-right: 10px;
        }

        /* == PERUBAHAN DI SINI: Bagian Hero == */
        .hero {
            background: linear-gradient(rgba(11, 76, 138, 0.85), rgba(11, 76, 138, 0.85)), url('https://images.pexels.com/photos/3184418/pexels-photo-3184418.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');
            background-size: cover;
            background-position: center;
            color: var(--p3ikm-white);
            min-height: 80vh;
            display: flex;
            align-items: center;
        }

        .hero h1 {
            font-weight: 700;
            font-size: 3.5rem;
        }

        .hero-logo {
            max-width: 100%;
            /* Ukuran logo di hero section */
            height: auto;
            filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.3));
        }

        /* Konten Section */
        section {
            padding: 60px 0;
        }

        h2 {
            font-weight: 600;
            color: var(--p3ikm-blue-dark);
        }

        /* Tombol & Card */
        .btn-primary {
            background-color: var(--p3ikm-blue-light);
            border-color: var(--p3ikm-blue-light);
            padding: 10px 20px;
            font-weight: 700;
            /* Menggunakan font tebal */
            font-family: 'Montserrat', sans-serif;
            /* Tombol juga pakai font judul */
        }

        .btn-primary:hover {
            background-color: var(--p3ikm-blue-dark);
            border-color: var(--p3ikm-blue-dark);
        }

        .card {
            border: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        /* Footer */
        .footer {
            background-color: var(--p3ikm-blue-dark);
            color: var(--p3ikm-white);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#hero">
                <img src="{{ asset('images/logoo.png') }}" alt="Logo P3IKM">
                <b>P3IKM</b>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#hero">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang-kami">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#berita">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kegiatan">Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
                </ul>
                <div class="d-flex">
                    @auth
                        {{-- Jika pengguna sudah login, tampilkan tombol Dashboard --}}
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-light">Dashboard</a>
                    @else
                        {{-- Jika belum login, tampilkan tombol Login --}}
                        <a href="{{ route('login') }}" class="btn btn-light">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- == PERUBAHAN DI SINI: Struktur HTML Hero Section == --}}
    <header id="hero" class="hero">
        <div class="container">
            <div class="row align-items-center">
                {{-- Kolom untuk Teks --}}
                <div class="col-md-7 text-start">
                    <h1 class="display-4">Website Resmi P3IKM</h1>
                    <p class="lead my-3">Pusat Informasi, Kegiatan, dan Manajemen Organisasi.</p>
                </div>
                {{-- Kolom untuk Logo --}}
                <div class="col-md-5 text-center text-md-end">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo P3IKM Besar" class="hero-logo">
                </div>
            </div>
        </div>
    </header>

    <main class="container my-5">
        <section id="tentang-kami">
            <h2 class="text-center mb-4">Tentang Kami</h2>

            {{-- Ganti paragraf ini --}}
            <p class="text-center col-md-8 mx-auto">
                {{-- Tampilkan teks dari database, atau pesan default jika kosong --}}
                {!! $aboutUs->value ?? 'Informasi tentang kami belum tersedia.' !!}
            </p>

        </section>

        <hr class="my-5">

        <section id="berita">
            <h2 class="text-center mb-4">Berita Terbaru</h2>
            <div class="row">
                @forelse ($latestArticles as $article)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $article->title }}</h5>
                                <p class="card-text">{{ Str::limit($article->content, 120) }}</p>
                                <a href="#" class="btn btn-primary">Baca Selengkapnya</a>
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
        </section>

        <hr class="my-5">

        <section id="kegiatan">
            <h2 class="text-center mb-4">Kegiatan</h2>
            <p class="text-center">Informasi mengenai kegiatan akan ditampilkan di sini.</p>
        </section>

        <hr class="my-5">

        <section id="galeri">
            <h2 class="text-center mb-4">Galeri</h2>
            <p class="text-center">Galeri foto dan video kegiatan akan ditampilkan di sini.</p>
        </section>
    </main>

    <footer class="footer p-4 mt-5">
        <div class="container text-center">
            <p>&copy; {{ date('Y') }} Bidang Informasi dan Komunikai</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Jalankan script setelah semua halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Temukan semua link navigasi yang punya tanda '#'
            const navLinks = document.querySelectorAll('.nav-link[href^="#"]');

            // 2. Tambahkan 'event listener' untuk setiap link
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    // 3. Matikan fungsi asli link (agar tidak langsung loncat)
                    e.preventDefault();

                    // 4. Ambil ID tujuan dari link (misal: '#berita')
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);

                    // 5. Jika elemen tujuan ada, scroll ke elemen tersebut
                    if (targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth', // Animasi scroll halus
                            block: 'center' // Posisikan di TENGAH layar
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>
