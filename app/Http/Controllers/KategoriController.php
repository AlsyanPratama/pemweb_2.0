<?php

namespace App\Http\Controllers;

use App\Services\KategoriService;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function __construct(private KategoriService $service) {}

    public function index(Request $r)
    {
        return view('kategori', [
            'daftar' => $this->service->ambilSemuaKategori(),
            'edit' => $this->service->ambil((int) $r->query('edit')),
        ]);
    }

    private function data(Request $r): array
    {
        return $r->validate(['nama' => 'required|max:100', 'tipe' => 'required|in:PEMASUKAN,PENGELUARAN', 'deskripsi' => 'nullable|max:255']);
    }

    public function simpan(Request $r)
    {
        $d = $this->data($r);

        return $this->coba(fn () => $this->service->tambahKategori($d['nama'], $d['tipe'], $d['deskripsi'] ?? null), 'Kategori ditambahkan');
    }

    public function ubah(Request $r, int $id)
    {
        $d = $this->data($r);

        return $this->coba(fn () => $this->service->ubahKategori($id, $d), 'Kategori diubah');
    }

    public function hapus(int $id)
    {
        return $this->coba(fn () => $this->service->hapusKategori($id), 'Kategori dihapus');
    }
}
