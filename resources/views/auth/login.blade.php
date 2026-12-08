@extends('layouts.app')

@section('title', 'Login - SMH Gym Center')

@section('content')
<section class="auth-shell">
    <div class="container">
        <div class="card auth-card border-0">
            <div class="row g-0">
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="auth-visual h-100 p-5 d-flex flex-column justify-content-between">
                        <span class="auth-chip"><i class="bi bi-lightning-charge-fill text-warning"></i> Smart Gym Access</span>
                        <div>
                            <h1 class="fw-bold mb-3">Masuk cepat, kelola latihan lebih rapi.</h1>
                            <p class="mb-0 text-white-50">Dashboard membership, pembayaran, BMI, dan aktivitas gym dalam satu tempat yang bersih.</p>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="auth-chip">QRIS Ready</span>
                            <span class="auth-chip">BMI Tracker</span>
                            <span class="auth-chip">Invoice</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="auth-form-panel">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <span class="auth-icon"><i class="bi bi-person-check fs-4"></i></span>
                            <div>
                                <h3 class="fw-bold mb-1">Login SMH Gym Center</h3>
                                <p class="text-muted mb-0">Masukkan akun untuk lanjut ke dashboard.</p>
                            </div>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Gagal Login.</strong>
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('auth.login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <div class="position-relative">
                                    <i class="bi bi-envelope position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                                    <input type="email" class="form-control ps-5 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                                </div>
                                @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="position-relative">
                                    <i class="bi bi-lock position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                                    <input type="password" class="form-control ps-5 @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan password" required>
                                </div>
                                @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember">
                                    <label class="form-check-label" for="remember">Ingat saya</label>
                                </div>
                                <a href="{{ route('password.request') }}" class="text-decoration-none">Lupa password?</a>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </button>

                            <p class="text-muted text-center mt-4 mb-0">
                                Belum punya akun?
                                <a href="{{ route('auth.register.show') }}" class="text-decoration-none fw-semibold">Daftar sekarang</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
