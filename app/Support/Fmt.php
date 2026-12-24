<?php

namespace App\Support;

class Fmt
{
    // Format angka menjadi Rupiah
    public static function rp(int|float $n): string
    {
        return ($n < 0 ? '- ' : '') . 'Rp ' . number_format(abs(round($n)), 0, ',', '.');
    }
}
