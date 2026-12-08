@extends('layouts.app')

@section('title', 'BMI Calculator')

@section('content')
<h3 class="page-title">BMI Calculator</h3>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Masukkan Data Tubuh</div>
            <div class="card-body">
                <form method="post" action="{{ route('bmi.calculate') }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Umur</label>
                            <input type="number" min="10" max="90" name="age" class="form-control" value="{{ old('age', $result['age'] ?? 21) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select" required>
                                @foreach(['Perempuan', 'Laki-laki'] as $gender)
                                    <option value="{{ $gender }}" @selected(old('gender', $result['gender'] ?? 'Perempuan') === $gender)>{{ $gender }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tinggi Badan (cm)</label>
                        <input type="number" min="100" max="250" step="0.1" name="height" class="form-control" value="{{ old('height', $result['height'] ?? 170) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Berat Badan (kg)</label>
                        <input type="number" min="30" max="250" step="0.1" name="weight" class="form-control" value="{{ old('weight', $result['weight'] ?? 65) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Target Berat Badan (kg)</label>
                        <input type="number" min="30" max="250" step="0.1" name="target_weight" class="form-control" value="{{ old('target_weight', $result['target_weight'] ?? 60) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Aktivitas Harian</label>
                        <select name="activity" class="form-select" required>
                            @foreach(['Ringan', 'Sedang', 'Tinggi'] as $activity)
                                <option value="{{ $activity }}" @selected(old('activity', $result['activity'] ?? 'Sedang') === $activity)>{{ $activity }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-success w-100"><i class="bi bi-calculator"></i> Hitung BMI</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">Hasil BMI</div>
            <div class="card-body d-flex flex-column justify-content-center">
                @if($result)
                    <div class="text-center">
                        <div class="display-3 fw-bold text-{{ $result['color'] }}">{{ $result['bmi'] }}</div>
                        <h4>{{ $result['category'] }}</h4>
                        <p class="lead">{{ $result['recommendation'] }}</p>
                        <div class="row g-3 text-start mt-2">
                            <div class="col-md-6"><div class="rounded-panel p-3 h-100"><strong>Rekomendasi Berat</strong><p class="mb-0 text-muted">{{ $result['minWeight'] }}-{{ $result['maxWeight'] }} kg. Target: {{ $result['target_weight'] }} kg.</p></div></div>
                            <div class="col-md-6"><div class="rounded-panel p-3 h-100"><strong>Aktivitas</strong><p class="mb-0 text-muted">Tingkat aktivitas: {{ $result['activity'] }} ({{ $result['gender'] }}, {{ $result['age'] }} thn).</p></div></div>
                            <div class="col-md-6"><div class="rounded-panel p-3 h-100"><strong>Saran Latihan</strong><p class="mb-0 text-muted">{{ $result['training'] }}</p></div></div>
                            <div class="col-md-6"><div class="rounded-panel p-3 h-100"><strong>Saran Pola Makan</strong><p class="mb-0 text-muted">{{ $result['nutrition'] }}</p></div></div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info mb-0">Masukkan tinggi dan berat badan untuk melihat hasil BMI serta rekomendasi awal.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
