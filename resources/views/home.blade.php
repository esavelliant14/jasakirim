@extends('layouts.app')

@section('title', 'Beranda - KirimCepat')

@section('content')
<section class="hero-section d-flex align-items-center">
    <div class="container mt-5">
        <div class="row align-items-center mt-4">
            <div class="col-lg-6 text-white mb-5 mb-lg-0">
                <h1 class="display-4 fw-bold mb-3">Pengiriman Cepat, Aman & Terpercaya</h1>
                <p class="lead mb-4">Sistem pelacakan real-time dan tarif yang kompetitif untuk seluruh pelosok nusantara.</p>
            </div>
            
            <div class="col-lg-6">
                <div class="card shadow-lg border-0 rounded-4 p-4">
                    <h5 class="mb-3 text-secondary"><i class="fa-solid fa-box me-2"></i>Lacak Paket</h5>
                    <div class="input-group mb-3">
                        <input type="text" id="input-resi" class="form-control form-control-lg" placeholder="Masukkan Nomor Resi">
                    </div>
                    <button onclick="lacakResi()" class="btn btn-primary w-100 btn-lg fw-bold">LACAK SEKARANG</button>
                    <div id="hasil-widget" class="mt-4 p-3 bg-light rounded text-center" style="display: none;"></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection