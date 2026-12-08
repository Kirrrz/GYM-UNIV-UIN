@extends('layouts.app')

@section('title', 'Register - SMH Gym Center')

@section('content')
<section class="auth-shell">
    <div class="container">
        <div class="card auth-card border-0">
            <div class="row g-0">
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="auth-visual h-100 p-5 d-flex flex-column justify-content-between">
                        <span class="auth-chip"><i class="bi bi-stars text-warning"></i> Start Strong</span>
                        <div>
                            <h1 class="fw-bold mb-3">Buat akun, mulai perjalanan fitness kampus.</h1>
                            <p class="mb-0 text-white-50">Akses membership, pembayaran, BMI, story, dan layanan gym dengan tampilan modern.</p>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="auth-chip">Clean UI</span>
                            <span class="auth-chip">Easy Payment</span>
                            <span class="auth-chip">Gym Data</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="auth-form-panel">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <span class="auth-icon"><i class="bi bi-person-plus fs-4"></i></span>
                            <div>
                                <h3 class="fw-bold mb-1">Registrasi Akun</h3>
                                <p class="text-muted mb-0">Daftar untuk masuk ke ekosistem SMH Gym Center.</p>
                            </div>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Gagal Registrasi.</strong>
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('auth.register') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <div class="position-relative">
                                    <i class="bi bi-person position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                                    <input type="text" class="form-control ps-5 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required>
                                </div>
                                @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <div class="position-relative">
                                    <i class="bi bi-envelope position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                                    <input type="email" class="form-control ps-5 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                                </div>
                                @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="position-relative">
                                        <i class="bi bi-lock position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                                        <input type="password" class="form-control ps-5 @error('password') is-invalid @enderror" id="password" name="password" placeholder="Min 6 karakter" required>
                                    </div>
                                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                    <div class="position-relative">
                                        <i class="bi bi-shield-check position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                                        <input type="password" class="form-control ps-5" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-3 mt-4">
                                <i class="bi bi-check-circle"></i> Buat Akun
                            </button>

                            <p class="text-muted text-center mt-4 mb-0">
                                Sudah punya akun?
                                <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Login di sini</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
