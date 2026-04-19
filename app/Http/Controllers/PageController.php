<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
class PageController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function about()
    {
        // Simulasi data statistik yang nantinya bisa diambil dari Database
        $stats = [
            'total' => 1500000,
            'darat' => 850000,
            'udara' => 350000,
            'laut' => 300000,
        ];

        return view('about', compact('stats'));
    }

    public function tracking(Request $request)
    {
        $resi = $request->query('resi');
        $data = null;

        if ($resi) {
            // Ini simulasi data, nanti kalau sudah pakai database tinggal tarik dari DB
            $data = [
                'no_resi' => $resi,
                'status' => 'On Delivery',
                'pengirim' => 'Budi Sudarsono - Jakarta',
                'penerima' => 'Siti Aminah - Surabaya',
                'layanan' => 'Reguler Darat',
                'tanggal_kirim' => '15 April 2026',
                'history' => [
                    ['waktu' => '19 April 2026 09:00', 'lokasi' => 'Surabaya', 'ket' => 'Paket sedang dibawa kurir menuju alamat penerima.'],
                    ['waktu' => '18 April 2026 21:00', 'lokasi' => 'Surabaya Hub', 'ket' => 'Paket telah tiba di pusat transit Surabaya.'],
                    ['waktu' => '17 April 2026 14:00', 'lokasi' => 'Semarang Central', 'ket' => 'Paket dalam perjalanan menuju Surabaya.'],
                    ['waktu' => '16 April 2026 10:00', 'lokasi' => 'Jakarta Hub', 'ket' => 'Paket telah diproses di gudang utama Jakarta.'],
                    ['waktu' => '15 April 2026 16:00', 'lokasi' => 'Jakarta Selatan', 'ket' => 'Paket telah diterima oleh agen KirimCepat.'],
                ]
            ];
        }

        return view('tracking', compact('data', 'resi'));
    }
}
