@if(isset($copingEdukasi) && $copingEdukasi->isNotEmpty())
    <div class="mt-4 pt-3 border-top">
        <h2 class="h5 text-primary mb-3">Edukasi coping untuk kategori Anda</h2>
        <p class="text-muted small mb-3">Materi berikut disesuaikan dengan hasil kategori skor SRQ-20 Anda (<strong>{{ $srqKategori }}</strong>).</p>
        @foreach($copingEdukasi as $item)
            <div class="card border mb-3">
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        @if($item->jenis === 'artikel')
                            <span class="badge bg-primary">Artikel</span>
                        @elseif($item->jenis === 'video')
                            <span class="badge bg-danger">Video</span>
                        @else
                            <span class="badge bg-success">Gambar</span>
                        @endif
                    </div>
                    <h3 class="h6 mb-2">{{ $item->nama }}</h3>
                    @if($item->deskripsi)
                        <p class="small text-muted mb-2">{{ $item->deskripsi }}</p>
                    @endif
                    @if($item->jenis === 'artikel' && $item->isi)
                        <div class="small">{!! nl2br(e($item->isi)) !!}</div>
                    @elseif($item->jenis === 'video' && $item->youtubeEmbedId())
                        <div class="ratio ratio-16x9 rounded overflow-hidden bg-dark">
                            <iframe src="https://www.youtube.com/embed/{{ $item->youtubeEmbedId() }}" title="{{ $item->nama }}" allowfullscreen loading="lazy"></iframe>
                        </div>
                    @elseif($item->jenis === 'video' && $item->url_video)
                        <p class="small mb-0"><a href="{{ $item->url_video }}" target="_blank" rel="noopener">Buka video</a></p>
                    @elseif($item->jenis === 'gambar' && $item->gambar_path)
                        <img src="{{ $item->gambarUrl() }}" alt="{{ $item->nama }}" class="img-fluid rounded border">
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif
