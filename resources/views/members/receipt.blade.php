<!DOCTYPE html>
<html lang="id" data-theme="dark" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Membership {{ $member->member_code }}</title>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('smh_theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        :root, [data-theme="dark"] {
            --bg-receipt-page: #07090d;
            --bg-receipt-card: #0f131b;
            --border-receipt: rgba(212, 175, 55, 0.3);
            --text-receipt: #f4f1ea;
            --gold: #d4af37;
        }
        [data-theme="light"] {
            --bg-receipt-page: #f7f4ed;
            --bg-receipt-card: #ffffff;
            --border-receipt: rgba(176, 132, 24, 0.25);
            --text-receipt: #14171f;
            --gold: #b88918;
        }
        body {
            background: var(--bg-receipt-page);
            color: var(--text-receipt);
            padding: 16px;
        }
        .receipt {
            max-width: 480px;
            margin: 24px auto;
            background: var(--bg-receipt-card);
            border: 1px solid var(--border-receipt);
            border-radius: 26px;
            padding: 28px;
            box-shadow: 0 22px 55px rgba(0, 0, 0, 0.35);
        }
        .text-gold { color: var(--gold); }
        .btn { border-radius: 999px; }
        .btn-gold {
            background: linear-gradient(135deg, #f3d27a, #d4af37);
            color: #090b10;
            font-weight: 700;
            border: 0;
        }
        @media print {
            body { background: #fff !important; color: #000 !important; padding: 0; }
            .no-print { display: none !important; }
            .receipt {
                margin: 0;
                border: 1px solid #ddd;
                box-shadow: none;
                max-width: none;
                background: #fff !important;
                color: #000 !important;
            }
            .text-gold { color: #000 !important; }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="text-center border-bottom pb-3 mb-3">
            <strong class="fs-5 text-gold">SMH GYM CENTER</strong>
            <div class="small text-muted">UIN Sultan Maulana Hasanuddin Banten</div>
        </div>
        <div class="d-flex justify-content-between py-1"><span>Kode</span><strong>{{ $member->member_code }}</strong></div>
        <div class="d-flex justify-content-between py-1"><span>Nama</span><strong>{{ $member->name }}</strong></div>
        <div class="d-flex justify-content-between py-1"><span>NIM</span><strong>{{ $member->nim }}</strong></div>
        <div class="d-flex justify-content-between py-1"><span>Paket</span><strong>{{ ucfirst($member->package) }} / {{ $member->duration ?? '1 bulan' }}</strong></div>
        <div class="d-flex justify-content-between py-1"><span>Jenis</span><strong>{{ ucfirst($member->registration_type) }}</strong></div>
        <div class="d-flex justify-content-between py-1"><span>Metode</span><strong>{{ $member->payment_method ?? 'QRIS' }}</strong></div>
        <div class="d-flex justify-content-between py-1"><span>Status</span><strong>{{ $member->payment_status ?? 'Menunggu Verifikasi' }}</strong></div>
        <div class="d-flex justify-content-between py-1"><span>Berlaku Hingga</span><strong>{{ $member->expires_at?->format('d/m/Y') ?? '-' }}</strong></div>
        <hr>
        <div class="d-flex justify-content-between fs-4"><span>Total</span><strong class="text-gold">Rp{{ number_format($member->price, 0, ',', '.') }}</strong></div>
        <div class="alert alert-secondary small mt-3 mb-3">Invoice/struk ini terhubung dengan dashboard pembayaran dan bukti validasi admin.</div>
        <div class="d-flex flex-wrap justify-content-center gap-2 no-print">
            <button class="btn btn-gold px-4" onclick="window.print()">Cetak Struk</button>
            <a class="btn btn-outline-secondary px-4" href="{{ route('public.payment', $member) }}">Dashboard Pembayaran</a>
        </div>
    </div>
</body>
</html>
