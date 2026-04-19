@extends('layouts.app')

@section('title', 'Tentang Kami - KirimCepat')

@section('content')
<section class="bg-light py-5 mt-5">
    <div class="container py-4 text-center">
        <h1 class="fw-bold text-primary mb-3">Tentang KirimCepat</h1>
        <p class="text-muted lead mx-auto" style="max-width: 800px;">
            KirimCepat hadir sejak tahun 2010 untuk memberikan kemudahan pengiriman barang ke seluruh wilayah Indonesia. Kami menggabungkan teknologi pelacakan terkini dengan jaringan armada darat, laut, dan udara yang luas.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-md-6">
                <div class="card h-100 border-0 p-5 shadow-sm text-center" style="border-radius: 15px;">
                    <div class="mb-4">
                        <i class="fa-solid fa-eye fa-4x text-primary"></i>
                    </div>
                    <h3 class="fw-bold text-primary mb-3">Visi Kami</h3>
                    <p class="text-muted mb-0 fs-5">
                        Menjadi perusahaan logistik berbasis teknologi terdepan yang menjadi tulang punggung perekonomian dan perdagangan digital di seluruh Indonesia.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 border-0 p-5 shadow-sm text-center" style="border-radius: 15px;">
                    <div class="mb-4">
                        <i class="fa-solid fa-bullseye fa-4x text-primary"></i>
                    </div>
                    <h3 class="fw-bold text-primary mb-3">Misi Kami</h3>
                    <p class="text-muted mb-0 fs-5">
                        Memberikan layanan pengiriman yang aman, tepat waktu, dan harga yang transparan tanpa biaya tersembunyi, serta kemudahan akses informasi pelacakan secara *real-time*.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-primary text-white mt-4">
    <div class="container text-center">
        <h2 class="fw-bold mb-5">Kepercayaan Anda Dalam Angka</h2>
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <i class="fa-solid fa-box-open fa-3x mb-3"></i>
                <h2 class="fw-bold counter" data-target="{{ $stats['total'] }}">0</h2>
                <p class="mb-0">Total Paket Terkirim</p>
            </div>
            <div class="col-md-3 col-6">
                <i class="fa-solid fa-truck-moving fa-3x mb-3 text-warning"></i>
                <h2 class="fw-bold counter" data-target="{{ $stats['darat'] }}">0</h2>
                <p class="mb-0">Via Darat (Trucking)</p>
            </div>
            <div class="col-md-3 col-6">
                <i class="fa-solid fa-plane-departure fa-3x mb-3 text-warning"></i>
                <h2 class="fw-bold counter" data-target="{{ $stats['udara'] }}">0</h2>
                <p class="mb-0">Via Udara (Express)</p>
            </div>
            <div class="col-md-3 col-6">
                <i class="fa-solid fa-ship fa-3x mb-3 text-warning"></i>
                <h2 class="fw-bold counter" data-target="{{ $stats['laut'] }}">0</h2>
                <p class="mb-0">Via Laut (Cargo)</p>
            </div>
        </div>
    </div>
</section>
@endsection