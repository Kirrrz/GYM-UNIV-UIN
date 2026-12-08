@extends('layouts.app')

@section('title', 'Data Member - SMH Gym Center')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <h3 class="page-title">Data Member Gym</h3>
    <a href="{{ route('members.create') }}" class="btn btn-success"><i class="bi bi-plus-circle"></i> Tambah Member</a>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>No</th><th>Kode</th><th>Nama</th><th>NIM</th><th>Paket</th><th>Jenis</th><th>Biaya</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $member->member_code }}</td>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->nim }}</td>
                        <td>{{ ucfirst($member->package) }}</td>
                        <td>{{ ucfirst($member->registration_type) }}</td>
                        <td>Rp{{ number_format($member->price, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $member->is_active ? 'success' : 'secondary' }}">{{ $member->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <form action="{{ route('members.destroy', $member) }}" method="post" class="d-flex gap-1">
                                @csrf
                                @method('DELETE')
                                <a href="{{ route('members.show', $member) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('members.payment', $member) }}" class="btn btn-info btn-sm"><i class="bi bi-credit-card"></i></a>
                                <a href="{{ route('members.receipt', $member) }}" class="btn btn-success btn-sm" target="_blank"><i class="bi bi-receipt"></i></a>
                                <a href="{{ route('members.edit', $member) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i></a>
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus member ini?')"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-muted">Belum ada data member.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $members->links() }}
    </div>
</div>
@endsection
