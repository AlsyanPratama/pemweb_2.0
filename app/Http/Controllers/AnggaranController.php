<?php

namespace App\Http\Controllers;

use App\Services\AnggaranService;
use Illuminate\Http\Request;

class AnggaranController extends Controller
{
    public function __construct(private AnggaranService $service) {}

    public function index()
    {
        return view('anggaran', ['daftar' => $this->service->ambilSemua()]);
    }

    // Simpan total anggaran sekaligus batas harian
    public function simpan(Request $r)
    {
        $d = $r->validate(['bulan' => 'required|date_format:Y-m', 'total' => 'required|integer|min:1', 'batas' => 'required|integer|min:0|lte:total'], ['batas.lte' => 'Batas harian tidak boleh melebihi total.']);
        [$tahun, $bulan] = array_map('intval', explode('-', $d['bulan']));

        return $this->coba(function () use ($d, $bulan, $tahun) {
            $this->service->aturAnggaranBulanan($bulan, $tahun, $d['total']);
            $this->service->aturBatasHarian($bulan, $tahun, $d['batas']);
        }, 'Anggaran disimpan');
    }

    public function hapus(int $id)
    {
        return $this->coba(fn () => $this->service->hapusAnggaran($id), 'Anggaran dihapus');
    }
}
