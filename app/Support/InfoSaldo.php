<?php

namespace App\Support;

class InfoSaldo
{
    // Data ringkasan untuk Dashboard
    public function __construct(
        private int $saldo,
        private int $pengeluaranHariIni,
        private int $sisaBatasHarian,
        private int $sisaAnggaranBulanan,
        private int $batas,
        private int $total
    ) {}

    public function getSaldo(): int { return $this->saldo; }
    public function getPengeluaranHariIni(): int { return $this->pengeluaranHariIni; }
    public function getSisaBatasHarian(): int { return $this->sisaBatasHarian; }
    public function getSisaAnggaranBulanan(): int { return $this->sisaAnggaranBulanan; }
    public function getBatas(): int { return $this->batas; }
    public function getTotal(): int { return $this->total; }
}
