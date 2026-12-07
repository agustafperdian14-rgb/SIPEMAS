@extends('layouts.app')

@section('title', 'Cek Status Tiket - SIPEMAS')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4 mb-4">
            <h4 class="fw-bold mb-3"><i class="bi bi-ticket-perforated me-2 text-primary"></i>Cek Status Tiket Aduan</h4>
            <form action="{{ route('complaints.track') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="ticket_code" class="form-control" value="{{ $ticketCode }}" placeholder="Contoh: ADU-{{ date('Ymd') }}-0001" required>
                    <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i>Cari Tiket</button>
                </div>
            </form>
        </div>

        @if($ticketCode !== '')
            @if($complaint)
                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="text-muted small">Nomor Tiket: <strong>{{ $complaint->ticket_code }}</strong></span>
                            <h5 class="fw-bold mt-1 mb-0">{{ $complaint->title }}</h5>
                        </div>
                        <span class="badge bg-{{ $complaint->statusBadgeClass() }} fs-6">{{ $complaint->statusLabel() }}</span>
                    </div>
                    <p class="text-muted small mb-3">
                        Kategori: <strong>{{ $complaint->category->name }}</strong> &bull;
                        Dikirim pada: {{ $complaint->created_at->format('d M Y, H:i') }}
                    </p>
                    <div class="p-3 bg-light rounded mb-4">
                        {{ $complaint->description }}
                    </div>

                    <h6 class="fw-bold mb-3">Riwayat Tanggapan Petugas</h6>
                    @forelse($complaint->responses as $response)
                        <div class="border-start border-3 border-primary ps-3 mb-3">
                            <div class="small text-muted mb-1">
                                {{ $response->created_at->format('d M Y, H:i') }}
                                @if($response->status_after)
                                    &bull; Status menjadi: <span class="fw-semibold text-uppercase">{{ $response->status_after }}</span>
                                @endif
                            </div>
                            <p class="mb-0">{{ $response->message }}</p>
                        </div>
                    @empty
                        <p class="text-muted fst-italic mb-0">Belum ada tanggapan dari petugas.</p>
                    @endforelse
                </div>
            @else
                <div class="alert alert-warning">
                    <i class="bi bi-info-circle me-2"></i>Tiket dengan nomor <strong>{{ $ticketCode }}</strong> tidak ditemukan.
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
