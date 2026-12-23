<?php
namespace App\Repositories;
use App\Models\Kategori;

class KategoriRepository implements IRepository
{
    use CrudDasar;
    protected function kelas(): string { return Kategori::class; }
    public function cariByNama(string $nama): ?Kategori { return $this->q()->whereRaw('LOWER(nama) = ?', [mb_strtolower($nama)])->first(); }
}