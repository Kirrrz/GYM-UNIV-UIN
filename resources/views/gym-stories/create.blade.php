@extends('layouts.app')

@section('title', 'Tambah Gym Story')

@section('content')
<h3 class="page-title">Tambah Gym Story</h3>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        Form Cerita Motivasi
        <a href="{{ route('gym-stories.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('gym-stories.store') }}" method="post">
            @include('gym-stories._form')
            <button class="btn btn-success mt-3">Simpan Cerita</button>
        </form>
    </div>
</div>
@endsection
