<?php
namespace App\Repositories;
use App\Models\Transaksi;
use Illuminate\Support\Collection;

class TransaksiRepository implements IRepository
{
    use CrudDasar;
    protected function kelas(): string { return Transaksi::class; }
    public function cariByPeriode(?string $awal, ?string $akhir): Collection {
        return $this->q()->when($awal, fn ($q) => $q->whereDate('tanggal', '>=', $awal))->when($akhir, fn ($q) => $q->whereDate('tanggal', '<=', $akhir))->get();
    }
    public function cariByKategori(int $idKategori): Collection { return $this->q()->where('kategori_id', $idKategori)->get(); }
}
