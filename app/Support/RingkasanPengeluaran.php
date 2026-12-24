<?php

namespace App\Support;

class RingkasanPengeluaran
{
    public function __construct(private int $totalKebutuhan, private int $totalKeinginan) {}

    public function getTotalKebutuhan(): int { return $this->totalKebutuhan; }
    public function getTotalKeinginan(): int { return $this->totalKeinginan; }

    // Persentase keinginan dari seluruh pengeluaran
    public function getPersentaseKeinginan(): float
    {
        $total = $this->totalKebutuhan + $this->totalKeinginan;

        return $total ? $this->totalKeinginan / $total * 100 : 0;
    }
}
