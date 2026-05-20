@extends('admin.layout')

@section('title', 'Tambah Pertanyaan SRQ')

@section('content')
    <form method="post" action="{{ route('admin.srq-pertanyaan.store') }}" class="admin-form-card admin-card p-3 p-md-4">
        @csrf
        <div class="mb-3">
            <label class="form-label">Kode <span class="text-danger">*</span></label>
            <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode') }}" required placeholder="mis. SRQ01">
            @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control @error('kategori') is-invalid @enderror" value="{{ old('kategori') }}" maxlength="120" placeholder="mis. Gejala somatik, Depresi, Kecemasan">
            @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Opsional. Membantu pengelompokan di laporan / tampilan.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Pertanyaan <span class="text-danger">*</span></label>
            <textarea name="nama" rows="3" class="form-control @error('nama') is-invalid @enderror" required placeholder="Teks pernyataan SRQ">{{ old('nama') }}</textarea>
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row">
            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">No. urut SRQ</label>
                <input type="number" name="urutan_srq" class="form-control" value="{{ old('urutan_srq') }}" min="1" max="20" placeholder="1–20">
            </div>
            <div class="col-12 col-md-6 mb-3 d-flex align-items-end">
                <div class="form-check">
                    <input type="hidden" name="aktif" value="0">
                    <input class="form-check-input" type="checkbox" name="aktif" value="1" id="aktif" @if(old('aktif', '1') == '1') checked @endif>
                    <label class="form-check-label" for="aktif">Aktif dipakai skrining</label>
                </div>
            </div>
        </div>
        <div class="d-flex flex-column flex-sm-row gap-2 mt-2">
            <button class="btn btn-admin-primary" type="submit">Simpan</button>
            <a href="{{ route('admin.srq-pertanyaan.index') }}" class="btn btn-link">Batal</a>
        </div>
    </form>
@endsection
