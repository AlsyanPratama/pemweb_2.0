<?php

namespace App\Support;

class Peringatan
{
    // Level: AMAN, HAMPIR HABIS, atau MELEBIHI BATAS
    public function __construct(private string $pesan, private string $level) {}

    public function getPesan(): string { return $this->pesan; }
    public function getLevel(): string { return $this->level; }
}
