@extends('admin.layout')

@section('title', 'Tambah Mahasiswa')

@section('content')
    <form method="post" action="{{ route('admin.mahasiswas.store') }}" class="bg-white p-4 rounded shadow-sm" style="max-width:640px">
        @csrf
        <div class="mb-3">
            <label class="form-label">NIM <span class="text-danger">*</span></label>
            <input type="text" name="nim" class="form-control @error('nim') is-invalid @enderror" value="{{ old('nim') }}" required>
            @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Nama <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required>
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Prodi</label>
            <input type="text" name="prodi" class="form-control" value="{{ old('prodi') }}">
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Angkatan</label>
                <input type="text" name="angkatan" class="form-control" value="{{ old('angkatan') }}" placeholder="2024">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}">
        </div>
        <button class="btn btn-primary" type="submit" style="background-color:#d63384;border-color:#d63384;">Simpan</button>
        <a href="{{ route('admin.mahasiswas.index') }}" class="btn btn-link">Batal</a>
    </form>
@endsection
