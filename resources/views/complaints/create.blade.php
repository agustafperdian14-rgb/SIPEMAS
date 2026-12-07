@extends('layouts.app')

@section('title', 'Buat Aduan Baru - SIPEMAS')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Form Kirim Aduan</h4>
                <a href="{{ route('complaints.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>

            <form action="{{ route('complaints.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="category_id" class="form-label">Kategori Aduan <span class="text-danger">*</span></label>
                    <select name="category_id" id="category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Judul Aduan <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" placeholder="Contoh: Lampu Jalan RT 02 Mati" required maxlength="150">
                </div>

                <div class="mb-3">
                    <label for="location" class="form-label">Lokasi Kejadian (Dusun / RT / RW)</label>
                    <input type="text" name="location" id="location" class="form-control" value="{{ old('location') }}" placeholder="Contoh: Dusun Sukamaju RT 02 / RW 01" maxlength="150">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Isi / Kronologi Aduan <span class="text-danger">*</span></label>
                    <textarea name="description" id="description" rows="5" class="form-control" placeholder="Jelaskan keluhan Anda secara jelas dan rinci..." required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="attachment" class="form-label">Lampiran Bukti (Opsional)</label>
                    <input type="file" name="attachment" id="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                    <div class="form-text">Format yang didukung: JPG, PNG, atau PDF (Maks. 2 MB).</div>
                </div>

                <button type="submit" class="btn btn-primary px-4 fw-semibold">
                    <i class="bi bi-send me-1"></i>Kirim Aduan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
