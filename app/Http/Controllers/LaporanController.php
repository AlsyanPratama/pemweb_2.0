<?php

namespace App\Http\Controllers;

use App\Services\{KategoriService, LaporanService};
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $r, LaporanService $service, KategoriService $kategori)
    {
        // Tanggal laporan tidak boleh melebihi hari ini
        $r->validate([
            'awal' => 'nullable|date|before_or_equal:today',
            'akhir' => 'nullable|date|after_or_equal:awal|before_or_equal:today',
            'kategori_id' => 'nullable|integer',
        ], [
            'awal.before_or_equal' => 'Tanggal awal tidak boleh melebihi hari ini.',
            'akhir.before_or_equal' => 'Tanggal akhir tidak boleh melebihi hari ini.',
            'akhir.after_or_equal' => 'Periode akhir harus setelah periode awal.',
        ]);

        // Bawaan: dari awal bulan sampai hari ini
        $awal = $r->query('awal') ?: now()->startOfMonth()->toDateString();
        $akhir = $r->query('akhir') ?: now()->toDateString();

        // Buat laporan, tampilkan pesan kalau ditolak
        try {
            $laporan = $service->terimaPermintaan($awal, $akhir, (int) $r->query('kategori_id') ?: null);
        } catch (\DomainException $e) {
            return redirect()->route('laporan')->withErrors($e->getMessage());
        }

        return view('laporan', [
            'laporan' => $laporan,
            'hasil' => $laporan->tampilkan(),
            'awal' => $awal,
            'akhir' => $akhir,
            'kategori' => $kategori->ambilSemuaKategori(),
        ]);
    }
}