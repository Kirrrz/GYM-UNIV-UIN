@extends('layouts.app')

@section('title', 'Tambah Laporan')

@section('content')
<h3 class="page-title">Tambah Pengaduan Gym</h3>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        Form Lost & Found / Maintenance Alat
        <a href="{{ route('lost-found.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('lost-found.store') }}" method="post">
            @include('lost-found._form')
            <button class="btn btn-success mt-3">Simpan Laporan</button>
        </form>
    </div>
</div>
@endsection
