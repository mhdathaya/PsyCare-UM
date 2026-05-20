@extends('admin.layout')

@section('title', 'Tambah Edukasi Coping')

@section('content')
    <form method="post" action="{{ route('admin.coping-strategies.store') }}" enctype="multipart/form-data" class="admin-form-card-wide admin-card p-3 p-md-4">
        @csrf
    @include('admin.coping._form', ['jenisOptions' => $jenisOptions, 'kategoriTargetOptions' => $kategoriTargetOptions])
        <div class="d-flex flex-column flex-sm-row gap-2 mt-2">
            <button class="btn btn-admin-primary" type="submit">Simpan</button>
            <a href="{{ route('admin.coping-strategies.index') }}" class="btn btn-link">Batal</a>
        </div>
    </form>
@endsection
