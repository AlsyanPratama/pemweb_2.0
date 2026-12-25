@extends('layouts.app')

@section('judul', 'Dashboard')

@section('isi')
    <div class="card">
        <h3>Halo, {{ auth()->user()->name }}</h3>
        <p class="muted">Isi Dashboard dikerjakan di Step 7.</p>
    </div>
@endsection
