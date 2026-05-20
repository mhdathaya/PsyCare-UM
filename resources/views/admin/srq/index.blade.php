@extends('admin.layout')

@section('title', 'Data Pertanyaan SRQ-20')

@section('content')
    <div class="admin-page-header">
        <p class="text-muted admin-page-desc small">Kolom: <strong>Kode</strong>, <strong>Pertanyaan</strong>, <strong>Kategori</strong> (teks pertanyaan disimpan di kolom <code>nama</code>).</p>
        <a href="{{ route('admin.srq-pertanyaan.create') }}" class="btn btn-admin-primary btn-sm flex-shrink-0">Tambah</a>
    </div>
    <div class="admin-table-wrap admin-card">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>No. SRQ</th>
                    <th>Kode</th>
                    <th>Kategori</th>
                    <th>Pertanyaan</th>
                    <th>Aktif</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $g)
                    <tr>
                        <td>{{ $g->urutan_srq ?? '—' }}</td>
                        <td><code>{{ $g->kode }}</code></td>
                        <td>{{ $g->kategori ?? '—' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($g->nama, 100) }}</td>
                        <td>
                            @if(isset($g->aktif))
                                {{ $g->aktif ? 'Ya' : 'Tidak' }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="admin-table-actions">
                                <a href="{{ route('admin.srq-pertanyaan.edit', $g) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('admin.srq-pertanyaan.destroy', $g) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus pertanyaan ini?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3 overflow-auto">{{ $items->links() }}</div>
@endsection
