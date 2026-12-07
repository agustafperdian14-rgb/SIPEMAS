@extends('layouts.app')

@section('title', 'Beranda - SIPEMAS')

@section('content')
<div class="row align-items-center py-5 g-4">
    <div class="col-lg-7">
        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3">
            <i class="bi bi-shield-check me-1"></i>Layanan Pengaduan Masyarakat Desa
        </span>
        <h1 class="display-5 fw-bold mb-3">Sampaikan Aspirasi &amp; Aduan Warga Desa Secara Cepat dan Transparan</h1>
        <p class="lead text-muted mb-4">
            SIPEMAS DESA memudahkan warga desa untuk melaporkan kerusakan jalan, lampu penerangan, saluran irigasi, kebersihan lingkungan, maupun pelayanan administrasi desa lengkap dengan bukti foto dan pelacakan status tiket.
        </p>
        <div class="d-flex flex-wrap gap-2">
            @auth
                <a href="{{ route('complaints.create') }}" class="btn btn-primary btn-lg px-4">
                    <i class="bi bi-plus-circle me-2"></i>Buat Aduan Sekarang
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-lg px-4">Buka Dashboard</a>
            @else
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">
                    <i class="bi bi-person-plus me-2"></i>Daftar &amp; Kirim Aduan
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4">Masuk Akun</a>
            @endauth
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-search me-2 text-primary"></i>Lacak Status Tiket Aduan</h5>
            <p class="text-muted small mb-3">Masukkan nomor tiket (contoh: <code>ADU-{{ date('Ymd') }}-0001</code>) untuk melihat perkembangan aduan Anda.</p>
            <form action="{{ route('complaints.track') }}" method="GET">
                <div class="input-group mb-3">
                    <input type="text" name="ticket_code" class="form-control" placeholder="Masukkan Nomor Tiket..." required>
                    <button class="btn btn-primary" type="submit">Cek Status</button>
                </div>
            </form>
            <hr class="my-3">
            <div class="row text-center g-2 small text-muted">
                <div class="col-4">
                    <div class="p-2 bg-light rounded">
                        <i class="bi bi-pencil-square fs-5 text-primary d-block mb-1"></i>1. Kirim Aduan
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2 bg-light rounded">
                        <i class="bi bi-gear fs-5 text-info d-block mb-1"></i>2. Diproses
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2 bg-light rounded">
                        <i class="bi bi-check2-circle fs-5 text-success d-block mb-1"></i>3. Selesai
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
