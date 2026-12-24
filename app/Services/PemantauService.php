<?php

namespace App\Services;

use App\Models\{Anggaran, Pengeluaran};
use App\Repositories\{AnggaranRepository, TransaksiRepository};
use App\Support\{InfoSaldo, Peringatan};

class PemantauService
{
    public function __construct(
        private TransaksiRepository $transaksiRepo,
        private AnggaranRepository $anggaranRepo
    ) {}

    // Anggaran bulan berjalan
    private function anggaran(): ?Anggaran
    {
        return $this->anggaranRepo->cariByBulan(now()->month, now()->year);
    }

    private function keluar(callable $f): int
    {
        return $this->transaksiRepo->ambilSemua()
            ->filter(fn ($t) => $t instanceof Pengeluaran && $f($t))
            ->sum(fn ($t) => $t->getJumlah());
    }

    private function hitungPengeluaranHariIni(): int
    {
        $hari = now()->toDateString();

        return $this->keluar(fn ($t) => $t->getTanggal() === $hari);
    }

    private function hitungSaldo(): int
    {
        return $this->transaksiRepo->ambilSemua()->sum(fn ($t) => $t->getNominalEfektif());
    }

    private function hitungSisaBatasHarian(): int
    {
        $a = $this->anggaran();

        return $a ? $a->getBatasHarian() - $this->hitungPengeluaranHariIni() : 0;
    }

    private function hitungSisaAnggaranBulanan(): int
    {
        $a = $this->anggaran();
        $bulan = now()->format('Y-m');

        return $a
            ? $a->getTotalAnggaran() - $this->keluar(fn ($t) => str_starts_with($t->getTanggal(), $bulan))
            : 0;
    }

    public function tampilkanInformasi(): InfoSaldo
    {
        $a = $this->anggaran();

        return new InfoSaldo(
            $this->hitungSaldo(),
            $this->hitungPengeluaranHariIni(),
            $this->hitungSisaBatasHarian(),
            $this->hitungSisaAnggaranBulanan(),
            $a?->getBatasHarian() ?? 0,
            $a?->getTotalAnggaran() ?? 0
        );
    }

    // Tentukan pesan dan level peringatan
    public function cekPeringatan(): Peringatan
    {
        $i = $this->tampilkanInformasi();

        if (!$i->getTotal()) {
            return new Peringatan('Belum ada anggaran bulan ini. Atur di menu Anggaran Bulanan.', 'AMAN');
        }
        if ($i->getSisaAnggaranBulanan() < 0) {
            return new Peringatan('Anggaran bulanan sudah terlampaui!', 'MELEBIHI BATAS');
        }
        if (!$i->getBatas()) {
            return new Peringatan('Batas harian belum diatur.', 'AMAN');
        }

        $persen = $i->getPengeluaranHariIni() / $i->getBatas() * 100;

        if ($persen > 100) {
            return new Peringatan('Pengeluaran hari ini melebihi batas harian (' . round($persen) . '%).', 'MELEBIHI BATAS');
        }
        if ($persen >= 80) {
            return new Peringatan('Pengeluaran hari ini sudah ' . round($persen) . '% dari batas harian.', 'HAMPIR HABIS');
        }

        return new Peringatan('Pengeluaran hari ini masih aman.', 'AMAN');
    }
}
