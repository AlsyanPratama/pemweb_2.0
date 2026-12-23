<?php
namespace App\Repositories;
use App\Models\Anggaran;

class AnggaranRepository implements IRepository
{
    use CrudDasar;
    protected function kelas(): string { return Anggaran::class; }
    public function cariByBulan(int $bulan, int $tahun): ?Anggaran { return $this->q()->where(compact('bulan', 'tahun'))->first(); }
}