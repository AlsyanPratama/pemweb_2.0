<?php

namespace App\Laporan;

use App\Models\Pemasukan;

class LaporanPeriode extends Laporan
{
    private array $rekapHarian = [];

    // Susun rekap masuk dan keluar per tanggal
    public function generate(): void
    {
        $this->hitungTotal();

        foreach ($this->dataTerfilter->sortBy(fn ($t) => $t->getTanggal()) as $t) {
            $tanggal = $t->getTanggal();
            $this->rekapHarian[$tanggal] ??= ['masuk' => 0, 'keluar' => 0];

            $kolom = $t instanceof Pemasukan ? 'masuk' : 'keluar';
            $this->rekapHarian[$tanggal][$kolom] += $t->getJumlah();
        }
    }

    public function tampilkan(): array
    {
        return ['jenis' => 'periode', 'rekap' => $this->rekapHarian];
    }
}
