<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KirimCepat - Solusi Logistik Anda')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="brand-logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-semibold">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('tracking') ? 'active' : '' }}" href="{{ route('tracking') }}">Cek Resi</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main style="min-height: 80vh;">
        @yield('content')
    </main>

    <footer class="bg-light text-dark py-5 mt-5 border-top">
        <div class="container">
            <div class="row g-4 text-start">
                
                <div class="col-lg-4 col-md-6">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo" class="brand-logo mb-3">
                    <p class="text-secondary small">
                        KirimCepat adalah penyedia jasa logistik terintegrasi yang melayani pengiriman domestik dan internasional. Kami berkomitmen memberikan solusi kargo terbaik dengan jangkauan terluas di Indonesia.
                    </p>
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-3 text-dark">Tautan</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}" class="text-secondary text-decoration-none small footer-link-light">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}" class="text-secondary text-decoration-none small footer-link-light">Tentang Kami</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none small footer-link-light">Lokasi Cabang</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none small footer-link-light">Kemitraan</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-3 text-dark">Hubungi Kami</h5>
                    <p class="text-secondary small mb-2">
                        <i class="fa-solid fa-location-dot me-2 text-primary"></i> 
                        Jl. Logistik Utama No. 88, Kav. 5-7, <br>Jakarta Selatan, 12340
                    </p>
                    <p class="text-secondary small mb-2">
                        <i class="fa-solid fa-phone me-2 text-primary"></i> (021) 1234-5678
                    </p>
                    <p class="text-secondary small mb-2">
                        <i class="fa-solid fa-envelope me-2 text-primary"></i> info@kirimcepat.co.id
                    </p>
                </div>

                <div class="col-lg-3 col-md-6 text-lg-end">
                    <h5 class="fw-bold mb-3 text-lg-end text-dark">Layanan Pelanggan</h5>
                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success btn-sm fw-bold rounded-pill px-4 mb-3 shadow-sm">
                        <i class="fa-brands fa-whatsapp me-2"></i> WhatsApp CS
                    </a>
                    <div class="mt-2">
                        <a href="#" class="text-secondary me-3 icon-hover"><i class="fa-brands fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-secondary me-3 icon-hover"><i class="fa-brands fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-secondary icon-hover"><i class="fa-brands fa-linkedin fa-lg"></i></a>
                    </div>
                </div>

            </div>

            <hr class="my-4" style="border-color: #ddd;">
            <div class="text-center">
                <p class="mb-0 text-secondary small">&copy; {{ date('Y') }} KirimCepat Logistics. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>