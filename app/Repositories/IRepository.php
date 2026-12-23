<?php
namespace App\Repositories;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface IRepository
{
    public function simpan(Model $entity): Model;
    public function cariById(int $id): ?Model;
    public function ambilSemua(): Collection;
    public function perbarui(Model $entity): Model;
    public function hapus(int $id): void;
}