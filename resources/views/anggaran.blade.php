@extends('layouts.app')
@section('judul', 'Anggaran Bulanan')
@section('isi')
<div class="card">
    <form class="f" method="POST" action="/anggaran">
        @csrf
        <div><label>Bulan</label><input type="month" name="bulan" required value="{{ old('bulan', now()->format('Y-m')) }}"></div>
        <div><label>Total anggaran</label><input type="number" name="total" min="1" required value="{{ old('total') }}"></div>
        <div><label>Batas harian</label><input type="number" name="batas" min="0" required value="{{ old('batas') }}"></div>
        <button class="btn primary">Simpan</button>
    </form>
</div>
<div class="card"><table>
    <tr><th>Bulan</th><th class="n">Total</th><th class="n">Batas harian</th><th></th></tr>
    @forelse ($daftar as $a)
        <tr><td>{{ $a->bulan }}/{{ $a->tahun }}</td><td class="n">{{ \App\Support\Fmt::rp($a->total) }}</td><td class="n">{{ \App\Support\Fmt::rp($a->batas_harian) }}</td>
            <td class="n">@include('hapus', ['url' => "/anggaran/$a->id"])</td></tr>
    @empty
        <tr><td colspan="4" class="empty">Belum ada anggaran</td></tr>
    @endforelse
</table></div>
@endsection
