<?php

namespace App\Services;

use App\Laporan\{Laporan, LaporanKategori, LaporanPeriode};
use App\Repositories\{AnggaranRepository, KategoriRepository, TransaksiRepository};
use Illuminate\Support\Collection;

class LaporanService
{
    public function __construct(
        private TransaksiRepository $transaksiRepo,
        private KategoriRepository $kategoriRepo,
        private AnggaranRepository $anggaranRepo
    ) {}

    // Pilih jenis laporan sesuai permintaan
    public function terimaPermintaan(string $awal, string $akhir, ?int $kategoriId = null): Laporan
    {
        if ($awal > $akhir) {
            throw new \DomainException('Periode awal tidak boleh melebihi periode akhir');
        }

        $data = $this->ambilData($awal, $akhir);

        if ($kategoriId) {
            $kategori = $this->kategoriRepo->cariById($kategoriId)
                ?? throw new \DomainException('Kategori tidak ditemukan');
            $laporan = new LaporanKategori($awal, $akhir, $data, $kategori);
        } else {
            $laporan = new LaporanPeriode($awal, $akhir, $data);
        }

        $laporan->generate();

        return $laporan;
    }

    private function ambilData(string $awal, string $akhir): Collection
    {
        return $this->transaksiRepo->cariByPeriode($awal, $akhir);
    }
}
