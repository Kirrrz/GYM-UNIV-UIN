@extends('layouts.app')

@section('title', 'Dashboard Pembayaran')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4">
    <h3 class="page-title my-0">Dashboard Pembayaran</h3>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('public.receipt', $member) }}" target="_blank" class="btn btn-success"><i class="bi bi-receipt"></i> Cetak Struk</a>
        <a href="{{ route('public.receipt', $member) }}" target="_blank" class="btn btn-outline-success"><i class="bi bi-download"></i> Download Invoice</a>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-xl-8">
        <div class="card mb-4">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span>Data Member</span>
                <span class="badge soft-pill">{{ $member->payment_status ?? 'Menunggu Verifikasi' }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach([
                        'Nama' => $member->name,
                        'NIM / ID' => $member->nim,
                        'Nomor HP' => $member->phone ?: '-',
                        'Email' => $member->email ?: '-',
                        'Gender' => $member->gender ?: '-',
                        'Tanggal Lahir' => $member->birth_date?->format('d/m/Y') ?: '-',
                    ] as $label => $value)
                        <div class="col-sm-6 col-md-4">
                            <div class="rounded-panel p-3 h-100">
                                <div class="small text-muted">{{ $label }}</div>
                                <strong>{{ $value }}</strong>
                            </div>
                        </div>
                    @endforeach
                    <div class="col-12">
                        <div class="rounded-panel p-3">
                            <div class="small text-muted">Alamat</div>
                            <strong>{{ $member->address ?: 'Jl. Kampus UIN SMH Banten, Serang' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Riwayat Transaksi</div>
            <div class="card-body table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Tanggal</th><th>Aktivitas</th><th>Status</th><th class="text-end">Nominal</th></tr></thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction['date'] }}</td>
                                <td>{{ $transaction['activity'] }}</td>
                                <td><span class="badge soft-pill">{{ $transaction['status'] }}</span></td>
                                <td class="text-end">Rp{{ number_format($transaction['amount'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card mb-4">
            <div class="card-header">Detail Paket Gym</div>
            <div class="card-body">
                <div class="display-6 fw-bold text-gym">Rp{{ number_format($member->price, 0, ',', '.') }}</div>
                <div class="text-muted mb-3">Total tagihan membership</div>
                <div class="d-grid gap-2">
                    <div class="d-flex justify-content-between"><span>Paket</span><strong>{{ ucfirst($member->package) }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Durasi</span><strong>{{ $member->duration ?? '1 bulan' }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Metode</span><strong>{{ $member->payment_method ?? 'QRIS' }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Berlaku Hingga</span><strong>{{ $member->expires_at?->format('d/m/Y') ?? '-' }}</strong></div>
                </div>

                @if(auth()->check() && auth()->user()->isAdmin())
                    <hr class="my-3">
                    <form method="POST" action="{{ route('members.verify', $member) }}" class="d-grid gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="admin_note" class="form-control" placeholder="Catatan verifikasi (opsional)" value="{{ old('admin_note', $member->admin_note) }}">
                        <div class="d-flex gap-2">
                            <button type="submit" name="decision" value="approve" class="btn btn-success flex-fill"><i class="bi bi-check2-circle"></i> Setujui & Aktifkan</button>
                            <button type="submit" name="decision" value="reject" class="btn btn-outline-danger flex-fill"><i class="bi bi-x-circle"></i> Tolak</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">Bukti Pembayaran</div>
            <div class="card-body">
                <div id="proofPreview" class="rounded-panel p-4 text-center mb-3">
                    @if($member->proofImageUrl())
                        <img src="{{ $member->proofImageUrl() }}" alt="Bukti pembayaran" class="img-fluid rounded-4 mb-2" style="max-height: 220px; object-fit: cover;">
                        <div class="fw-bold small">Bukti tersimpan</div>
                    @else
                        <i class="bi bi-file-earmark-image display-3 text-gym"></i>
                        <div class="fw-bold mt-2">{{ $member->payment_proof ?: 'Belum ada bukti diunggah' }}</div>
                        <small class="text-muted">Unggah foto/screenshot transfer atau QRIS</small>
                    @endif
                </div>

                <form method="POST" action="{{ route('public.payment.proof', $member) }}" enctype="multipart/form-data">
                    @csrf
                    <label class="form-label" for="proofInput">Upload bukti pembayaran (JPG/PNG/WEBP, maks 2MB)</label>
                    <input id="proofInput" name="proof_file" type="file" accept="image/*" class="form-control mb-3" required>
                    <button type="submit" class="btn btn-success w-100 mb-3"><i class="bi bi-cloud-upload"></i> Kirim Bukti Pembayaran</button>
                </form>

                <div class="alert alert-info mb-0">
                    <strong>Status validasi:</strong> {{ $member->payment_status ?? 'Menunggu Verifikasi' }}<br>
                    <span>{{ $member->admin_note ?: 'Admin akan memeriksa bukti pembayaran setelah file diunggah.' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const proofInput = document.getElementById('proofInput');
    const proofPreview = document.getElementById('proofPreview');

    proofInput?.addEventListener('change', () => {
        const file = proofInput.files?.[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = event => {
            proofPreview.innerHTML = `<img src="${event.target.result}" alt="Preview bukti pembayaran" class="img-fluid rounded-4 mb-2" style="max-height: 220px; object-fit: cover;"><div class="fw-bold small">${file.name}</div><small class="text-muted">Siap dikirim ke server</small>`;
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
