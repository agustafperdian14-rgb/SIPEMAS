@extends('layouts.app')

@section('title', 'Dashboard - SIPEMAS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard</h3>
        <p class="text-muted small mb-0">
            Ringkasan data pengaduan {{ auth()->user()->isPelapor() ? 'Anda' : 'keseluruhan sistem' }}
        </p>
    </div>
    <a href="{{ route('complaints.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Buat Aduan Baru
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3 border-start border-4 border-primary">
            <div class="text-muted small">Total Aduan</div>
            <div class="fs-2 fw-bold text-primary">{{ $stats['total'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3 border-start border-4 border-warning">
            <div class="text-muted small">Menunggu</div>
            <div class="fs-2 fw-bold text-warning">{{ $stats['menunggu'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3 border-start border-4 border-info">
            <div class="text-muted small">Diproses</div>
            <div class="fs-2 fw-bold text-info">{{ $stats['diproses'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3 border-start border-4 border-success">
            <div class="text-muted small">Selesai</div>
            <div class="fs-2 fw-bold text-success">{{ $stats['selesai'] }}</div>
        </div>
    </div>
</div>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Aduan Terbaru</h5>
        <a href="{{ route('complaints.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Tiket</th>
                    <th>Judul Aduan</th>
                    <th>Kategori</th>
                    @if(auth()->user()->isStaff())
                        <th>Pelapor</th>
                    @endif
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentComplaints as $item)
                    <tr>
                        <td><code>{{ $item->ticket_code }}</code></td>
                        <td class="fw-semibold">{{ $item->title }}</td>
                        <td>{{ $item->category->name }}</td>
                        @if(auth()->user()->isStaff())
                            <td>{{ $item->user->name }}</td>
                        @endif
                        <td>
                            <span class="badge bg-{{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span>
                        </td>
                        <td class="small text-muted">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('complaints.show', $item) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            @if(auth()->user()->isAdmin() || ($item->user_id === auth()->id() && $item->status === 'menunggu'))
                                <form action="{{ route('complaints.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus aduan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data aduan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
