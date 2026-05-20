@extends('admin.layout')

@section('title', 'Laporan')

@section('content')
    <p class="text-muted small">Filter berdasarkan tanggal rekaman hasil skrining, lalu unduh CSV.</p>
    <form method="get" class="row g-2 align-items-end mb-4">
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <label class="form-label small">Dari tanggal</label>
            <input type="date" name="dari" class="form-control" value="{{ $from }}">
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <label class="form-label small">Sampai tanggal</label>
            <input type="date" name="sampai" class="form-control" value="{{ $to }}">
        </div>
        <div class="col-12 col-lg-6">
            <div class="d-flex flex-column flex-sm-row flex-wrap gap-2">
                <button type="submit" class="btn btn-outline-primary">Tampilkan</button>
                <a href="{{ route('admin.laporan.export', request()->only(['dari','sampai'])) }}" class="btn btn-success">Unduh CSV</a>
            </div>
        </div>
    </form>
    <p class="small text-muted">Total baris sesuai filter: <strong>{{ $total }}</strong></p>
    <div class="admin-table-wrap admin-card">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light"><tr><th>ID</th><th>Waktu</th><th>Nama</th><th>NIM</th><th>Fakultas</th><th>Prodi</th><th>Angkatan</th><th>JK</th><th>Umur</th><th>SRQ</th><th>Kategori</th></tr></thead>
            <tbody>
                @foreach($items as $h)
                    <tr>
                        <td>{{ $h->id }}</td>
                        <td class="text-nowrap">{{ $h->created_at?->format('Y-m-d H:i') }}</td>
                        <td>{{ $h->nama }}</td>
                        <td>{{ $h->nim ?? $h->mahasiswa?->nim ?? '—' }}</td>
                        <td>{{ $h->fakultas ?? '—' }}</td>
                        <td>{{ $h->prodi ?? '—' }}</td>
                        <td>{{ $h->angkatan ?? '—' }}</td>
                        <td>@if($h->jenis_kelamin === 'perempuan')P @elseif($h->jenis_kelamin === 'laki-laki')L @else — @endif</td>
                        <td>{{ $h->umur }}</td>
                        <td>{{ $h->srq_total ?? '—' }}</td>
                        <td>@if($h->srq_total !== null){{ \App\Services\Srq20Scoring::kategoriGangguan((int) $h->srq_total) }}@else — @endif</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3 overflow-auto">{{ $items->links() }}</div>
@endsection
