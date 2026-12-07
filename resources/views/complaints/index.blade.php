@extends('layouts.app')

@section('title', 'Daftar Aduan - SIPEMAS')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-0">Daftar Aduan</h3>
        <p class="text-muted small mb-0">Kelola dan pantau status pengaduan</p>
    </div>
    <a href="{{ route('complaints.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Kirim Aduan
    </a>
</div>

<div class="card p-3 mb-4">
    <form action="{{ route('complaints.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small text-muted mb-1">Cari Tiket / Judul / Lokasi</label>
            <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Kata kunci...">
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Kategori</label>
            <select name="category_id" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach(\App\Models\Complaint::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
            <a href="{{ route('complaints.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Tiket</th>
                    <th>Judul</th>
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
                @forelse($complaints as $complaint)
                    <tr>
                        <td><code>{{ $complaint->ticket_code }}</code></td>
                        <td>
                            <div class="fw-semibold">{{ $complaint->title }}</div>
                            @if($complaint->location)
                                <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $complaint->location }}</small>
                            @endif
                        </td>
                        <td>{{ $complaint->category->name }}</td>
                        @if(auth()->user()->isStaff())
                            <td>{{ $complaint->user->name }}</td>
                        @endif
                        <td>
                            <span class="badge bg-{{ $complaint->statusBadgeClass() }}">{{ $complaint->statusLabel() }}</span>
                        </td>
                        <td class="small text-muted">{{ $complaint->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('complaints.show', $complaint) }}" class="btn btn-sm btn-outline-primary" title="Lihat Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->isAdmin() || ($complaint->user_id === auth()->id() && $complaint->status === 'menunggu'))
                                <a href="{{ route('complaints.edit', $complaint) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('complaints.destroy', $complaint) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus aduan ini?')">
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
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada aduan yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $complaints->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
