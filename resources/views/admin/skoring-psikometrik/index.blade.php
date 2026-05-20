@extends('admin.layout')

@section('title', 'Skoring Psikometrik SRQ-20')

@section('content')
    <p class="text-muted mb-4">Aturan penilaian yang dipakai sistem untuk menghitung total skor dan kategori gangguan (skrining, bukan diagnosis klinis).</p>

    <div class="admin-card p-3 p-md-4 mb-4">
        <h2 class="h5 mb-3">Cara menjawab &amp; bobot item</h2>
        <ul class="mb-0">
            <li>Setiap pertanyaan dijawab <strong>Ya</strong> atau <strong>Tidak</strong>.</li>
            <li><strong>Ya = 1</strong> poin, <strong>Tidak = 0</strong> poin.</li>
            <li><strong>Total skor</strong> = jumlah jawaban Ya (maksimal sama dengan jumlah pertanyaan aktif, biasanya 20).</li>
        </ul>
    </div>

    <div class="admin-card p-3 p-md-4">
        <h2 class="h5 mb-3">Interpretasi total skor</h2>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Rentang skor</th>
                        <th>Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Skor &lt; 6</td><td>Tidak Ada Gangguan</td></tr>
                    <tr><td>Skor 6 – 10</td><td>Gangguan Ringan</td></tr>
                    <tr><td>Skor 11 – 15</td><td>Gangguan Sedang</td></tr>
                    <tr><td>Skor &gt; 15</td><td>Gangguan Berat</td></tr>
                </tbody>
            </table>
        </div>
        <p class="small text-muted mt-3 mb-0">Ambang skrining “perlu perhatian” umumnya total ≥ 6; kategori gangguan mengikuti tabel di atas.</p>
    </div>
@endsection
