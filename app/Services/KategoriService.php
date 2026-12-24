<?php

namespace App\Services;

use App\Models\Kategori;
use App\Repositories\{KategoriRepository, TransaksiRepository};
use Illuminate\Support\Collection;

class KategoriService
{
    public function __construct(
        private KategoriRepository $kategoriRepo,
        private TransaksiRepository $transaksiRepo
    ) {}

    // Tolak nama kembar pada tipe yang sama
    private function cekNama(string $nama, string $tipe, int $idLain = 0): void
    {
        $kembar = $this->kategoriRepo->ambilSemua()->contains(
            fn ($k) => $k->id !== $idLain
                && $k->tipe === $tipe
                && mb_strtolower($k->nama) === mb_strtolower(trim($nama))
        );

        if ($kembar) {
            throw new \DomainException('Nama kategori sudah ada');
        }
    }

    public function tambahKategori(string $nama, string $tipe, ?string $deskripsi = null): Kategori
    {
        $this->cekNama($nama, $tipe);

        return $this->kategoriRepo->simpan(new Kategori([
            'nama' => trim($nama),
            'tipe' => $tipe,
            'deskripsi' => $deskripsi,
        ]));
    }

    // Tipe tidak boleh diganti kalau kategori sudah dipakai
    public function ubahKategori(int $id, array $d): Kategori
    {
        $k = $this->kategoriRepo->cariById($id)
            ?? throw new \DomainException('Kategori tidak ditemukan');

        if ($k->tipe !== $d['tipe'] && $this->transaksiRepo->cariByKategori($id)->isNotEmpty()) {
            throw new \DomainException('Tipe kategori yang sudah dipakai tidak bisa diubah');
        }
        $this->cekNama($d['nama'], $d['tipe'], $id);

        $k->fill([
            'nama' => trim($d['nama']),
            'tipe' => $d['tipe'],
            'deskripsi' => $d['deskripsi'] ?? null,
        ]);

        return $this->kategoriRepo->perbarui($k);
    }

    public function hapusKategori(int $id): void
    {
        if ($this->transaksiRepo->cariByKategori($id)->isNotEmpty()) {
            throw new \DomainException('Kategori masih dipakai transaksi');
        }
        $this->kategoriRepo->hapus($id);
    }

    public function ambil(int $id): ?Kategori
    {
        return $this->kategoriRepo->cariById($id);
    }

    public function ambilSemuaKategori(): Collection
    {
        return $this->kategoriRepo->ambilSemua()->sortBy('id')->values();
    }

    public function ambilKategoriByTipe(string $tipe): Collection
    {
        return $this->ambilSemuaKategori()->where('tipe', $tipe)->values();
    }

    // Kategori bawaan untuk akun baru
    public function seedDefault(): void
    {
        $bawaan = [
            'PENGELUARAN' => ['Makan', 'Bayar Kos', 'Transportasi', 'Nongkrong', 'Rokok', 'Kopi & Minum',
                'Laundry', 'Pulsa & Internet', 'Listrik & Air', 'Belanja Kebutuhan', 'Kuliah & Tugas',
                'Kesehatan', 'Hiburan', 'Lainnya'],
            'PEMASUKAN' => ['Uang Kiriman', 'Gaji / Part-time', 'Beasiswa', 'Lainnya'],
        ];

        foreach ($bawaan as $tipe => $daftar) {
            foreach ($daftar as $nama) {
                // Yang sudah ada dilewati
                try {
                    $this->tambahKategori($nama, $tipe);
                } catch (\DomainException) {
                }
            }
        }
    }
}
