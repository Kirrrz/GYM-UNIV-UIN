@extends('layouts.app')

@section('title', 'SMH Gym Center')

@section('hero')
<section class="hero d-flex align-items-center">
    <div class="container py-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-success mb-3 px-3 py-2">UIN SMH Gym Center</span>
                <h1 class="display-4 fw-bold">Bangun Tubuh Ideal di <span class="text-gym">Kampus Juara</span></h1>
                <p class="lead mt-3 mb-4 text-white-50">Tempat terbaik untuk berlatih, meningkatkan kesehatan, dan mencatat progres bersama komunitas UIN SMH Banten.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-success btn-lg px-4" href="#membership">Daftar Membership</a>
                    <a class="btn btn-outline-light btn-lg px-4" href="#layanan">Lihat Layanan</a>
                </div>
                <div class="d-flex flex-wrap gap-3 mt-4 small">
                    <span><i class="bi bi-person-check text-gym"></i> {{ $memberCount }} member aktif</span>
                    <span><i class="bi bi-activity text-gym"></i> {{ $currentGymCount }} orang sedang ngegym</span>
                    <span><i class="bi bi-shield-check text-gym"></i> Aman &amp; nyaman</span>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="glass-panel p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-megaphone text-gym"></i> Harga Membership</h5>
                    <div class="rounded-4 border border-warning-subtle p-3 mb-3">
                        <div class="text-white-50 small">Harian</div>
                        <div class="display-6 fw-bold text-gym">10K<span class="fs-6 text-white">/hari</span></div>
                        <small class="text-white-50">Renewal harian (baru Rp25.000)</small>
                    </div>
                    <div class="rounded-4 border border-warning-subtle p-3">
                        <div class="text-white-50 small">Bulanan</div>
                        <div class="display-6 fw-bold text-gym">50K<span class="fs-6 text-white">/bulan</span></div>
                        <small class="text-white-50">Renewal bulanan (baru Rp70.000)</small>
                    </div>
                    <p class="small mb-0 mt-3 text-white-50">Harga otomatis dihitung sistem sesuai paket, jenis pendaftaran, dan durasi.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
<section id="membership" class="py-5">
    <div class="text-center mb-4">
        <span class="section-kicker mb-2"><i class="bi bi-gem"></i> Exclusive Campus Membership</span>
        <h2 class="fw-bold">Membership</h2>
        <p class="text-muted">Isi form pendaftaran, lanjutkan ke dashboard pembayaran, lalu unggah bukti pembayaran.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="fw-bold"><i class="bi bi-qr-code text-gym"></i> Bayar via QRIS</h5>
                        <div class="mx-auto my-4 p-3 bg-white text-dark border rounded-4" style="max-width: 210px;">
                            <div class="ratio ratio-1x1">
                                <div class="d-flex align-items-center justify-content-center border rounded-3 bg-light">
                                    <i class="bi bi-qr-code display-1 text-dark"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="text-muted mb-0 small">Scan QRIS atau bawa struk ke meja resepsionis untuk konfirmasi pembayaran.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Form Pendaftaran dan Pembayaran</div>
                <div class="card-body">
                    <form method="post" action="{{ route('public.members.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input name="name" class="form-control" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIM / ID Anggota</label>
                                <input name="nim" class="form-control" value="{{ old('nim') }}" required>
                            </div>
                            <div class="col-md-6"><label class="form-label">Nomor HP</label><input name="phone" class="form-control" value="{{ old('phone') }}" required></div>
                            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required></div>
                            <div class="col-md-4">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="gender" class="form-select" required>
                                    <option value="Laki-laki" @selected(old('gender') === 'Laki-laki')>Laki-laki</option>
                                    <option value="Perempuan" @selected(old('gender') === 'Perempuan')>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-4"><label class="form-label">Tanggal Lahir</label><input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}" required></div>
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="mahasiswa" @selected(old('status') === 'mahasiswa')>Mahasiswa</option>
                                    <option value="dosen" @selected(old('status') === 'dosen')>Dosen</option>
                                    <option value="tendik" @selected(old('status') === 'tendik')>Tendik</option>
                                    <option value="umum" @selected(old('status') === 'umum')>Umum</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Paket</label>
                                <select name="package" id="regPackage" class="form-select">
                                    <option value="harian">Harian</option>
                                    <option value="bulanan" selected>Bulanan</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jenis</label>
                                <select name="registration_type" id="regType" class="form-select">
                                    <option value="baru">Pendaftaran Baru</option>
                                    <option value="renewal">Renewal</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Durasi Membership</label>
                                <select name="duration" id="regDuration" class="form-select" required>
                                    <option value="1 hari">1 hari</option>
                                    <option value="1 bulan" selected>1 bulan</option>
                                    <option value="3 bulan">3 bulan</option>
                                    <option value="6 bulan">6 bulan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Metode Pembayaran</label>
                                <select name="payment_method" class="form-select" required>
                                    <option value="QRIS" selected>QRIS</option>
                                    <option value="Transfer Bank">Transfer Bank</option>
                                    <option value="E-Wallet">E-Wallet</option>
                                    <option value="Tunai">Tunai</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Estimasi Total Biaya</label>
                                <input id="regTotalPreview" class="form-control fw-bold text-gym" value="Rp70.000" disabled>
                            </div>
                            <div class="col-12"><label class="form-label">Alamat</label><textarea name="address" class="form-control" rows="2" required>{{ old('address') }}</textarea></div>
                            <div class="col-12"><label class="form-label">Catatan Tambahan</label><textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea></div>
                        </div>
                        <button class="btn btn-success mt-3 px-4"><i class="bi bi-send"></i> Kirim ke Dashboard Pembayaran</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="layanan" class="py-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Layanan</h2>
    </div>
    <div class="row g-3">
        @foreach ([
            ['bi-person-badge', 'Akses KTM', 'Masuk mudah cukup dengan identitas kampus.'],
            ['bi-activity', 'Alat Modern', 'Peralatan lengkap, modern, dan terawat.'],
            ['bi-play-circle', 'Gym Story', 'Bagikan progres dan motivasi latihan.'],
            ['bi-heart-pulse', 'BMI Tracker', 'Pantau kondisi tubuh sebelum latihan.'],
            ['bi-search', 'Lost & Found', 'Laporkan barang hilang atau ditemukan.'],
            ['bi-tools', 'Maintenance Alat', 'Laporkan alat gym yang perlu diperbaiki.'],
        ] as [$icon, $title, $text])
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body d-flex gap-3 align-items-start">
                        <span class="auth-icon flex-shrink-0"><i class="bi {{ $icon }} fs-5"></i></span>
                        <div>
                            <h5 class="fw-bold">{{ $title }}</h5>
                            <p class="text-muted mb-0">{{ $text }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section id="story" class="py-5">
    <div class="feature-band p-4 p-lg-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="section-kicker"><i class="bi bi-play-circle"></i> Gym Story</span>
                <h2 class="display-6 fw-bold mt-3 mb-3">Kisah nyata. Motivasi autentik.</h2>
                <p class="lead mb-0 text-white-50">Perjalanan member SMH Gym Center bisa jadi inspirasi untuk memulai progresmu sendiri.</p>
            </div>
            <div class="col-lg-6">
                <div class="glass-panel p-4">
                    <div class="d-flex gap-3 align-items-start">
                        <span class="auth-icon flex-shrink-0"><i class="bi bi-quote fs-3"></i></span>
                        <div>
                            <h5 class="fw-bold">Setiap langkah kecil hari ini adalah awal dari versi terbaik dirimu.</h5>
                            <div class="small text-white-50 mt-3">SMH Gym Center</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $storyCards = [
            ['image' => 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=900&q=80', 'name' => 'Fahmi Alfarizi', 'program' => 'Mahasiswa - Prodi Teknik Informatika', 'quote' => 'Konsistensi hari ini, hasil luar biasa esok hari.', 'weight' => '-12 kg', 'muscle' => '+4.5 kg', 'period' => '3 Bulan'],
            ['image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=80', 'name' => 'Nabila Zahra', 'program' => 'Mahasiswa - Prodi Manajemen', 'quote' => 'Setiap repetisi adalah langkah menuju versi terbaik diriku.', 'weight' => '-8 kg', 'muscle' => '+3 kg', 'period' => '2.5 Bulan'],
            ['image' => 'https://images.unsplash.com/photo-1599058917212-d750089bc07e?auto=format&fit=crop&w=900&q=80', 'name' => 'Reza Pratama', 'program' => 'Alumni UIN SMH Banten', 'quote' => 'Disiplin lebih penting dari motivasi. Teruslah bergerak.', 'weight' => '-15 kg', 'muscle' => '+6 kg', 'period' => '4 Bulan'],
        ];
    @endphp

    <div class="text-center mb-4">
        <h2 class="fw-bold">Kisah Transformasi</h2>
        <p class="text-muted mb-0">Cerita pilihan dengan tampilan clean dan fokus pada progres.</p>
    </div>
    <div class="row g-4">
        @foreach($storyCards as $storyCard)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="story-media" style="background-image: url('{{ $storyCard['image'] }}');">
                        <span class="badge bg-success position-absolute top-0 start-0 m-3 z-1">Transformasi</span>
                        <span class="play-button"><i class="bi bi-play-fill fs-3"></i></span>
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold mb-1">{{ $storyCard['name'] }}</h5>
                        <div class="small text-muted mb-3">{{ $storyCard['program'] }}</div>
                        <p>"{{ $storyCard['quote'] }}"</p>
                        <div class="row text-center g-2 my-3">
                            <div class="col"><strong class="text-gym">{{ $storyCard['weight'] }}</strong><div class="small text-muted">Berat</div></div>
                            <div class="col"><strong class="text-gym">{{ $storyCard['muscle'] }}</strong><div class="small text-muted">Massa</div></div>
                            <div class="col"><strong class="text-gym">{{ $storyCard['period'] }}</strong><div class="small text-muted">Periode</div></div>
                        </div>
                        <a class="btn btn-outline-success w-100" href="#membership">Lihat Program <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card mt-4">
        <div class="card-body p-4">
            <div class="text-center mb-3">
                <h3 class="fw-bold">Bagikan Kisahmu</h3>
                <p class="text-muted mb-0">Ceritakan perjalanan fitness-mu untuk menginspirasi member lain.</p>
            </div>
            <form method="post" action="{{ route('public.stories.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Nama Lengkap</label><input class="form-control" name="student_name" placeholder="Masukkan nama lengkap" required></div>
                    <div class="col-md-4"><label class="form-label">NIM</label><input class="form-control" name="nim" placeholder="Masukkan NIM"></div>
                    <div class="col-md-4"><label class="form-label">Judul Cerita</label><input class="form-control" name="title" placeholder="Tulis judul ceritamu" required></div>
                    <div class="col-12"><label class="form-label">Cerita Kamu</label><textarea class="form-control" name="quote" rows="4" placeholder="Ceritakan perjalanan fitness dan motivasimu di sini..." required></textarea></div>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-3">
                    <small class="text-muted"><i class="bi bi-info-circle"></i> Cerita akan direview admin sebelum ditampilkan.</small>
                    <button class="btn btn-success px-4"><i class="bi bi-send"></i> Kirim Cerita</button>
                </div>
            </form>
        </div>
    </div>
</section>

<section id="bmi" class="py-4">
    <div class="row g-4">
        <div class="col-lg-5">
            <span class="section-kicker mb-2"><i class="bi bi-heart-pulse"></i> Body Mass Index</span>
            <h2 class="fw-bold">BMI Calculator</h2>
            <p class="text-muted">Hitung indeks massa tubuh sebagai indikator awal sebelum memilih pola latihan.</p>
            <div class="card">
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6"><label class="form-label">Umur</label><input id="bmi-age" type="number" min="10" max="90" class="form-control mb-3" value="21"></div>
                        <div class="col-6"><label class="form-label">Gender</label><select id="bmi-gender" class="form-select mb-3"><option>Laki-laki</option><option>Perempuan</option></select></div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6"><label class="form-label">Tinggi Badan (cm)</label><input id="bmi-height" type="number" min="100" max="250" class="form-control mb-3" value="170"></div>
                        <div class="col-6"><label class="form-label">Berat Badan (kg)</label><input id="bmi-weight" type="number" min="30" max="250" class="form-control mb-3" value="65"></div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6"><label class="form-label">Target Berat (kg)</label><input id="bmi-target" type="number" min="30" max="250" class="form-control mb-3" value="60"></div>
                        <div class="col-6"><label class="form-label">Aktivitas Harian</label><select id="bmi-activity" class="form-select mb-3"><option>Ringan</option><option selected>Sedang</option><option>Tinggi</option></select></div>
                    </div>
                    <button type="button" class="btn btn-success w-100" onclick="calculateLandingBmi()"><i class="bi bi-calculator"></i> Hitung BMI</button>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <div class="text-muted small text-uppercase mb-1">Indeks Massa Tubuh Anda</div>
                    <div id="bmi-number" class="display-2 fw-bold text-gym">22.5</div>
                    <div class="mb-3">
                        <span id="bmi-category" class="badge bg-success px-3 py-2 fs-6">Normal</span>
                    </div>
                    <div class="progress mb-3 mx-auto w-100" style="max-width: 420px; height: 10px; border-radius: 999px;">
                        <div id="bmi-progress" class="progress-bar bg-warning" role="progressbar" style="width: 52%;"></div>
                    </div>
                    <div class="d-flex justify-content-between small text-muted mx-auto w-100 mb-3" style="max-width: 420px;">
                        <span>&lt;18.5 Kurus</span>
                        <span>18.5-24.9 Normal</span>
                        <span>25-29.9 Lebih</span>
                        <span>30+ Obesitas</span>
                    </div>
                    <div class="rounded-panel p-3 mt-1 text-start">
                        <p id="bmi-tip" class="mb-2">Pertahankan pola hidup sehat dan rutin berolahraga.</p>
                        <p id="bmi-weight-tip" class="mb-2">Rekomendasi berat sehat: 53.5-72.0 kg.</p>
                        <p id="bmi-workout" class="mb-2">Latihan: kombinasi beban 3x/minggu, kardio 20 menit, dan mobilitas setelah sesi.</p>
                        <p id="bmi-food" class="mb-0">Pola makan: prioritaskan protein, air cukup, sayur, buah, dan batasi minuman tinggi gula.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="pengaduan" class="py-5">
    <div class="feature-band p-4 p-lg-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="section-kicker"><i class="bi bi-search"></i> Lost &amp; Found</span>
                <h2 class="display-6 fw-bold mt-3 mb-3">Barang hilangmu, mungkin ditemukan di sini.</h2>
                <p class="lead text-white-50 mb-0">Cari barang, lihat laporan terbaru, atau kirim laporan kehilangan dengan cepat.</p>
            </div>
            <div class="col-lg-5">
                <div class="glass-panel p-4">
                    <h5 class="fw-bold"><i class="bi bi-shield-check text-gym"></i> Aman &amp; Terpercaya</h5>
                    <p class="mb-3 text-white-50">Barang disimpan aman dan hanya dapat diambil oleh pemilik sah.</p>
                    <a href="#lost-form" class="btn btn-success w-100"><i class="bi bi-send"></i> Laporkan Barang Hilang</a>
                </div>
            </div>
        </div>
    </div>

    @php
        $foundItems = [
            ['name' => 'Botol Minum Hitam', 'place' => 'Ruang Cardio', 'category' => 'Barang pribadi', 'status' => 'Ditemukan', 'date' => '20 Mei 2026, 10:20', 'image' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=700&q=80'],
            ['name' => 'Tas Gym Adidas', 'place' => 'Area Angkat Beban', 'category' => 'Barang pribadi', 'status' => 'Ditemukan', 'date' => '19 Mei 2026, 16:45', 'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=700&q=80'],
            ['name' => 'iPhone Hitam', 'place' => 'Loker Pria', 'category' => 'Barang pribadi', 'status' => 'Diproses', 'date' => '19 Mei 2026, 14:20', 'image' => 'https://images.unsplash.com/photo-1603791440384-56cd371ee9a7?auto=format&fit=crop&w=700&q=80'],
            ['name' => 'Earphone Wireless', 'place' => 'Ruang Stretching', 'category' => 'Barang pribadi', 'status' => 'Ditemukan', 'date' => '18 Mei 2026, 09:15', 'image' => 'https://images.unsplash.com/photo-1606220945770-b5b6c2c55bf1?auto=format&fit=crop&w=700&q=80'],
        ];
    @endphp

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-lg-5"><label class="form-label">Cari Barang</label><input id="lostSearch" class="form-control" placeholder="Cari nama barang atau lokasi..."></div>
                <div class="col-md-4 col-lg-3"><label class="form-label">Kategori</label><select id="lostCategory" class="form-select"><option value="">Semua Kategori</option><option value="Barang pribadi">Barang pribadi</option><option value="Peralatan gym">Peralatan gym</option></select></div>
                <div class="col-md-4 col-lg-2"><label class="form-label">Status</label><select id="lostStatus" class="form-select"><option value="">Semua Status</option><option value="Ditemukan">Ditemukan</option><option value="Diproses">Diproses</option></select></div>
                <div class="col-md-4 col-lg-2"><button type="button" id="lostReset" class="btn btn-outline-success w-100"><i class="bi bi-arrow-clockwise"></i> Reset</button></div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h3 class="fw-bold mb-1">Barang Ditemukan</h3>
            <p class="text-muted mb-0">Daftar barang yang ditemukan dan belum diambil pemiliknya.</p>
        </div>
        <span class="filter-pill active">Terbaru Ditemukan</span>
    </div>
    <div class="row g-4 mb-4" id="lostItemsGrid">
        @foreach($foundItems as $item)
            <div class="col-md-6 col-xl-3 lost-item-col" data-name="{{ strtolower($item['name'] . ' ' . $item['place']) }}" data-category="{{ $item['category'] }}" data-status="{{ $item['status'] }}">
                <div class="card lost-card h-100">
                    <div class="lost-photo" style="background-image: url('{{ $item['image'] }}');">
                        <span class="badge bg-success m-3">{{ $item['status'] }}</span>
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold">{{ $item['name'] }}</h5>
                        <div class="small text-muted mb-1"><i class="bi bi-geo-alt"></i> {{ $item['place'] }}</div>
                        <div class="small text-muted mb-3"><i class="bi bi-clock"></i> {{ $item['date'] }}</div>
                        <a href="#lost-form" class="btn btn-outline-success w-100">Detail <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div id="lost-form" class="card">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-lg-8">
                    <h3 class="fw-bold">Laporkan Barang Hilang / Kerusakan Alat</h3>
                    <p class="text-muted">Isi formulir berikut untuk mengirim laporan ke admin gym.</p>
                    <form method="post" action="{{ route('public.reports.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-4"><label class="form-label">Nama Lengkap</label><input class="form-control" name="reporter_name" placeholder="Masukkan nama lengkap" required></div>
                            <div class="col-md-4"><label class="form-label">NIM</label><input class="form-control" name="nim" placeholder="Masukkan NIM"></div>
                            <div class="col-md-4"><label class="form-label">Nama Barang / Alat</label><input class="form-control" name="item_name" placeholder="Contoh: Botol minum hitam" required></div>
                            <div class="col-md-4">
                                <label class="form-label">Kategori</label>
                                <select class="form-select" name="report_type" required>
                                    <option value="barang_hilang">Barang hilang / ditemukan</option>
                                    <option value="maintenance_alat">Maintenance alat gym</option>
                                </select>
                            </div>
                            <div class="col-md-4"><label class="form-label">Lokasi Terakhir</label><input class="form-control" name="last_location" placeholder="Contoh: Ruang Cardio" required></div>
                            <div class="col-md-4">
                                <label class="form-label">Prioritas</label>
                                <select class="form-select" name="priority" required>
                                    <option value="normal">Normal</option>
                                    <option value="tinggi">Tinggi</option>
                                    <option value="darurat">Darurat</option>
                                    <option value="rendah">Rendah</option>
                                </select>
                            </div>
                            <div class="col-12"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description" rows="2" placeholder="Ciri-ciri khusus, merek, warna, atau detail kerusakan" required></textarea></div>
                        </div>
                        <button class="btn btn-success mt-3 px-4"><i class="bi bi-send"></i> Kirim Laporan</button>
                    </form>
                </div>
                <div class="col-lg-4">
                    <div class="rounded-panel p-4 h-100">
                        <span class="auth-icon mb-3"><i class="bi bi-box-seam fs-4"></i></span>
                        <h5 class="fw-bold">Tips Agar Cepat Ditemukan</h5>
                        <div class="small text-muted d-grid gap-2 mt-3">
                            <span><i class="bi bi-check-circle text-gym"></i> Berikan informasi selengkap mungkin.</span>
                            <span><i class="bi bi-check-circle text-gym"></i> Sertakan ciri-ciri khusus barang.</span>
                            <span><i class="bi bi-check-circle text-gym"></i> Laporkan segera setelah kehilangan.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('footer')
<footer class="site-footer py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="footer-logo">UIN</span>
                    <div>
                        <h4 class="fw-bold mb-1">SMH GYM CENTER</h4>
                        <div class="text-gym">Stronger Body, Better Future</div>
                    </div>
                </div>
                <p class="text-white-50">Pusat kebugaran kampus UIN SMH Banten untuk mendukung gaya hidup sehat dan berprestasi.</p>
                <div class="d-flex gap-2">
                    <a class="footer-social" href="#"><i class="bi bi-instagram"></i></a>
                    <a class="footer-social" href="#"><i class="bi bi-facebook"></i></a>
                    <a class="footer-social" href="#"><i class="bi bi-tiktok"></i></a>
                    <a class="footer-social" href="#"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h5 class="fw-bold mb-3">Navigasi</h5>
                <div class="d-grid gap-2">
                    <a href="#">Beranda</a>
                    <a href="#membership">Membership</a>
                    <a href="#layanan">Layanan</a>
                    <a href="#story">Gym Story</a>
                    <a href="#bmi">BMI Calc</a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h5 class="fw-bold mb-3">Informasi</h5>
                <div class="d-grid gap-2">
                    <a href="#pengaduan">Lost &amp; Found</a>
                    <a href="#membership">Pembayaran</a>
                    <a href="#story">Cerita Member</a>
                    <a href="#layanan">Fasilitas</a>
                    <a href="#bmi">BMI Tracker</a>
                </div>
            </div>
            <div class="col-lg-4">
                <h5 class="fw-bold mb-3">Kontak</h5>
                <div class="d-grid gap-3 text-white-50">
                    <span><i class="bi bi-geo-alt text-gym"></i> Jl. Jend. Sudirman No.30, Serang, Banten 42118</span>
                    <span><i class="bi bi-telephone text-gym"></i> (0254) 1234 567</span>
                    <span><i class="bi bi-envelope text-gym"></i> gymcenter@uinbanten.ac.id</span>
                    <span><i class="bi bi-clock text-gym"></i> Senin - Sabtu, 06.00 - 21.00 WIB</span>
                </div>
            </div>
        </div>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 border-top border-secondary mt-4 pt-4">
            <span class="text-white-50">&copy; 2026 UIN SMH Banten Gym Center. All rights reserved.</span>
            <div class="d-flex gap-3">
                <a href="#">Syarat &amp; Ketentuan</a>
                <a href="#">Kebijakan Privasi</a>
                <a href="#">FAQ</a>
            </div>
        </div>
    </div>
</footer>
@endsection

@push('scripts')
<script>
    (function () {
        const pkg = document.getElementById('regPackage');
        const type = document.getElementById('regType');
        const dur = document.getElementById('regDuration');
        const preview = document.getElementById('regTotalPreview');

        const updatePrice = () => {
            if (!pkg || !type || !dur || !preview) return;
            if (pkg.value === 'harian') {
                dur.value = '1 hari';
            } else if (dur.value === '1 hari') {
                dur.value = '1 bulan';
            }

            const baseMap = {
                'harian:baru': 25000,
                'harian:renewal': 10000,
                'bulanan:baru': 70000,
                'bulanan:renewal': 50000,
            };
            let total = baseMap[`${pkg.value}:${type.value}`] || 0;
            if (pkg.value === 'bulanan') {
                const months = dur.value === '3 bulan' ? 3 : (dur.value === '6 bulan' ? 6 : 1);
                total += (months - 1) * 50000;
            }
            preview.value = 'Rp' + total.toLocaleString('id-ID');
        };

        pkg?.addEventListener('change', updatePrice);
        type?.addEventListener('change', updatePrice);
        dur?.addEventListener('change', updatePrice);
        updatePrice();

        const searchEl = document.getElementById('lostSearch');
        const catEl = document.getElementById('lostCategory');
        const statusEl = document.getElementById('lostStatus');
        const resetEl = document.getElementById('lostReset');
        const cols = document.querySelectorAll('.lost-item-col');

        const filterLost = () => {
            const q = (searchEl?.value || '').trim().toLowerCase();
            const cat = catEl?.value || '';
            const st = statusEl?.value || '';
            cols.forEach((col) => {
                const matchQ = !q || col.dataset.name.includes(q);
                const matchC = !cat || col.dataset.category === cat;
                const matchS = !st || col.dataset.status === st;
                col.style.display = (matchQ && matchC && matchS) ? '' : 'none';
            });
        };

        searchEl?.addEventListener('input', filterLost);
        catEl?.addEventListener('change', filterLost);
        statusEl?.addEventListener('change', filterLost);
        resetEl?.addEventListener('click', () => {
            if (searchEl) searchEl.value = '';
            if (catEl) catEl.value = '';
            if (statusEl) statusEl.value = '';
            filterLost();
        });
    })();

    function calculateLandingBmi() {
        const heightCm = Number(document.getElementById('bmi-height').value);
        const height = heightCm / 100;
        const weight = Number(document.getElementById('bmi-weight').value);
        if (!height || !weight) return;

        const bmi = weight / (height * height);
        let category = 'Normal';
        let tip = 'Pertahankan pola hidup sehat dan rutin berolahraga.';

        if (bmi < 18.5) {
            category = 'Kurus';
            tip = 'Fokus pada surplus kalori sehat dan latihan beban bertahap.';
        } else if (bmi >= 30) {
            category = 'Obesitas';
            tip = 'Konsultasikan dengan instruktur sebelum memulai latihan berat.';
        } else if (bmi >= 25) {
            category = 'Kelebihan berat';
            tip = 'Tambahkan kardio ringan dan kontrol asupan kalori.';
        }

        document.getElementById('bmi-number').innerText = bmi.toFixed(1);
        document.getElementById('bmi-category').innerText = category;
        const progressEl = document.getElementById('bmi-progress');
        if (progressEl) {
            const pct = Math.min(100, Math.max(8, ((bmi - 12) / 28) * 100));
            progressEl.style.width = `${pct.toFixed(0)}%`;
        }
        document.getElementById('bmi-tip').innerText = tip;
        document.getElementById('bmi-weight-tip').innerText = `Rekomendasi berat sehat: ${(18.5 * height * height).toFixed(1)}-${(24.9 * height * height).toFixed(1)} kg. Target Anda ${document.getElementById('bmi-target').value} kg.`;
        document.getElementById('bmi-workout').innerText = 'Latihan: kombinasi beban 3x/minggu, kardio 20 menit, dan mobilitas setelah sesi.';
        document.getElementById('bmi-food').innerText = 'Pola makan: prioritaskan protein, air cukup, sayur, buah, dan batasi minuman tinggi gula.';

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
        if (csrf) {
            fetch('{{ route('public.bmi.store') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({
                    age: Number(document.getElementById('bmi-age').value) || 21,
                    gender: document.getElementById('bmi-gender').value || 'Laki-laki',
                    height: heightCm,
                    weight: weight,
                    target_weight: Number(document.getElementById('bmi-target').value) || weight,
                    activity: document.getElementById('bmi-activity').value || 'Sedang',
                })
            }).catch(() => {});
        }
    }
</script>
@endpush
