@extends('admin.layout')

@section('title', 'Data Mahasiswa')

@section('content')
    <form method="get" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="text" name="cari" value="{{ request('cari') }}" class="form-control form-control-sm" placeholder="Cari NIM / nama / prodi">
        </div>
        <div class="col-auto">
            <button class="btn btn-sm btn-outline-secondary" type="submit">Cari</button>
        </div>
        <div class="col-auto ms-auto">
            <a href="{{ route('admin.mahasiswas.create') }}" class="btn btn-primary btn-sm" style="background-color:#d63384;border-color:#d63384;">Tambah</a>
        </div>
    </form>
    <div class="table-responsive bg-white rounded shadow-sm">
        <table class="table table-hover mb-0 small">
            <thead class="table-light"><tr><th>NIM</th><th>Nama</th><th>Prodi</th><th>Angkatan</th><th></th></tr></thead>
            <tbody>
                @forelse($items as $m)
                    <tr>
                        <td>{{ $m->nim }}</td>
                        <td>{{ $m->nama }}</td>
                        <td>{{ $m->prodi ?? '—' }}</td>
                        <td>{{ $m->angkatan ?? '—' }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.mahasiswas.edit', $m) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('admin.mahasiswas.destroy', $m) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus mahasiswa ini?');">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $items->links() }}</div>
@endsection
