@extends('admin.layout')

@section('title', 'Edukasi Coping Strategy')

@section('content')
    <div class="admin-page-header">
        <p class="text-muted admin-page-desc small">Materi edukasi coping (artikel, video, gambar) ditampilkan <strong>hanya di halaman hasil skrining</strong>, sesuai <strong>kategori skor</strong> pengguna. Setiap materi wajib memilih kategori sasaran.</p>
        <a href="{{ route('admin.coping-strategies.create') }}" class="btn btn-admin-primary btn-sm flex-shrink-0">Tambah materi</a>
    </div>
    <div class="admin-table-wrap admin-card">
        <table class="table table-hover mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Urut</th>
                    <th>Jenis</th>
                    <th>Kategori sasaran</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $row)
                    <tr>
                        <td>{{ $row->urutan }}</td>
                        <td>
                            @if($row->jenis === 'artikel')
                                <span class="badge bg-primary">Artikel</span>
                            @elseif($row->jenis === 'video')
                                <span class="badge bg-danger">Video</span>
                            @else
                                <span class="badge bg-success">Gambar</span>
                            @endif
                        </td>
                        <td>{{ \App\Services\Srq20Scoring::kategoriTargetOptions()[$row->target_kategori] ?? $row->target_kategori ?? '—' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($row->nama, 50) }}</td>
                        <td>{{ $row->is_published ? 'Terbit' : 'Draft' }}</td>
                        <td class="text-end">
                            <div class="admin-table-actions">
                                <a href="{{ route('admin.coping-strategies.edit', $row) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('admin.coping-strategies.destroy', $row) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus materi ini?');">@csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada materi edukasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3 overflow-auto">{{ $items->links() }}</div>
@endsection
