@extends('layouts.app')

@section('title', 'Edit Gym Story')

@section('content')
<h3 class="page-title">Edit Gym Story</h3>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        Ubah Cerita
        <a href="{{ route('gym-stories.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('gym-stories.update', $story) }}" method="post">
            @method('PUT')
            @include('gym-stories._form')
            <button class="btn btn-success mt-3">Perbarui Cerita</button>
        </form>
    </div>
</div>
@endsection
