@extends('Layouts.frontend')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h3 mb-4 text-primary">Hasil skrining SRQ-20</h1>

                    <p class="text-muted small mb-3">20 pertanyaan · jawaban <strong>Ya</strong> atau <strong>Tidak</strong> · skor: Ya = 1, Tidak = 0.</p>

                    <table class="table table-bordered mb-4">
                        <tbody>
                            <tr><th class="w-25">Nama</th><td>{{ $nama }}</td></tr>
                            <tr><th>NIM</th><td>{{ $nim }}</td></tr>
                            <tr><th>Fakultas</th><td>{{ $fakultas }}</td></tr>
                            <tr><th>Prodi</th><td>{{ $prodi }}</td></tr>
                            <tr><th>Angkatan</th><td>{{ $angkatan }}</td></tr>
                            <tr><th>Jenis kelamin</th><td>{{ $jenisKelamin === 'perempuan' ? 'Perempuan' : 'Laki-laki' }}</td></tr>
                            @isset($umur)
                                <tr><th>Umur</th><td>{{ $umur }}</td></tr>
                            @endisset
                            <tr><th>Total skor</th><td class="fs-4 fw-semibold">{{ $srqTotal }} <span class="text-muted fs-6">/ {{ $srqMax }}</span></td></tr>
                            <tr><th>Kategori (berdasarkan total)</th><td><span class="badge bg-primary fs-6">{{ $srqKategori }}</span></td></tr>
                            <tr><th>Butuh perhatian</th>
                                <td>
                                    @if($srqPositif)
                                        <span class="badge bg-warning text-dark">Skor ≥ 6 — disarankan evaluasi lebih lanjut bila mengganggu</span>
                                    @else
                                        <span class="badge bg-success">Skor &lt; 6 — tidak ada gangguan menurut ambang ini</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="table-responsive mb-4">
                        <table class="table table-sm table-bordered small mb-0">
                            <caption class="small text-muted">Tabel interpretasi total skor</caption>
                            <thead class="table-light"><tr><th>Total skor</th><th>Kategori</th></tr></thead>
                            <tbody>
                                <tr><td>&lt; 6</td><td>Tidak Ada Gangguan</td></tr>
                                <tr><td>6 – 10</td><td>Gangguan Ringan</td></tr>
                                <tr><td>11 – 15</td><td>Gangguan Sedang</td></tr>
                                <tr><td>&gt; 15</td><td>Gangguan Berat</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-light border">
                        <strong>Kesimpulan</strong>
                        <p class="mb-0 mt-2">{{ $kesimpulan }}</p>
                    </div>

                    @include('frontend.partials.edukasi-coping-hasil')

                    <p class="text-muted small">SRQ-20 adalah alat skrining, bukan diagnosis. Jika Anda merasa sangat tertekan atau tidak aman, segera hubungi layanan krisis atau tenaga kesehatan.</p>

                    <details class="mb-4">
                        <summary class="fw-medium cursor-pointer">Rincian jawaban per item</summary>
                        <ul class="list-group list-group-flush mt-2 small">
                            @foreach($srqOrdered as $row)
                                <li class="list-group-item d-flex justify-content-between align-items-start">
                                    <span>
                                        @if(!empty($row['kategori']))
                                            <span class="badge bg-light text-dark border me-1">{{ $row['kategori'] }}</span>
                                        @endif
                                        <span class="text-muted">{{ $row['kode'] }}</span><br>
                                        {{ $row['teks'] }}
                                    </span>
                                    <span class="text-nowrap ms-2">{{ $row['nilai'] ? 'Ya (1)' : 'Tidak (0)' }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </details>

                    <a href="{{ url('/analisis') }}" class="btn btn-primary">Isi lagi</a>
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary">Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
