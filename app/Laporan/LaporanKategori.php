<?php

namespace App\Laporan;

use App\Models\{Kategori, Pengeluaran};
use Illuminate\Support\Collection;

class LaporanKategori extends Laporan
{
    private float $persentaseDariTotal = 0;
    private Collection $semua;

    // Data disaring sesuai kategori yang dipilih
    public function __construct(string $awal, string $akhir, Collection $data, private Kategori $kategori)
    {
        parent::__construct($awal, $akhir, $data->where('kategori_id', $kategori->id)->values());
        $this->semua = $data;
    }

    // Hitung porsi kategori ini dari seluruh pengeluaran
    public function generate(): void
    {
        $this->hitungTotal();

        $total = $this->semua
            ->filter(fn ($t) => $t instanceof Pengeluaran)
            ->sum(fn ($t) => $t->getJumlah());

        $this->persentaseDariTotal = $total ? $this->totalPengeluaran / $total * 100 : 0;
    }

    public function tampilkan(): array
    {
        return [
            'jenis' => 'kategori',
            'kategori' => $this->kategori,
            'persen' => $this->persentaseDariTotal,
            'rows' => $this->dataTerfilter,
        ];
    }
}
