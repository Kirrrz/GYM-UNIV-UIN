@extends('layouts.app')

@section('title', 'Edit Member')

@section('content')
<h3 class="page-title">Edit Member</h3>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        Ubah Data Membership
        <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('members.update', $member) }}" method="post">
            @method('PUT')
            @include('members._form')
            <button class="btn btn-success mt-3"><i class="bi bi-save"></i> Perbarui Member</button>
        </form>
    </div>
</div>
@endsection
