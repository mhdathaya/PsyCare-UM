@extends('admin.layout')

@section('title', 'Pengaturan')

@section('content')
    <form method="post" action="{{ route('admin.pengaturan.update') }}" class="admin-form-card admin-card p-3 p-md-4">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama aplikasi</label>
            <input type="text" name="app_name" class="form-control" value="{{ old('app_name', $settings['app_name'] ?? '') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Tagline</label>
            <input type="text" name="app_tagline" class="form-control" value="{{ old('app_tagline', $settings['app_tagline'] ?? '') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Email kontak</label>
            <input type="email" name="kontak_email" class="form-control" value="{{ old('kontak_email', $settings['kontak_email'] ?? '') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">WhatsApp kontak</label>
            <input type="text" name="kontak_whatsapp" class="form-control" value="{{ old('kontak_whatsapp', $settings['kontak_whatsapp'] ?? '') }}" placeholder="628...">
        </div>
        <div class="mb-3">
            <label class="form-label">Ambang skor SRQ-20 (skrining positif)</label>
            <input type="number" name="srq_ambang_batas" class="form-control" min="1" max="20" value="{{ old('srq_ambang_batas', $settings['srq_ambang_batas'] ?? '8') }}">
            <div class="form-text">Umumnya dipakai nilai 8. Skor total ≥ ambang dianggap perlu tindak lanjut.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Catatan edukasi (footer / disclaimer)</label>
            <textarea name="catatan_edukasi" rows="4" class="form-control">{{ old('catatan_edukasi', $settings['catatan_edukasi'] ?? '') }}</textarea>
        </div>
        <div class="d-grid d-sm-block gap-2">
            <button class="btn btn-admin-primary" type="submit">Simpan pengaturan</button>
        </div>
    </form>
@endsection
