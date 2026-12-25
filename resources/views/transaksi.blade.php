@extends('layouts.app')
@section('judul', 'Transaksi')
@section('isi')
<div class="card">
    <form class="f" method="POST" action="{{ $edit ? "/transaksi/$edit->id" : '/transaksi' }}">
        @csrf @if ($edit) @method('PUT') @endif
        <div><label>Kategori</label><select name="kategori_id" required>
            <option value="">Pilih kategori</option>
            @foreach ($kategori->groupBy('tipe') as $tipe => $grup)
                <optgroup label="{{ $tipe }}">
                    @foreach ($grup as $k)<option value="{{ $k->id }}" @selected(old('kategori_id', $edit?->kategori_id) == $k->id)>{{ $k->nama }}</option>@endforeach
                </optgroup>
            @endforeach
        </select></div>
        <div><label>Jumlah (Rp)</label><input type="number" name="jumlah" min="1" required value="{{ old('jumlah', $edit?->jumlah) }}"></div>
        <div><label>Tanggal</label><input type="date" name="tanggal" required value="{{ old('tanggal', $edit?->tanggal->toDateString() ?? now()->toDateString()) }}"></div>
        <div><label>Jenis (pengeluaran)</label><select name="jenis">@foreach (['KEBUTUHAN', 'KEINGINAN'] as $j)<option @selected(old('jenis', $edit?->jenis) === $j)>{{ $j }}</option>@endforeach</select></div>
        <div><label>Keterangan</label><input name="keterangan" value="{{ old('keterangan', $edit?->keterangan) }}"></div>
        <button class="btn primary">{{ $edit ? 'Simpan perubahan' : 'Tambah' }}</button>
    </form>
</div>
<div class="card">@include('tabel', ['aksi' => true])</div>
@endsection
