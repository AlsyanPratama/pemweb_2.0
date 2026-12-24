<?php

namespace App\Services;

use App\Models\Pengeluaran;
use App\Repositories\TransaksiRepository;

class KlasifikasiService
{
    public function __construct(private TransaksiRepository $transaksiRepo) {}

    // Tandai pengeluaran sebagai kebutuhan atau keinginan
    public function tentukanJenis(int $idTransaksi, string $jenis): void
    {
        $p = $this->transaksiRepo->cariById($idTransaksi);

        if (!$p instanceof Pengeluaran) {
            throw new \DomainException('Hanya pengeluaran yang punya jenis');
        }

        $p->setJenis($jenis);
        $this->simpanKlasifikasi($p);
    }

    private function simpanKlasifikasi(Pengeluaran $p): void
    {
        $this->transaksiRepo->perbarui($p);
    }
}
