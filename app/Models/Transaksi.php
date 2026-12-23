<?php
namespace App\Models;

class Transaksi extends BaseEntity
{
    protected $table = 'transaksis';
    protected $fillable = ['user_id', 'kategori_id', 'tipe', 'jumlah', 'tanggal', 'keterangan', 'jenis', 'sumber'];
    protected $casts = ['tanggal' => 'date', 'jumlah' => 'integer'];
    protected $with = ['kategori'];

    public function kategori() { return $this->belongsTo(Kategori::class); }
    public function getJumlah(): int { return (int) $this->jumlah; }
    public function getTanggal(): string { return $this->tanggal->toDateString(); }
    public function getKeterangan(): ?string { return $this->keterangan; }
    public function getKategori(): ?Kategori { return $this->kategori; }
    public function getTipe(): string { throw new \LogicException('getTipe() abstract'); }
    public function getNominalEfektif(): int { throw new \LogicException('getNominalEfektif() abstract'); }
    public function validate(): bool {
        return $this->getJumlah() > 0 && $this->tanggal && $this->kategori && $this->kategori->tipe === $this->getTipe();
    }
    public function newFromBuilder($attributes = [], $connection = null)
    {
        $a = (array) $attributes;
        $m = ($a['tipe'] ?? '') === 'PEMASUKAN' ? new Pemasukan : new Pengeluaran;
        $m->exists = true; $m->setRawAttributes($a, true);
        $m->setConnection($connection ?: $this->getConnectionName());
        $m->fireModelEvent('retrieved', false);
        return $m;
    }
}