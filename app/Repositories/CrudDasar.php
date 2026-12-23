<?php
namespace App\Repositories;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

trait CrudDasar
{
    abstract protected function kelas(): string;
    protected function q() { return ($this->kelas())::query()->where('user_id', Auth::id()); }
    public function simpan(Model $e): Model {
        $e->user_id = Auth::id();
        if (!$e->validate()) throw new \DomainException('Data tidak valid');
        $e->save(); return $e;
    }
    public function cariById(int $id): ?Model { return $this->q()->find($id); }
    public function ambilSemua(): Collection { return $this->q()->get(); }
    public function perbarui(Model $e): Model {
        if (!$e->validate()) throw new \DomainException('Data tidak valid');
        $e->save(); return $e;
    }
    public function hapus(int $id): void { $this->q()->whereKey($id)->delete(); }
}