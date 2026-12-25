@extends('layouts.app')
@section('judul', 'Laporan')
@section('isi')
@php($rp = fn ($n) => \App\Support\Fmt::rp($n))
<div class="card">
    <form class="f">
        <div><label>Dari</label><input type="date" name="awal" value="{{ $awal }}" max="{{ now()->toDateString() }}"></div>
        <div><label>Sampai</label><input type="date" name="akhir" value="{{ $akhir }}" max="{{ now()->toDateString() }}"></div>
        <div><label>Kategori</label><select name="kategori_id">
            <option value="">Semua (per periode)</option>
            @foreach ($kategori as $k)<option value="{{ $k->id }}" @selected(request('kategori_id') == $k->id)>{{ $k->nama }} ({{ strtolower($k->tipe) }})</option>@endforeach
        </select></div>
        <button class="btn primary">Tampilkan</button>
    </form>
</div>
<div class="sum">
    <div class="card stat"><small>Pemasukan</small><h3>{{ $rp($laporan->getTotalPemasukan()) }}</h3></div>
    <div class="card stat"><small>Pengeluaran</small><h3>{{ $rp($laporan->getTotalPengeluaran()) }}</h3></div>
    <div class="card stat"><small>Selisih</small><h3>{{ $rp($laporan->getSelisih()) }}</h3></div>
</div>
<div class="card">
    @if ($hasil['jenis'] === 'periode')
        <table>
            <tr><th>Tanggal</th><th class="n">Masuk</th><th class="n">Keluar</th></tr>
            @forelse ($hasil['rekap'] as $tgl => $r)
                <tr><td>{{ $tgl }}</td><td class="n">{{ $rp($r['masuk']) }}</td><td class="n">{{ $rp($r['keluar']) }}</td></tr>
            @empty
                <tr><td colspan="3" class="empty">Belum ada transaksi</td></tr>
            @endforelse
        </table>
    @else
        <p>{{ $hasil['kategori']->nama }}: <b>{{ number_format($hasil['persen'], 1) }}%</b> dari total pengeluaran</p>
        @include('tabel', ['daftar' => $hasil['rows']])
    @endif
</div>
@endsection
