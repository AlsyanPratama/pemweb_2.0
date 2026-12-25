<?php

namespace App\Http\Controllers;

use App\Services\{PemantauService, RingkasanService, TransaksiService};

class DashboardController extends Controller
{
    public function index(PemantauService $pantau, RingkasanService $ringkasan, TransaksiService $transaksi)
    {
        return view('dashboard', [
            'info' => $pantau->tampilkanInformasi(),
            'peringatan' => $pantau->cekPeringatan(),
            'ringkasan' => $ringkasan->buatRingkasan(now()->month, now()->year),
            'daftar' => $transaksi->tampilkanRiwayat()->take(5),
        ]);
    }
}
