<?php
namespace App\Models;

class Anggaran extends BaseEntity
{
    protected $fillable = ['user_id', 'bulan', 'tahun', 'total', 'batas_harian'];
    public function getBulan(): int { return $this->bulan; }
    public function getTahun(): int { return $this->tahun; }
    public function getTotalAnggaran(): int { return (int) $this->total; }
    public function getBatasHarian(): int { return (int) $this->batas_harian; }
    public function setTotalAnggaran(int $n): void { $this->total = $n; }
    public function setBatasHarian(int $n): void { $this->batas_harian = $n; }
    public function validate(): bool { return $this->total > 0 && $this->batas_harian >= 0 && $this->batas_harian <= $this->total; }
}