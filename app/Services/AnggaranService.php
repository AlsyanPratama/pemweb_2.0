<?php

namespace App\Services;

use App\Models\Anggaran;
use App\Repositories\AnggaranRepository;
use Illuminate\Support\Collection;

class AnggaranService
{
    public function __construct(private AnggaranRepository $anggaranRepo) {}

    // Perbarui kalau sudah ada, buat baru kalau belum
    public function aturAnggaranBulanan(int $bulan, int $tahun, int $total): Anggaran
    {
        $a = $this->anggaranRepo->cariByBulan($bulan, $tahun);

        if ($a) {
            $a->setTotalAnggaran($total);
            $a->setBatasHarian(min($a->getBatasHarian(), $total));

            return $this->anggaranRepo->perbarui($a);
        }

        return $this->anggaranRepo->simpan(new Anggaran([
            'bulan' => $bulan,
            'tahun' => $tahun,
            'total' => $total,
            'batas_harian' => 0,
        ]));
    }

    public function aturBatasHarian(int $bulan, int $tahun, int $batas): Anggaran
    {
        $a = $this->anggaranRepo->cariByBulan($bulan, $tahun)
            ?? throw new \DomainException('Tetapkan total anggaran bulan itu terlebih dahulu');

        $a->setBatasHarian($batas);

        if (!$a->validate()) {
            throw new \DomainException('Batas harian tidak boleh melebihi total anggaran');
        }

        return $this->anggaranRepo->perbarui($a);
    }

    public function hapusAnggaran(int $id): void
    {
        $this->anggaranRepo->hapus($id);
    }

    public function ambil(int $id): ?Anggaran
    {
        return $this->anggaranRepo->cariById($id);
    }

    public function ambilAnggaran(int $bulan, int $tahun): ?Anggaran
    {
        return $this->anggaranRepo->cariByBulan($bulan, $tahun);
    }

    public function ambilSemua(): Collection
    {
        return $this->anggaranRepo->ambilSemua()
            ->sortByDesc(fn ($a) => $a->tahun * 100 + $a->bulan)
            ->values();
    }
}
