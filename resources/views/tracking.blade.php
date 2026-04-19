@extends('layouts.app')

@section('title', 'Lacak Kiriman - KirimCepat')

@section('content')
<section class="bg-light py-5 mt-5">
    <div class="container py-4">
        <h2 class="fw-bold text-center mb-4">Lacak Kiriman Anda</h2>
        
        <div class="row justify-content-center mb-5">
            <div class="col-md-6">
                <form action="{{ route('tracking') }}" method="GET">
                    <div class="input-group shadow-sm">
                        <input type="text" name="resi" class="form-control form-control-lg" placeholder="Masukkan Nomor Resi..." value="{{ $resi }}">
                        <button class="btn btn-primary px-4 fw-bold" type="submit">LACAK</button>
                    </div>
                </form>
            </div>
        </div>

        @if($data)
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3 border-bottom pb-2">Informasi Pengiriman</h5>
                        <div class="mb-3">
                            <small class="text-muted d-block">Nomor Resi</small>
                            <span class="fw-bold text-primary">{{ $data['no_resi'] }}</span>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">Status Saat Ini</small>
                            <span class="badge bg-success">{{ $data['status'] }}</span>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">Layanan</small>
                            <span>{{ $data['layanan'] }}</span>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">Pengirim</small>
                            <span>{{ $data['pengirim'] }}</span>
                        </div>
                        <div>
                            <small class="text-muted d-block">Penerima</small>
                            <span>{{ $data['penerima'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-4 border-bottom pb-2">Histori Perjalanan Paket</h5>
                        
                        <div class="tracking-timeline">
                            @foreach($data['history'] as $key => $h)
                            <div class="timeline-item {{ $key == 0 ? 'active' : '' }}">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="fw-bold mb-1 text-primary">{{ $h['lokasi'] }}</h6>
                                        <small class="text-muted">{{ $h['waktu'] }}</small>
                                    </div>
                                    <p class="text-secondary small mb-0">{{ $h['ket'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>
        </div>
        @elseif($resi)
        <div class="text-center py-5">
            <i class="fa-solid fa-circle-exclamation fa-3x text-warning mb-3"></i>
            <h4>Nomor Resi Tidak Ditemukan</h4>
            <p class="text-muted">Pastikan nomor yang Anda masukkan sudah benar.</p>
        </div>
        @endif
    </div>
</section>
@endsection