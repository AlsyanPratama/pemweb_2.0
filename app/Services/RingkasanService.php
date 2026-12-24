<?php

namespace App\Services;

use App\Models\Pengeluaran;
use App\Repositories\TransaksiRepository;
use App\Support\RingkasanPengeluaran;

class RingkasanService
{
    public function __construct(private TransaksiRepository $transaksiRepo) {}

    // Total kebutuhan dan keinginan pada satu bulan
    public function buatRingkasan(int $bulan, int $tahun): RingkasanPengeluaran
    {
        $data = $this->transaksiRepo->ambilSemua()->filter(
            fn ($t) => $t instanceof Pengeluaran
                && $t->tanggal->month === $bulan
                && $t->tanggal->year === $tahun
        );

        $jumlah = fn (string $jenis) => $data
            ->filter(fn ($t) => $t->getJenis() === $jenis)
            ->sum(fn ($t) => $t->getJumlah());

        return new RingkasanPengeluaran($jumlah('KEBUTUHAN'), $jumlah('KEINGINAN'));
    }
}
