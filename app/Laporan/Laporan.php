<?php

namespace App\Laporan;

use App\Models\{Pemasukan, Pengeluaran};
use Illuminate\Support\Collection;

// Induk semua jenis laporan
abstract class Laporan
{
    protected Collection $dataTerfilter;
    protected int $totalPemasukan = 0;
    protected int $totalPengeluaran = 0;

    public function __construct(
        protected string $periodeAwal,
        protected string $periodeAkhir,
        Collection $data
    ) {
        $this->dataTerfilter = $data;
    }

    // Jumlahkan pemasukan dan pengeluaran
    protected function hitungTotal(): void
    {
        $this->totalPemasukan = $this->dataTerfilter
            ->filter(fn ($t) => $t instanceof Pemasukan)
            ->sum(fn ($t) => $t->getJumlah());

        $this->totalPengeluaran = $this->dataTerfilter
            ->filter(fn ($t) => $t instanceof Pengeluaran)
            ->sum(fn ($t) => $t->getJumlah());
    }

    public function getTotalPemasukan(): int { return $this->totalPemasukan; }
    public function getTotalPengeluaran(): int { return $this->totalPengeluaran; }
    public function getSelisih(): int { return $this->totalPemasukan - $this->totalPengeluaran; }

    // Wajib diisi oleh class turunan
    abstract public function generate(): void;
    abstract public function tampilkan(): array;
}
