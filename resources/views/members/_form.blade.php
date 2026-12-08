@csrf

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Kode Member</label>
        <input type="text" name="member_code" class="form-control" value="{{ old('member_code', $member->member_code ?? $memberCode ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $member->name ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">NIM</label>
        <input type="text" name="nim" class="form-control" value="{{ old('nim', $member->nim ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Nomor HP</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $member->phone ?? '') }}" placeholder="08xxxxxxxxxx">
    </div>
    <div class="col-md-4">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $member->email ?? '') }}" placeholder="nama@email.com">
    </div>
    <div class="col-md-4">
        <label class="form-label">Jenis Kelamin</label>
        <select name="gender" class="form-select">
            <option value="">Pilih</option>
            @foreach(['Laki-laki', 'Perempuan'] as $gender)
                <option value="{{ $gender }}" @selected(old('gender', $member->gender ?? '') === $gender)>{{ $gender }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', isset($member) && $member->birth_date ? $member->birth_date->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            @foreach(['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'tendik' => 'Tendik', 'umum' => 'Umum'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $member->status ?? 'mahasiswa') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Paket</label>
        <select name="package" class="form-select" required>
            @foreach(['harian' => 'Harian', 'bulanan' => 'Bulanan'] as $value => $label)
                <option value="{{ $value }}" @selected(old('package', $member->package ?? 'bulanan') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Jenis Pendaftaran</label>
        <select name="registration_type" class="form-select" required>
            @foreach(['baru' => 'Pendaftaran Baru', 'renewal' => 'Renewal'] as $value => $label)
                <option value="{{ $value }}" @selected(old('registration_type', $member->registration_type ?? 'baru') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Durasi Membership</label>
        <select name="duration" class="form-select" required>
            @foreach(['1 hari', '1 bulan', '3 bulan', '6 bulan'] as $duration)
                <option value="{{ $duration }}" @selected(old('duration', $member->duration ?? '1 bulan') === $duration)>{{ $duration }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Tanggal Daftar</label>
        <input type="date" name="joined_at" class="form-control" value="{{ old('joined_at', isset($member) ? $member->joined_at->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Metode Pembayaran</label>
        <select name="payment_method" class="form-select" required>
            @foreach(['QRIS', 'Transfer Bank', 'Tunai', 'E-Wallet'] as $method)
                <option value="{{ $method }}" @selected(old('payment_method', $member->payment_method ?? 'QRIS') === $method)>{{ $method }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Status Pembayaran</label>
        <select name="payment_status" class="form-select">
            @foreach(['Menunggu Verifikasi', 'Lunas', 'Ditolak', 'Belum Bayar'] as $status)
                <option value="{{ $status }}" @selected(old('payment_status', $member->payment_status ?? 'Menunggu Verifikasi') === $status)>{{ $status }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Tanggal Pembayaran</label>
        <input type="date" name="paid_at" class="form-control" value="{{ old('paid_at', isset($member) && $member->paid_at ? $member->paid_at->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Alamat</label>
        <textarea name="address" class="form-control" rows="3">{{ old('address', $member->address ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Bukti Pembayaran</label>
        <input name="payment_proof" class="form-control mb-2" value="{{ old('payment_proof', $member->payment_proof ?? '') }}" placeholder="Nama file/link bukti pembayaran">
        <textarea name="admin_note" class="form-control" rows="2" placeholder="Keterangan admin">{{ old('admin_note', $member->admin_note ?? '') }}</textarea>
    </div>
    <div class="col-md-12">
        <label class="form-label">Catatan</label>
        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $member->notes ?? '') }}</textarea>
    </div>
    <div class="col-md-12">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $member->is_active ?? true))>
            <label class="form-check-label" for="is_active">Member aktif</label>
        </div>
    </div>
</div>

<div class="alert alert-info mt-3 mb-0">
    Harga otomatis: Harian baru Rp25.000, harian renewal Rp10.000, bulanan baru Rp70.000, bulanan renewal Rp50.000.
</div>
