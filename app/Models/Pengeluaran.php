<?php
namespace App\Models;

class Pengeluaran extends Transaksi
{
    protected $attributes = ['tipe' => 'PENGELUARAN', 'jenis' => 'KEBUTUHAN'];
    public function getJenis(): string { return $this->jenis; }
    public function setJenis(string $jenis): void { $this->jenis = $jenis; }
    public function getTipe(): string { return 'PENGELUARAN'; }
    public function getNominalEfektif(): int { return -$this->getJumlah(); }
    public function validate(): bool { return parent::validate() && in_array($this->jenis, ['KEBUTUHAN', 'KEINGINAN'], true); }
}