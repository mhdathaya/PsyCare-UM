@extends('Layouts.frontend')

@section('content')

<!-- Header Start -->
<div class="container-fluid hero-header bg-light py-5 mb-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <!-- Form Kiri -->
            <div class="col-lg-6">
                <h1 class="display-4 mb-3 animated slideInDown">Skrining Awal Kesehatan Mental mahasiswa</h1>
                <p class="mb-4">SRQ-20: tepat <strong>20</strong> pernyataan dengan urutan 1–20 di sistem. Jawab dengan <strong>Tidak</strong> (0) atau <strong>Ya</strong> (1). Total skor = jumlah jawaban Ya.</p>
                <form action="{{ route('diagnosa.skrining') }}" method="post">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
                    @endif

                    <!-- Input Nama -->
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input placeholder="Masukkan nama" type="text" name="nama" id="nama"
                            class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required>
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
                        <input placeholder="Nomor Induk Mahasiswa" type="text" name="nim" id="nim"
                            class="form-control @error('nim') is-invalid @enderror" value="{{ old('nim') }}" maxlength="32" required>
                        @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="fakultas" class="form-label">Fakultas <span class="text-danger">*</span></label>
                        <input type="text" name="fakultas" id="fakultas" class="form-control @error('fakultas') is-invalid @enderror"
                            value="{{ old('fakultas') }}" placeholder="Nama fakultas" maxlength="160" required>
                        @error('fakultas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="prodi" class="form-label">Program studi (Prodi) <span class="text-danger">*</span></label>
                        <input type="text" name="prodi" id="prodi" class="form-control @error('prodi') is-invalid @enderror"
                            value="{{ old('prodi') }}" placeholder="Nama program studi" maxlength="160" required>
                        @error('prodi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="angkatan" class="form-label">Angkatan <span class="text-danger">*</span></label>
                        <input type="text" name="angkatan" id="angkatan" class="form-control @error('angkatan') is-invalid @enderror"
                            value="{{ old('angkatan') }}" placeholder="mis. 2024" maxlength="16" required>
                        @error('angkatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <span class="form-label d-block">Jenis kelamin <span class="text-danger">*</span></span>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror" type="radio" name="jenis_kelamin" id="jk-l" value="laki-laki" {{ old('jenis_kelamin') === 'laki-laki' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="jk-l">Laki-laki</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror" type="radio" name="jenis_kelamin" id="jk-p" value="perempuan" {{ old('jenis_kelamin') === 'perempuan' ? 'checked' : '' }}>
                            <label class="form-check-label" for="jk-p">Perempuan</label>
                        </div>
                        @error('jenis_kelamin')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <!-- Input umur -->
                    <div class="mb-3">
                        <label for="umur" class="form-label">Umur <span class="text-danger">*</span></label>
                        <input placeholder="Masukkan umur" type="number" name="umur" id="umur"
                            class="form-control @error('umur') is-invalid @enderror" value="{{ old('umur') }}" min="1" max="120" required>
                        @error('umur')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <!-- Input Gejala -->
                    @foreach($gejala as $g)
                        <div class="mb-3">
                            <label for="gejala-{{ $g->kode }}" class="form-label">
                                @if(!empty($g->kategori))
                                    <span class="badge bg-secondary bg-opacity-25 text-dark me-1">{{ $g->kategori }}</span>
                                @endif
                                <span class="text-muted small">{{ $g->kode }}</span> —
                                {{ $g->nama }}
                            </label>
                            @php $gj = (string) old('gejala.'.$g->kode, '0'); @endphp
                            <select name="gejala[{{ $g->kode }}]" id="gejala-{{ $g->kode }}" class="form-select" required>
                                <option value="0" @selected($gj === '0')>Tidak (0)</option>
                                <option value="1" @selected($gj === '1')>Ya (1)</option>
                            </select>
                        </div>
                    @endforeach

                    <button type="submit" class="btn btn-primary">
                        Kirim skrining SRQ-20
                    </button>
                </form>
            </div>

            <!-- Gambar Kanan -->
            <div class="col-lg-6 animated fadeIn text-center">
                <img class="img-fluid animated pulse infinite" style="animation-duration: 3s;"
                    src="{{asset('static')}}/img/cari.png" alt="Ilustrasi skrining mental">
            </div>
        </div>
    </div>
</div>
<!-- Header End -->

@endsection
