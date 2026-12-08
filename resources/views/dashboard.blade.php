@extends('layouts.app')

@section('title', 'Dashboard - SMH Gym Center')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 mb-3">
    <div>
        <h3 class="page-title my-0">Dashboard Pengelolaan Gym</h3>
        <p class="text-muted mb-0">Ringkasan member, verifikasi pembayaran, dan operasional harian.</p>
    </div>
    @if($pendingVerifications > 0)
        <a href="{{ route('members.index') }}" class="btn btn-outline-success">
            <i class="bi bi-hourglass-split"></i> {{ $pendingVerifications }} Menunggu Verifikasi
        </a>
    @endif
</div>

<div class="row g-3 mb-4">
    @foreach ([
        ['label' => 'Total Member', 'value' => $totalMembers, 'icon' => 'bi-people'],
        ['label' => 'Member Aktif', 'value' => $activeMembers, 'icon' => 'bi-person-check'],
        ['label' => 'Paket Bulanan', 'value' => $monthlyMembers, 'icon' => 'bi-calendar3'],
        ['label' => 'Laporan Terbuka', 'value' => $lostReports, 'icon' => 'bi-search'],
    ] as $metric)
        <div class="col-sm-6 col-xl-3">
            <div class="card metric-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">{{ $metric['label'] }}</div>
                        <div class="display-6 fw-bold">{{ $metric['value'] }}</div>
                    </div>
                    <i class="bi {{ $metric['icon'] }} h1 text-gym mb-0"></i>
                </div>
            </div>
        </div>
    @endforeach
</div>

<section class="py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <span class="section-kicker"><i class="bi bi-bar-chart-line"></i> Admin Insight</span>
            <h4 class="fw-bold mt-3 mb-1">Analytics Operasional Gym</h4>
            <p class="text-muted mb-0">Data real-time pembayaran, distribusi paket, dan status transaksi member.</p>
        </div>
        <a href="{{ route('members.index') }}" class="btn btn-outline-success"><i class="bi bi-people"></i> Kelola Member</a>
    </div>
    <div class="row g-4">
        <div class="col-lg-4"><div class="card h-100"><div class="card-header">Pendapatan Lunas (4 Bulan)</div><div class="card-body chart-box"><canvas id="adminPaymentChart"></canvas></div></div></div>
        <div class="col-lg-4"><div class="card h-100"><div class="card-header">Member Berdasarkan Paket</div><div class="card-body chart-box"><canvas id="adminPackageChart"></canvas></div></div></div>
        <div class="col-lg-4"><div class="card h-100"><div class="card-header">Status Pembayaran</div><div class="card-body chart-box"><canvas id="adminStatusChart"></canvas></div></div></div>
    </div>
</section>

<div class="row g-4 mt-1">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                Member Terbaru
                <a href="{{ route('members.create') }}" class="btn btn-success btn-sm"><i class="bi bi-plus-circle"></i> Tambah</a>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Nama</th><th>NIM</th><th>Paket</th><th>Biaya</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($latestMembers as $member)
                            <tr>
                                <td><a href="{{ route('members.payment', $member) }}" class="text-decoration-none fw-semibold text-gym">{{ $member->name }}</a></td>
                                <td>{{ $member->nim }}</td>
                                <td>{{ ucfirst($member->package) }}</td>
                                <td>Rp{{ number_format($member->price, 0, ',', '.') }}</td>
                                <td><span class="badge soft-pill">{{ $member->payment_status ?? 'Menunggu' }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted">Belum ada member.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card mb-4">
            <div class="card-header">Gym Story Terbaru</div>
            <div class="list-group list-group-flush">
                @forelse($latestStories as $story)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $story->title }}</strong>
                            <div class="small text-muted">{{ $story->student_name }} - {{ $story->nim ?: '-' }}</div>
                        </div>
                        <span class="badge {{ $story->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $story->is_published ? 'Tayang' : 'Draft' }}</span>
                    </div>
                @empty
                    <div class="list-group-item text-muted">Belum ada cerita.</div>
                @endforelse
            </div>
        </div>
        <div class="card">
            <div class="card-header">Lost & Found Terbaru</div>
            <div class="list-group list-group-flush">
                @forelse($latestReports as $report)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $report->item_name }}</span>
                        <span class="badge soft-pill">{{ ucfirst($report->status) }}</span>
                    </div>
                @empty
                    <div class="list-group-item text-muted">Belum ada laporan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const css = getComputedStyle(document.documentElement);
        const gridColor = () => getComputedStyle(document.documentElement).getPropertyValue('--chart-grid').trim();
        const textColor = () => getComputedStyle(document.documentElement).getPropertyValue('--chart-text').trim();

        const paymentChart = new Chart(document.getElementById('adminPaymentChart'), {
            type: 'bar',
            data: {
                labels: @json($revenueLabels),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: @json($revenueData),
                    backgroundColor: '#d4af37',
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

        const packageChart = new Chart(document.getElementById('adminPackageChart'), {
            type: 'doughnut',
            data: {
                labels: @json(array_keys($packageChart)),
                datasets: [{
                    data: @json(array_values($packageChart)),
                    backgroundColor: ['#f3d27a', '#d4af37', '#64748b'],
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

        const statusChart = new Chart(document.getElementById('adminStatusChart'), {
            type: 'polarArea',
            data: {
                labels: @json(array_keys($statusChart)),
                datasets: [{
                    data: @json(array_values($statusChart)),
                    backgroundColor: ['#10b981', '#d4af37', '#94a3b8', '#f87171']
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
            [paymentChart, packageChart, statusChart].forEach((chart) => {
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
