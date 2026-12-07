@extends('layouts.app')

@section('title', 'Detail Aduan - SIPEMAS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('complaints.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
    </a>
    @if(auth()->user()->isAdmin() || ($complaint->user_id === auth()->id() && $complaint->status === 'menunggu'))
        <div class="d-flex gap-2">
            <a href="{{ route('complaints.edit', $complaint) }}" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil me-1"></i>Edit Aduan
            </a>
            <form action="{{ route('complaints.destroy', $complaint) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus aduan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="bi bi-trash me-1"></i>Hapus Aduan
                </button>
            </form>
        </div>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-muted small">Nomor Tiket: <strong>{{ $complaint->ticket_code }}</strong></span>
                    <h4 class="fw-bold mt-1 mb-0">{{ $complaint->title }}</h4>
                </div>
                <span class="badge bg-{{ $complaint->statusBadgeClass() }} fs-6">{{ $complaint->statusLabel() }}</span>
            </div>

            <div class="row g-2 small text-muted my-3 border-top border-bottom py-2">
                <div class="col-sm-6">
                    <i class="bi bi-person me-1"></i>Pelapor: <strong>{{ $complaint->user->name }}</strong>
                    @if($complaint->user->identity_number)
                        ({{ $complaint->user->identity_number }})
                    @endif
                </div>
                <div class="col-sm-6">
                    <i class="bi bi-tag me-1"></i>Kategori: <strong>{{ $complaint->category->name }}</strong>
                </div>
                <div class="col-sm-6">
                    <i class="bi bi-calendar me-1"></i>Dikirim: {{ $complaint->created_at->format('d M Y, H:i') }}
                </div>
                <div class="col-sm-6">
                    <i class="bi bi-geo-alt me-1"></i>Lokasi: {{ $complaint->location ?? '-' }}
                </div>
            </div>

            <h6 class="fw-bold">Deskripsi Aduan</h6>
            <p class="mb-3" style="white-space: pre-line;">{{ $complaint->description }}</p>

            @if($complaint->attachment)
                <h6 class="fw-bold">Lampiran Bukti</h6>
                @php
                    $ext = strtolower(pathinfo($complaint->attachment, PATHINFO_EXTENSION));
                @endphp
                @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                    <a href="{{ asset('storage/' . $complaint->attachment) }}" target="_blank">
                        <img src="{{ asset('storage/' . $complaint->attachment) }}" alt="Lampiran Aduan" class="img-fluid rounded border" style="max-height: 320px;">
                    </a>
                @else
                    <a href="{{ asset('storage/' . $complaint->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Unduh / Lihat Lampiran ({{ strtoupper($ext) }})
                    </a>
                @endif
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        @if(auth()->user()->isStaff())
            <div class="card p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-chat-left-text me-2 text-primary"></i>Beri Tanggapan &amp; Ubah Status</h5>
                <form action="{{ route('complaints.responses.store', $complaint) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="status" class="form-label">Status Tiket</label>
                        <select name="status" id="status" class="form-select" required>
                            @foreach(\App\Models\Complaint::STATUSES as $key => $label)
                                <option value="{{ $key }}" @selected(old('status', $complaint->status) === $key)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Tanggapan Petugas</label>
                        <textarea name="message" id="message" rows="4" class="form-control" placeholder="Tulis tindak lanjut atau tanggapan untuk pelapor..." required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">
                        <i class="bi bi-check2-square me-1"></i>Simpan Tanggapan
                    </button>
                </form>
            </div>
        @endif

        <div class="card p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Tanggapan</h5>
            @forelse($complaint->responses as $response)
                <div class="border-start border-3 border-primary ps-3 mb-3">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <strong>{{ $response->user->name }} ({{ ucfirst($response->user->role) }})</strong>
                        <span>{{ $response->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    @if($response->status_after)
                        <div class="mb-1">
                            <span class="badge bg-secondary-subtle text-dark">Status: {{ ucfirst($response->status_after) }}</span>
                        </div>
                    @endif
                    <p class="mb-0 small">{{ $response->message }}</p>
                </div>
            @empty
                <p class="text-muted fst-italic small mb-0">Belum ada tanggapan dari admin/petugas.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
