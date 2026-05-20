@extends('admin.layout')

@section('title', 'Edit Pertanyaan SRQ')

@section('content')
    <form method="post" action="{{ route('admin.srq-pertanyaan.update', $gejala) }}" class="admin-form-card admin-card p-3 p-md-4">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Kode <span class="text-danger">*</span></label>
            <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode', $gejala->kode) }}" required>
            @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control @error('kategori') is-invalid @enderror" value="{{ old('kategori', $gejala->kategori) }}" maxlength="120" placeholder="mis. Gejala somatik">
            @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Pertanyaan <span class="text-danger">*</span></label>
            <textarea name="nama" rows="3" class="form-control @error('nama') is-invalid @enderror" required>{{ old('nama', $gejala->nama) }}</textarea>
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row">
            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">No. urut SRQ</label>
                <input type="number" name="urutan_srq" class="form-control" value="{{ old('urutan_srq', $gejala->urutan_srq) }}" min="1" max="20">
            </div>
            <div class="col-12 col-md-6 mb-3 d-flex align-items-end">
                <div class="form-check">
                    <input type="hidden" name="aktif" value="0">
                    <input class="form-check-input" type="checkbox" name="aktif" value="1" id="aktif" {{ old('aktif', isset($gejala->aktif) && $gejala->aktif ? '1' : '') ? 'checked' : '' }}>
                    <label class="form-check-label" for="aktif">Aktif</label>
                </div>
            </div>
        </div>
        <div class="d-flex flex-column flex-sm-row gap-2 mt-2">
            <button class="btn btn-admin-primary" type="submit">Perbarui</button>
            <a href="{{ route('admin.srq-pertanyaan.index') }}" class="btn btn-link">Batal</a>
        </div>
    </form>
@endsection
