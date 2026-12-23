<?php
namespace App\Models;

class Kategori extends BaseEntity
{
    protected $fillable = ['user_id', 'nama', 'tipe', 'deskripsi'];
    public function getNama(): string { return $this->nama; }
    public function getTipe(): string { return $this->tipe; }
    public function getDeskripsi(): ?string { return $this->deskripsi; }
    public function validate(): bool { return trim((string) $this->nama) !== '' && in_array($this->tipe, ['PEMASUKAN', 'PENGELUARAN'], true); }
}