@extends('layouts.app')

@section('title', 'Detail Member')

@section('content')
<h3 class="page-title">Detail Member</h3>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        {{ $member->name }}
        <div class="d-flex gap-2">
            <a href="{{ route('members.payment', $member) }}" class="btn btn-success btn-sm">Dashboard Pembayaran</a>
            <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Kode</dt><dd class="col-sm-9">{{ $member->member_code }}</dd>
            <dt class="col-sm-3">NIM</dt><dd class="col-sm-9">{{ $member->nim }}</dd>
            <dt class="col-sm-3">Kontak</dt><dd class="col-sm-9">{{ $member->phone ?: '-' }} / {{ $member->email ?: '-' }}</dd>
            <dt class="col-sm-3">Jenis Kelamin</dt><dd class="col-sm-9">{{ $member->gender ?: '-' }}</dd>
            <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">{{ $member->address ?: '-' }}</dd>
            <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ ucfirst($member->status) }}</dd>
            <dt class="col-sm-3">Paket</dt><dd class="col-sm-9">{{ ucfirst($member->package) }} - {{ ucfirst($member->registration_type) }} - {{ $member->duration ?? '1 bulan' }}</dd>
            <dt class="col-sm-3">Biaya</dt><dd class="col-sm-9">Rp{{ number_format($member->price, 0, ',', '.') }}</dd>
            <dt class="col-sm-3">Pembayaran</dt><dd class="col-sm-9">{{ $member->payment_method ?? 'QRIS' }} - {{ $member->payment_status ?? 'Menunggu Verifikasi' }}</dd>
            <dt class="col-sm-3">Tanggal Daftar</dt><dd class="col-sm-9">{{ $member->joined_at->format('d/m/Y') }}</dd>
            <dt class="col-sm-3">Keterangan</dt><dd class="col-sm-9">{{ $member->notes ?: '-' }}</dd>
        </dl>
    </div>
</div>
@endsection
