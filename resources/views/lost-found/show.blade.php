@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
<h3 class="page-title">Detail Pengaduan</h3>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        {{ $report->item_name }}
        <a href="{{ route('lost-found.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Pelapor</dt><dd class="col-sm-9">{{ $report->reporter_name }} {{ $report->nim ? '(' . $report->nim . ')' : '' }}</dd>
            <dt class="col-sm-3">Jenis</dt><dd class="col-sm-9">{{ $report->report_type === 'maintenance_alat' ? 'Maintenance alat gym' : 'Barang hilang / ditemukan' }}</dd>
            <dt class="col-sm-3">Lokasi</dt><dd class="col-sm-9">{{ $report->last_location }}</dd>
            <dt class="col-sm-3">Prioritas</dt><dd class="col-sm-9">{{ ucfirst($report->priority) }}</dd>
            <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ ucfirst($report->status) }}</dd>
            <dt class="col-sm-3">Tanggal</dt><dd class="col-sm-9">{{ $report->reported_at->format('d/m/Y H:i') }}</dd>
            <dt class="col-sm-3">Deskripsi</dt><dd class="col-sm-9">{{ $report->description }}</dd>
        </dl>
    </div>
</div>
@endsection
