@extends('layouts.app')
@section('judul', 'Dashboard')
@section('isi')
@php($rp = fn ($n) => \App\Support\Fmt::rp($n))
<div class="alert {{ explode(' ', str_replace('MELEBIHI', 'LEBIH', $peringatan->getLevel()))[0] }}">
    <div><b>{{ $peringatan->getLevel() }}</b><p>{{ $peringatan->getPesan() }}</p></div>
</div>
<div class="stats">
    @foreach (['Saldo' => $info->getSaldo(), 'Pengeluaran hari ini' => $info->getPengeluaranHariIni(), 'Sisa batas harian' => $info->getSisaBatasHarian(), 'Sisa anggaran bulanan' => $info->getSisaAnggaranBulanan()] as $label => $nilai)
        <div class="card stat"><small>{{ $label }}</small><h3>{{ $rp($nilai) }}</h3></div>
    @endforeach
</div>
<div class="card">
    <h3>Kebutuhan vs Keinginan bulan ini</h3>
    <p>Kebutuhan: <b>{{ $rp($ringkasan->getTotalKebutuhan()) }}</b></p>
    <p>Keinginan: <b>{{ $rp($ringkasan->getTotalKeinginan()) }}</b> ({{ number_format($ringkasan->getPersentaseKeinginan(), 1) }}%)</p>
</div>
<div class="card"><h3>Transaksi terakhir</h3>@include('tabel')</div>
@endsection
