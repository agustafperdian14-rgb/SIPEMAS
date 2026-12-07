@extends('layouts.app')

@section('title', 'Daftar Pelapor - SIPEMAS')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-6">
        <div class="card p-4">
            <h4 class="fw-bold text-center mb-1">Registrasi Akun Pelapor</h4>
            <p class="text-muted text-center small mb-4">Daftar untuk mengirim dan memantau aduan Anda</p>

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="identity_number" class="form-label">NIK (Nomor Induk Kependudukan)</label>
                        <input type="text" name="identity_number" id="identity_number" class="form-control" value="{{ old('identity_number') }}" placeholder="16 digit NIK">
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">No. WhatsApp / HP</label>
                        <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="password" class="form-control" required minlength="8">
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required minlength="8">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-person-check me-1"></i>Daftar Sekarang
                </button>
            </form>

            <div class="text-center mt-3 small">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>
@endsection
