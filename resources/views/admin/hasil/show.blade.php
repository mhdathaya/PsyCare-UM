@extends('admin.layout')

@section('title', 'Detail Hasil Skrining')

@section('content')
    <div class="admin-card p-3 p-md-4">
        <div class="row g-2 g-md-3 mb-3">
            <div class="col-12 col-sm-6">
                <p class="mb-1"><strong>Nama:</strong> {{ $item->nama }}</p>
                <p class="mb-1"><strong>Umur:</strong> {{ $item->umur }}</p>
            </div>
            @if($item->nim || $item->fakultas || $item->prodi || $item->angkatan || $item->jenis_kelamin)
                <div class="col-12 col-sm-6">
                    <p class="mb-1"><strong>NIM:</strong> {{ $item->nim ?? '—' }}</p>
                    <p class="mb-1"><strong>Fakultas:</strong> {{ $item->fakultas ?? '—' }}</p>
                    <p class="mb-1"><strong>Prodi:</strong> {{ $item->prodi ?? '—' }}</p>
                    <p class="mb-1"><strong>Angkatan:</strong> {{ $item->angkatan ?? '—' }}</p>
                    <p class="mb-0"><strong>Jenis kelamin:</strong>
                        @if($item->jenis_kelamin === 'perempuan') Perempuan
                        @elseif($item->jenis_kelamin === 'laki-laki') Laki-laki
                        @else — @endif
                    </p>
                </div>
            @endif
        </div>
        @if($item->mahasiswa)
            <p class="small text-muted mb-2">Terkait mahasiswa (opsional): {{ $item->mahasiswa->nim }} — {{ $item->mahasiswa->nama }}</p>
        @endif
        <p class="text-muted small mb-0">ID #{{ $item->id }} · {{ $item->created_at }}</p>
        <hr>
        @if($item->srq_total !== null)
            <p><strong>Skor SRQ:</strong> {{ $item->srq_total }} @if($item->srq_detail) / {{ count($item->srq_detail) }} item @endif</p>
            <p><strong>Kategori (total skor):</strong> {{ \App\Services\Srq20Scoring::kategoriGangguan((int) $item->srq_total) }}</p>
            <p><strong>Skor ≥ 6 (butuh perhatian):</strong> {{ $item->srq_positif ? 'Ya' : 'Tidak' }}</p>
            @if($item->kesimpulan)
                <p class="mb-2"><strong>Kesimpulan:</strong> {{ $item->kesimpulan }}</p>
            @endif
        @else
            <p class="text-muted">Data lama (sebelum SRQ). Lihat JSON jawaban di bawah.</p>
        @endif
        <hr>
        <p class="small text-muted mb-1">Jawaban (JSON)</p>
        <pre class="small bg-light p-2 rounded admin-pre mb-3">{{ $item->bobot_user }}</pre>
        <a href="{{ route('admin.hasil-skrining.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
@endsection
