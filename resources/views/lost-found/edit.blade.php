@extends('layouts.app')

@section('title', 'Edit Laporan')

@section('content')
<h3 class="page-title">Edit Pengaduan Gym</h3>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        Ubah Pengaduan
        <a href="{{ route('lost-found.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('lost-found.update', $report) }}" method="post">
            @method('PUT')
            @include('lost-found._form')
            <button class="btn btn-success mt-3">Perbarui Laporan</button>
        </form>
    </div>
</div>
@endsection
