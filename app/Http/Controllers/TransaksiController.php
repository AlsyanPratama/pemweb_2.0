<?php

namespace App\Http\Controllers;

use App\Services\{KategoriService, TransaksiService};
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function __construct(private TransaksiService $service) {}

    public function index(Request $r, KategoriService $kategori)
    {
        return view('transaksi', [
            'daftar' => $this->service->tampilkanRiwayat($r->only('awal', 'akhir', 'kategori_id')),
            'kategori' => $kategori->ambilSemuaKategori(),
            'edit' => $this->service->ambil((int) $r->query('edit')),
        ]);
    }

    private function data(Request $r): array
    {
        return $r->validate(['kategori_id' => 'required|integer', 'jumlah' => 'required|integer|min:1', 'tanggal' => 'required|date', 'keterangan' => 'nullable|max:255', 'jenis' => 'nullable|in:KEBUTUHAN,KEINGINAN']);
    }

    public function simpan(Request $r)
    {
        $d = $this->data($r);

        return $this->coba(fn () => $this->service->tambahTransaksi($d), 'Transaksi disimpan');
    }

    public function ubah(Request $r, int $id)
    {
        $d = $this->data($r);

        return $this->coba(fn () => $this->service->ubahTransaksi($id, $d), 'Transaksi diubah');
    }

    public function hapus(int $id)
    {
        return $this->coba(fn () => $this->service->hapusTransaksi($id), 'Transaksi dihapus');
    }
}
