@extends('layouts.app')

@section('title', 'Lost & Found')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <h3 class="page-title">Pengaduan Gym</h3>
    <a href="{{ route('lost-found.create') }}" class="btn btn-success"><i class="bi bi-plus-circle"></i> Tambah Laporan</a>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover">
            <thead><tr><th>No</th><th>Jenis</th><th>Barang/Alat</th><th>Pelapor</th><th>Lokasi</th><th>Prioritas</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($reports as $report)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $report->report_type === 'maintenance_alat' ? 'Maintenance' : 'Lost & Found' }}</td>
                        <td>{{ $report->item_name }}</td>
                        <td>{{ $report->reporter_name }}</td>
                        <td>{{ $report->last_location }}</td>
                        <td><span class="badge bg-{{ $report->priority === 'darurat' ? 'danger' : ($report->priority === 'tinggi' ? 'warning' : 'secondary') }}">{{ ucfirst($report->priority) }}</span></td>
                        <td><span class="badge bg-{{ $report->status === 'selesai' ? 'success' : ($report->status === 'diproses' ? 'info' : 'warning') }}">{{ ucfirst($report->status) }}</span></td>
                        <td>
                            <form action="{{ route('lost-found.destroy', $report) }}" method="post" class="d-flex gap-1">
                                @csrf
                                @method('DELETE')
                                <a href="{{ route('lost-found.show', $report) }}" class="btn btn-warning btn-sm">Detail</a>
                                <a href="{{ route('lost-found.edit', $report) }}" class="btn btn-primary btn-sm">Edit</a>
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus laporan ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-muted">Belum ada pengaduan.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $reports->links() }}
    </div>
</div>
@endsection
