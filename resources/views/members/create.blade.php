@extends('layouts.app')

@section('title', 'Tambah Member')

@section('content')
<h3 class="page-title">Tambah Member</h3>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        Form Pendaftaran Membership
        <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('members.store') }}" method="post">
            @include('members._form')
            <button class="btn btn-success mt-3"><i class="bi bi-send"></i> Simpan Member</button>
        </form>
    </div>
</div>
@endsection
