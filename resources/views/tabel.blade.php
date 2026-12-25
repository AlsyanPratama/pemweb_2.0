<table>
    <tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Jenis</th><th class="n">Jumlah</th><th></th></tr>
    @forelse ($daftar as $t)
        <tr>
            <td>{{ $t->tanggal->format('d/m/Y') }}</td>
            <td>{{ $t->kategori->nama }}</td>
            <td>{{ $t->keterangan }}</td>
            <td><span class="badge {{ $t->jenis === 'KEINGINAN' ? 'b-want' : 'b-need' }}">{{ $t->jenis ?? 'PEMASUKAN' }}</span></td>
            <td class="n {{ $t->tipe === 'PEMASUKAN' ? 'plus' : 'minus' }}">{{ \App\Support\Fmt::rp($t->getNominalEfektif()) }}</td>
            <td class="n">
                @isset($aksi)
                    <a class="btn ghost sm" href="/transaksi?edit={{ $t->id }}">Ubah</a>
                    @include('hapus', ['url' => "/transaksi/$t->id"])
                @endisset
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="empty">Belum ada transaksi</td></tr>
    @endforelse
</table>
