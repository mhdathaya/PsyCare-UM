@php
    $item = $item ?? null;
    $jenis = old('jenis', $item->jenis ?? \App\Models\CopingStrategy::JENIS_ARTIKEL);
@endphp

<div class="mb-3">
    <label class="form-label">Jenis materi <span class="text-danger">*</span></label>
    <select name="jenis" id="jenis-coping" class="form-select @error('jenis') is-invalid @enderror" required>
        @foreach($jenisOptions as $value => $label)
            <option value="{{ $value }}" @selected($jenis === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Kategori hasil SRQ (sasaran) <span class="text-danger">*</span></label>
    <select name="target_kategori" class="form-select @error('target_kategori') is-invalid @enderror" required>
        @foreach($kategoriTargetOptions as $value => $label)
            <option value="{{ $value }}" @selected(old('target_kategori', $item->target_kategori ?? '') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('target_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">Materi ini hanya muncul di halaman hasil pengguna yang kategori skornya sesuai pilihan ini.</div>
</div>

<div class="mb-3">
    <label class="form-label">Judul <span class="text-danger">*</span></label>
    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
        value="{{ old('nama', $item->nama ?? '') }}" required maxlength="255">
    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Ringkasan / deskripsi singkat</label>
    <textarea name="deskripsi" rows="2" class="form-control @error('deskripsi') is-invalid @enderror" maxlength="2000">{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>
    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div id="field-artikel" class="coping-field mb-3">
    <label class="form-label">Isi artikel / blog <span class="text-danger">*</span></label>
    <textarea name="isi" rows="12" class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $item->isi ?? '') }}</textarea>
    @error('isi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">Teks edukasi lengkap (boleh paragraf biasa).</div>
</div>

<div id="field-video" class="coping-field mb-3 d-none">
    <label class="form-label">URL video tutorial <span class="text-danger">*</span></label>
    <input type="url" name="url_video" class="form-control @error('url_video') is-invalid @enderror"
        value="{{ old('url_video', $item->url_video ?? '') }}" placeholder="https://www.youtube.com/watch?v=...">
    @error('url_video')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">Link YouTube (watch atau youtu.be).</div>
</div>

<div id="field-gambar" class="coping-field mb-3 d-none">
    <label class="form-label">Gambar edukasi @if(!$item?->gambar_path)<span class="text-danger">*</span>@endif</label>
    @if($item?->gambar_path)
        <div class="mb-2">
            <img src="{{ $item->gambarUrl() }}" alt="" class="img-fluid rounded border" style="max-height:200px">
            <p class="small text-muted mb-0">Gambar saat ini. Unggah file baru untuk mengganti.</p>
        </div>
    @endif
    <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control @error('gambar') is-invalid @enderror">
    @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">JPG, PNG, WebP, GIF — maks. 5 MB.</div>
</div>

<div class="row">
    <div class="col-12 col-md-6 mb-3">
        <label class="form-label">Urutan tampil</label>
        <input type="number" name="urutan" class="form-control" value="{{ old('urutan', $item->urutan ?? 0) }}" min="0">
    </div>
    <div class="col-12 col-md-6 mb-3 d-flex align-items-end">
        <div class="form-check">
            <input type="hidden" name="is_published" value="0">
            <input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published"
                @checked(old('is_published', $item->is_published ?? false))>
            <label class="form-check-label" for="is_published">Terbitkan (tampil di hasil skrining bila kategori cocok)</label>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const select = document.getElementById('jenis-coping');
    const fields = {
        artikel: document.getElementById('field-artikel'),
        video: document.getElementById('field-video'),
        gambar: document.getElementById('field-gambar'),
    };
    function toggle() {
        const v = select.value;
        Object.keys(fields).forEach(function (k) {
            if (!fields[k]) return;
            fields[k].classList.toggle('d-none', k !== v);
        });
    }
    select.addEventListener('change', toggle);
    toggle();
})();
</script>
@endpush
