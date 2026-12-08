@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Pelapor</label>
        <input type="text" name="reporter_name" class="form-control" value="{{ old('reporter_name', $report->reporter_name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">NIM</label>
        <input type="text" name="nim" class="form-control" value="{{ old('nim', $report->nim ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Jenis Pengaduan</label>
        <select name="report_type" class="form-select" required>
            @foreach(['barang_hilang' => 'Barang hilang / ditemukan', 'maintenance_alat' => 'Maintenance alat gym'] as $value => $label)
                <option value="{{ $value }}" @selected(old('report_type', $report->report_type ?? 'barang_hilang') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nama Barang / Alat</label>
        <input type="text" name="item_name" class="form-control" value="{{ old('item_name', $report->item_name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Lokasi Terakhir</label>
        <input type="text" name="last_location" class="form-control" value="{{ old('last_location', $report->last_location ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            @foreach(['terbuka' => 'Terbuka', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $report->status ?? 'terbuka') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Prioritas</label>
        <select name="priority" class="form-select" required>
            @foreach(['rendah' => 'Rendah', 'normal' => 'Normal', 'tinggi' => 'Tinggi', 'darurat' => 'Darurat'] as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $report->priority ?? 'normal') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Tanggal Laporan</label>
        <input type="datetime-local" name="reported_at" class="form-control" value="{{ old('reported_at', isset($report) ? $report->reported_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}" required>
    </div>
    <div class="col-md-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4" required>{{ old('description', $report->description ?? '') }}</textarea>
    </div>
</div>
