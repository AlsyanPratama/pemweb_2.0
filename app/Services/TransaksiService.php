<?php

namespace App\Services;

use App\Models\{Pemasukan, Pengeluaran, Transaksi};
use App\Repositories\{KategoriRepository, TransaksiRepository};
use Illuminate\Support\Collection;

class TransaksiService
{
    public function __construct(
        private TransaksiRepository $transaksiRepo,
        private KategoriRepository $kategoriRepo
    ) {}

    // Ambil hanya kolom yang boleh diisi dari form
    private function data(array $d): array
    {
        return [
            'kategori_id' => $d['kategori_id'],
            'jumlah' => $d['jumlah'],
            'tanggal' => $d['tanggal'],
            'keterangan' => $d['keterangan'] ?? null,
        ];
    }

    // Tipe transaksi mengikuti tipe kategori
    public function tambahTransaksi(array $d): Transaksi
    {
        $kategori = $this->kategoriRepo->cariById((int) $d['kategori_id'])
            ?? throw new \DomainException('Kategori wajib dipilih');

        $t = $kategori->tipe === 'PEMASUKAN'
            ? new Pemasukan($this->data($d))
            : new Pengeluaran($this->data($d) + ['jenis' => $d['jenis'] ?? 'KEBUTUHAN']);

        return $this->transaksiRepo->simpan($t);
    }

    public function ubahTransaksi(int $id, array $d): Transaksi
    {
        $t = $this->ambil($id) ?? throw new \DomainException('Transaksi tidak ditemukan');

        $t->fill($this->data($d));
        $t->unsetRelation('kategori');

        if ($t instanceof Pengeluaran && !empty($d['jenis'])) {
            $t->setJenis($d['jenis']);
        }

        return $this->transaksiRepo->perbarui($t);
    }

    public function hapusTransaksi(int $id): void
    {
        $this->transaksiRepo->hapus($id);
    }

    public function ambil(int $id): ?Transaksi
    {
        return $this->transaksiRepo->cariById($id);
    }

    // Riwayat terbaru di atas, bisa difilter
    public function tampilkanRiwayat(array $f = []): Collection
    {
        return $this->transaksiRepo->cariByPeriode($f['awal'] ?? null, $f['akhir'] ?? null)
            ->when(!empty($f['kategori_id']), fn ($c) => $c->where('kategori_id', (int) $f['kategori_id']))
            ->sortByDesc(fn ($t) => $t->getTanggal() . str_pad((string) $t->id, 10, '0', STR_PAD_LEFT))
            ->values();
    }
}
