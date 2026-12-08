@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
<h3 class="page-title">Dashboard Saya</h3>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card metric-card h-100">
            <div class="card-body">
                <div class="text-muted small">Sedang Ngegym Saat Ini</div>
                <div class="display-5 fw-bold text-gym">{{ $currentGymCount }} orang</div>
                <p class="mb-0 text-muted small">Pantau keramaian sebelum datang ke gym.</p>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body d-flex flex-wrap gap-2 align-items-center">
                @if($member)
                    <span class="badge {{ $member->is_active ? 'bg-success' : 'soft-pill' }} px-3 py-2">
                        <i class="bi {{ $member->is_active ? 'bi-check-circle' : 'bi-hourglass-split' }}"></i>
                        {{ $member->is_active ? 'Membership Aktif' : ($member->payment_status ?? 'Menunggu Verifikasi') }}
                    </span>
                    <a href="{{ route('public.payment', $member) }}" class="btn btn-primary">Dashboard Pembayaran</a>
                @else
                    <a href="{{ route('landing') }}#membership" class="btn btn-success">Daftar Membership</a>
                @endif
                <a href="{{ route('landing') }}#bmi" class="btn btn-outline-success">Hitung BMI</a>
                <a href="{{ route('landing') }}#pengaduan" class="btn btn-outline-adaptive">Buat Pengaduan</a>
            </div>
        </div>
    </div>
</div>

@if($member)
    <section class="py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="section-kicker"><i class="bi bi-activity"></i> Member Progress</span>
                <h4 class="fw-bold mt-3 mb-1">Analytics Membership Saya</h4>
                <p class="text-muted mb-0">Pantau progres BMI, pembayaran, paket, dan status membership pribadi.</p>
            </div>
            <span class="filter-pill active">{{ ucfirst($member->package) }} - {{ $member->duration ?? '1 bulan' }}</span>
        </div>
        <div class="row g-4">
            <div class="col-lg-6"><div class="card h-100"><div class="card-header">Perkembangan BMI Saya</div><div class="card-body chart-box"><canvas id="userBmiChart"></canvas></div></div></div>
            <div class="col-lg-6"><div class="card h-100"><div class="card-header">Pembayaran Saya</div><div class="card-body chart-box"><canvas id="userPaymentChart"></canvas></div></div></div>
            <div class="col-lg-6"><div class="card h-100"><div class="card-header">Detail Paket Saya</div><div class="card-body chart-box"><canvas id="userPackageChart"></canvas></div></div></div>
            <div class="col-lg-6"><div class="card h-100"><div class="card-header">Status Membership</div><div class="card-body chart-box"><canvas id="userStatusChart"></canvas></div></div></div>
        </div>
    </section>
@else
    <div class="card mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h4 class="fw-bold mb-1">Analytics membership belum tersedia</h4>
                <p class="text-muted mb-0">Daftar membership terlebih dahulu agar progres BMI, pembayaran, dan paket tampil di dashboard ini.</p>
            </div>
            <a href="{{ route('landing') }}#membership" class="btn btn-success"><i class="bi bi-person-plus"></i> Daftar Membership</a>
        </div>
    </div>
@endif

<div class="row g-4 mt-1">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Gym Story</div>
            <div class="list-group list-group-flush">
                @forelse($stories as $story)
                    <div class="list-group-item">
                        <strong>{{ $story->title }}</strong>
                        <div class="small text-muted">"{{ $story->quote }}"</div>
                    </div>
                @empty
                    <div class="list-group-item text-muted">Belum ada story.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Status Pengaduan Terbaru</div>
            <div class="list-group list-group-flush">
                @forelse($reports as $report)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $report->item_name }}</span>
                        <span class="badge soft-pill">{{ ucfirst($report->status) }}</span>
                    </div>
                @empty
                    <div class="list-group-item text-muted">Belum ada pengaduan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@if($member)
    @push('scripts')
    <script>
        (function () {
            const gridColor = () => getComputedStyle(document.documentElement).getPropertyValue('--chart-grid').trim();
            const textColor = () => getComputedStyle(document.documentElement).getPropertyValue('--chart-text').trim();

            const bmiLabels = @json(count($bmiLabels) ? $bmiLabels : ['Belum ada data']);
            const bmiValues = @json(count($bmiValues) ? $bmiValues : [0]);

            const userBmiChart = new Chart(document.getElementById('userBmiChart'), {
                type: 'line',
                data: {
                    labels: bmiLabels,
                    datasets: [{
                        label: 'BMI Saya',
                        data: bmiValues,
                        borderColor: '#d4af37',
                        backgroundColor: 'rgba(212, 175, 55, 0.16)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { labels: { color: textColor(), usePointStyle: true } } },
                    scales: {
                        y: { ticks: { color: textColor() }, grid: { color: gridColor() } },
                        x: { ticks: { color: textColor() }, grid: { display: false } }
                    }
                }
            });

            const userPaymentChart = new Chart(document.getElementById('userPaymentChart'), {
                type: 'bar',
                data: {
                    labels: ['Tagihan', 'Dibayar'],
                    datasets: [{
                        label: 'Rp',
                        data: [{{ (int) $member->price }}, {{ $member->payment_status === 'Lunas' ? (int) $member->price : 0 }}],
                        backgroundColor: ['#64748b', '#d4af37'],
                        borderRadius: 14
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { labels: { color: textColor(), usePointStyle: true } } },
                    scales: {
                        y: { ticks: { color: textColor() }, grid: { color: gridColor() } },
                        x: { ticks: { color: textColor() }, grid: { display: false } }
                    }
                }
            });

            const durationProgress = {{ $member->is_active ? 100 : 40 }};
            const userPackageChart = new Chart(document.getElementById('userPackageChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Paket Aktif', 'Sisa Validasi'],
                    datasets: [{
                        data: [durationProgress, 100 - durationProgress],
                        backgroundColor: ['#d4af37', '#334155'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: { legend: { labels: { color: textColor(), usePointStyle: true } } }
                }
            });

            const userStatusChart = new Chart(document.getElementById('userStatusChart'), {
                type: 'polarArea',
                data: {
                    labels: ['Aktif', 'Pembayaran', 'Bukti'],
                    datasets: [{
                        data: [
                            {{ $member->is_active ? 100 : 30 }},
                            {{ $member->payment_status === 'Lunas' ? 100 : 45 }},
                            {{ $member->payment_proof ? 100 : 25 }}
                        ],
                        backgroundColor: ['#10b981', '#d4af37', '#f3d27a']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { labels: { color: textColor(), usePointStyle: true } } },
                    scales: { r: { grid: { color: gridColor() }, ticks: { backdropColor: 'transparent', color: textColor() } } }
                }
            });

            window.addEventListener('smh:themechange', () => {
                [userBmiChart, userPaymentChart, userPackageChart, userStatusChart].forEach((chart) => {
                    if (chart.options.plugins?.legend?.labels) chart.options.plugins.legend.labels.color = textColor();
                    if (chart.options.scales?.y) {
                        chart.options.scales.y.ticks.color = textColor();
                        chart.options.scales.y.grid.color = gridColor();
                    }
                    if (chart.options.scales?.x) chart.options.scales.x.ticks.color = textColor();
                    if (chart.options.scales?.r) {
                        chart.options.scales.r.grid.color = gridColor();
                        chart.options.scales.r.ticks.color = textColor();
                    }
                    chart.update();
                });
            });
        })();
    </script>
    @endpush
@endif
