@extends('layouts.app')

@section('title', 'Check-in Gym')

@section('content')
<h3 class="page-title">Check-in Pengunjung Gym</h3>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Tambah Pengunjung</div>
            <div class="card-body">
                <form method="post" action="{{ route('visits.store') }}">
                    @csrf
                    <label class="form-label">Pilih Member Aktif (Opsional)</label>
                    <select name="member_id" id="memberSelect" class="form-select mb-3">
                        <option value="">-- Input Manual / Pengunjung Harian --</option>
                        @foreach($activeMembers as $activeMember)
                            <option value="{{ $activeMember->id }}" data-name="{{ $activeMember->name }}" data-nim="{{ $activeMember->nim }}">
                                {{ $activeMember->name }} ({{ $activeMember->nim }})
                            </option>
                        @endforeach
                    </select>
                    <label class="form-label">Nama</label>
                    <input name="visitor_name" id="visitorName" class="form-control mb-3" required>
                    <label class="form-label">NIM</label>
                    <input name="nim" id="visitorNim" class="form-control mb-3">
                    <label class="form-label">Catatan</label>
                    <input name="notes" class="form-control mb-3" placeholder="Opsional">
                    <button class="btn btn-success w-100">Check-in</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">Sedang Ngegym: {{ $activeVisits->count() }} orang</div>
            <div class="card-body table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Nama</th><th>NIM</th><th>Masuk</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($activeVisits as $visit)
                            <tr>
                                <td>{{ $visit->visitor_name }}</td>
                                <td>{{ $visit->nim ?: '-' }}</td>
                                <td>{{ $visit->checked_in_at->format('H:i') }}</td>
                                <td>
                                    <form method="post" action="{{ route('visits.checkout', $visit) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-warning btn-sm">Check-out</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted">Belum ada pengunjung aktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Riwayat Kunjungan</div>
            <div class="card-body table-responsive">
                <table class="table table-striped mb-0">
                    <thead><tr><th>Nama</th><th>Masuk</th><th>Keluar</th></tr></thead>
                    <tbody>
                        @forelse($history as $visit)
                            <tr>
                                <td>{{ $visit->visitor_name }}</td>
                                <td>{{ $visit->checked_in_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $visit->checked_out_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted">Belum ada riwayat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">{{ $history->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const memberSelect = document.getElementById('memberSelect');
    const visitorName = document.getElementById('visitorName');
    const visitorNim = document.getElementById('visitorNim');

    memberSelect?.addEventListener('change', () => {
        const option = memberSelect.selectedOptions[0];
        if (option && option.value) {
            visitorName.value = option.dataset.name || '';
            visitorNim.value = option.dataset.nim || '';
        }
    });
</script>
@endpush
