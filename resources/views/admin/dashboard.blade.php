@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <p class="text-muted mb-4">Ringkasan data sistem skrining kesehatan mental.</p>
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Pertanyaan SRQ-20</div>
                    <div class="display-6 fw-semibold text-primary">{{ $countSrq }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Edukasi coping</div>
                    <div class="display-6 fw-semibold text-primary">{{ $countCoping }}</div>
                    <p class="small text-muted mb-2">{{ $countCopingTerbit }} terbit</p>
                    <a href="{{ route('admin.coping-strategies.index') }}" class="btn btn-sm btn-outline-primary">Kelola materi</a>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Skoring psikometrik</div>
                    <p class="mb-2 small">SRQ-20: Ya = 1, Tidak = 0.</p>
                    <a href="{{ route('admin.skoring-psikometrik.index') }}" class="btn btn-sm btn-outline-primary">Lihat aturan</a>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Hasil skrining</div>
                    <div class="display-6 fw-semibold text-primary">{{ $countHasil }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
