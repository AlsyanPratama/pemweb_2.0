@extends('layouts.app')
@section('judul', 'Kategori')
@section('isi')
<div class="card">
    <form class="f" method="POST" action="{{ $edit ? "/kategori/$edit->id" : '/kategori' }}">
        @csrf @if ($edit) @method('PUT') @endif
        <div><label>Nama</label><input name="nama" required value="{{ old('nama', $edit?->nama) }}"></div>
        <div><label>Tipe</label><select name="tipe">@foreach (['PENGELUARAN', 'PEMASUKAN'] as $t)<option @selected(old('tipe', $edit?->tipe) === $t)>{{ $t }}</option>@endforeach</select></div>
        <div><label>Deskripsi</label><input name="deskripsi" value="{{ old('deskripsi', $edit?->deskripsi) }}"></div>
        <button class="btn primary">{{ $edit ? 'Simpan perubahan' : 'Tambah' }}</button>
    </form>
</div>
<div class="card"><table>
    <tr><th>Nama</th><th>Tipe</th><th>Deskripsi</th><th></th></tr>
    @foreach ($daftar as $k)
        <tr><td>{{ $k->nama }}</td><td>{{ $k->tipe }}</td><td>{{ $k->deskripsi }}</td>
            <td class="n"><a class="btn ghost sm" href="/kategori?edit={{ $k->id }}">Ubah</a> @include('hapus', ['url' => "/kategori/$k->id"])</td></tr>
    @endforeach
</table></div>
@endsection
