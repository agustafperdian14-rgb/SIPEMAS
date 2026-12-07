@extends('layouts.app')

@section('title', 'Rekap Laporan Aduan - SIPEMAS')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-0">Rekap Laporan Aduan</h3>
        <p class="text-muted small mb-0">Filter berdasarkan periode, kategori, atau status lalu ekspor ke PDF</p>
    </div>
    <a href="{{ route('reports.pdf', request()->query()) }}" class="btn btn-danger">
        <i class="bi bi-file-earmark-pdf me-1"></i>Cetak / Download PDF
    </a>
</div>

<div class="card p-3 mb-4">
    <form action="{{ route('reports.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $filters['start_date'] }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $filters['end_date'] }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Kategori</label>
            <select name="category_id" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected($filters['category_id'] == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach(\App\Models\Complaint::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected($filters['status'] === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-primary w-100">Terapkan</button>
            <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="row g-3 mb-4 text-center">
    <div class="col"><div class="card p-2"><small class="text-muted">Total</small><div class="fs-4 fw-bold">{{ $summary['total'] }}</div></div></div>
    <div class="col"><div class="card p-2"><small class="text-muted">Menunggu</small><div class="fs-4 fw-bold text-warning">{{ $summary['menunggu'] }}</div></div></div>
    <div class="col"><div class="card p-2"><small class="text-muted">Diproses</small><div class="fs-4 fw-bold text-info">{{ $summary['diproses'] }}</div></div></div>
    <div class="col"><div class="card p-2"><small class="text-muted">Selesai</small><div class="fs-4 fw-bold text-success">{{ $summary['selesai'] }}</div></div></div>
    <div class="col"><div class="card p-2"><small class="text-muted">Ditolak</small><div class="fs-4 fw-bold text-danger">{{ $summary['ditolak'] }}</div></div></div>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>No. Tiket</th>
                    <th>Tanggal</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Judul Aduan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($complaints as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><code>{{ $item->ticket_code }}</code></td>
                        <td class="small">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->category->name }}</td>
                        <td>{{ $item->title }}</td>
                        <td><span class="badge bg-{{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada data aduan sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
