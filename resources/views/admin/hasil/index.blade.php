@extends('admin.layout')

@section('title', 'Hasil Skrining')

@section('content')
    <form method="get" class="admin-toolbar mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-sm">
                <label class="form-label small mb-0">Cari nama / NIM / fakultas / prodi</label>
                <input type="text" name="cari" value="{{ request('cari') }}" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-sm-auto">
                <button class="btn btn-sm btn-outline-secondary w-100" type="submit">Terapkan</button>
            </div>
        </div>
    </form>
    <div class="admin-table-wrap admin-card">
        <table class="table table-hover mb-0 small">
            <thead class="table-light"><tr><th>ID</th><th>Waktu</th><th>Nama</th><th>NIM</th><th>Fakultas</th><th>Prodi</th><th>Umur</th><th>SRQ</th><th>Kategori</th><th></th></tr></thead>
            <tbody>
                @forelse($items as $h)
                    <tr>
                        <td>{{ $h->id }}</td>
                        <td class="text-nowrap">{{ $h->created_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $h->nama }}</td>
                        <td>{{ $h->nim ?? $h->mahasiswa?->nim ?? '—' }}</td>
                        <td>{{ $h->fakultas ? \Illuminate\Support\Str::limit($h->fakultas, 24) : '—' }}</td>
                        <td>{{ $h->prodi ? \Illuminate\Support\Str::limit($h->prodi, 24) : '—' }}</td>
                        <td>{{ $h->umur }}</td>
                        <td>{{ $h->srq_total ?? '—' }}</td>
                        <td>
                            @if($h->srq_total !== null)
                                {{ \App\Services\Srq20Scoring::kategoriGangguan((int) $h->srq_total) }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="admin-table-actions">
                                <a href="{{ route('admin.hasil-skrining.show', $h) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                <form action="{{ route('admin.hasil-skrining.destroy', $h) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus hasil ini?');">@csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center text-muted py-4">Belum ada hasil skrining.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3 overflow-auto">{{ $items->links() }}</div>
@endsection
