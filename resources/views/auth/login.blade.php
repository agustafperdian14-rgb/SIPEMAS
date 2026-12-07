@extends('layouts.app')

@section('title', 'Masuk - SIPEMAS')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card p-4">
            <h4 class="fw-bold text-center mb-1">Masuk ke SIPEMAS</h4>
            <p class="text-muted text-center small mb-4">Silakan masuk menggunakan akun Anda</p>

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                    <label for="remember" class="form-check-label small">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                </button>
            </form>

            <div class="text-center mt-3 small">
                Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai Pelapor</a>
            </div>
        </div>

        <div class="card p-3 mt-3 bg-light border">
            <div class="small fw-bold mb-1"><i class="bi bi-key me-1"></i>Akun Demo (Password: <code>password123</code>):</div>
            <ul class="small mb-0 ps-3 text-muted">
                <li><strong>Admin:</strong> <code>admin@sipemas.test</code></li>
                <li><strong>Petugas:</strong> <code>petugas@sipemas.test</code></li>
                <li><strong>Pelapor:</strong> <code>pelapor@sipemas.test</code></li>
            </ul>
        </div>
    </div>
</div>
@endsection
