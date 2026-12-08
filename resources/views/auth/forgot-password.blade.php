@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')
<section class="auth-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0">
                    <div class="card-body p-4 p-lg-5">
                        <span class="auth-icon mb-3"><i class="bi bi-key fs-4"></i></span>
                        <h3 class="fw-bold">Lupa Password</h3>
                        <p class="text-muted">Masukkan email akun. Pada mode demo, sistem langsung membuat link reset tanpa kirim email.</p>
                        <form method="post" action="{{ route('password.email') }}">
                            @csrf
                            <label class="form-label">Email</label>
                            <div class="position-relative mb-3">
                                <i class="bi bi-envelope position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                                <input type="email" name="email" class="form-control ps-5" value="{{ old('email') }}" placeholder="nama@email.com" required>
                            </div>
                            <button class="btn btn-primary w-100 py-3">Buat Link Reset</button>
                            <a href="{{ route('login') }}" class="btn btn-outline-success w-100 mt-2">Kembali Login</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
