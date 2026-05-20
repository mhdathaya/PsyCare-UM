@extends('admin.layout')

@section('title', 'Edit Edukasi Coping')

@section('content')
    <form method="post" action="{{ route('admin.coping-strategies.update', $item) }}" enctype="multipart/form-data" class="admin-form-card-wide admin-card p-3 p-md-4">
        @csrf @method('PUT')
        @include('admin.coping._form', ['item' => $item, 'jenisOptions' => $jenisOptions, 'kategoriTargetOptions' => $kategoriTargetOptions])
        <div class="d-flex flex-column flex-sm-row gap-2 mt-2">
            <button class="btn btn-admin-primary" type="submit">Perbarui</button>
            <a href="{{ route('admin.coping-strategies.index') }}" class="btn btn-link">Batal</a>
        </div>
    </form>
@endsection
