@extends('layouts.app')

@section('title', 'Edit Aduan - SIPEMAS')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0"><i class="bi bi-pencil me-2 text-warning"></i>Edit Aduan ({{ $complaint->ticket_code }})</h4>
                <a href="{{ route('complaints.show', $complaint) }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>

            <form action="{{ route('complaints.update', $complaint) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="category_id" class="form-label">Kategori Aduan <span class="text-danger">*</span></label>
                    <select name="category_id" id="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $complaint->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Judul Aduan <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $complaint->title) }}" required maxlength="150">
                </div>

                <div class="mb-3">
                    <label for="location" class="form-label">Lokasi Kejadian</label>
                    <input type="text" name="location" id="location" class="form-control" value="{{ old('location', $complaint->location) }}" maxlength="150">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Isi / Kronologi Aduan <span class="text-danger">*</span></label>
                    <textarea name="description" id="description" rows="5" class="form-control" required>{{ old('description', $complaint->description) }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="attachment" class="form-label">Ganti Lampiran (Opsional)</label>
                    <input type="file" name="attachment" id="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                    @if($complaint->attachment)
                        <div class="form-text">
                            Lampiran saat ini: <a href="{{ asset('storage/' . $complaint->attachment) }}" target="_blank">Lihat Lampiran</a>
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-warning px-4 fw-semibold">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
