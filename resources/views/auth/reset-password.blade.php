@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<section class="auth-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0">
                    <div class="card-body p-4 p-lg-5">
                        <span class="auth-icon mb-3"><i class="bi bi-shield-lock fs-4"></i></span>
                        <h3 class="fw-bold">Reset Password</h3>
                        <p class="text-muted">Buat password baru untuk mengamankan akses dashboard gym.</p>
                        <form method="post" action="{{ route('password.update') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">
                            <label class="form-label">Email</label>
                            <div class="position-relative mb-3">
                                <i class="bi bi-envelope position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                                <input type="email" name="email" class="form-control ps-5" value="{{ old('email', $email) }}" required>
                            </div>
                            <label class="form-label">Password Baru</label>
                            <div class="position-relative mb-3">
                                <i class="bi bi-lock position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                                <input type="password" name="password" class="form-control ps-5" required>
                            </div>
                            <label class="form-label">Konfirmasi Password</label>
                            <div class="position-relative mb-3">
                                <i class="bi bi-shield-check position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                                <input type="password" name="password_confirmation" class="form-control ps-5" required>
                            </div>
                            <button class="btn btn-success w-100 py-3">Simpan Password Baru</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
