<?php

namespace App\Http\Controllers;

use App\Services\{KategoriService, LaporanService};
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $r, LaporanService $service, KategoriService $kategori)
    {
        $r->validate(['awal' => 'nullable|date', 'akhir' => 'nullable|date|after_or_equal:awal', 'kategori_id' => 'nullable|integer'], ['akhir.after_or_equal' => 'Periode akhir harus setelah periode awal.']);
        $awal = $r->query('awal') ?: now()->startOfMonth()->toDateString();
        $akhir = $r->query('akhir') ?: now()->endOfMonth()->toDateString();

        try {
            $laporan = $service->terimaPermintaan($awal, $akhir, (int) $r->query('kategori_id') ?: null);
        } catch (\DomainException $e) {
            return redirect()->route('laporan')->withErrors($e->getMessage());
        }

        return view('laporan', ['laporan' => $laporan, 'hasil' => $laporan->tampilkan(), 'awal' => $awal, 'akhir' => $akhir, 'kategori' => $kategori->ambilSemuaKategori()]);
    }
}
