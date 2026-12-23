<?php
namespace App\Models;

class Pemasukan extends Transaksi
{
    protected $attributes = ['tipe' => 'PEMASUKAN'];
    public function getSumber(): ?string { return $this->sumber; }
    public function getTipe(): string { return 'PEMASUKAN'; }
    public function getNominalEfektif(): int { return $this->getJumlah(); }
}