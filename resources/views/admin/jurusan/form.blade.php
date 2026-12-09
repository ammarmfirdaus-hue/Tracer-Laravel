@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm col-lg-6 mx-auto">
        <div class="card-header bg-white font-weight-bold text-primary">
            {{ $jurusan ? 'Edit Jurusan' : 'Tambah Jurusan' }}
        </div>
        <div class="card-body">
            <form method="POST" action="{{ $jurusan ? route('admin.jurusan.update', $jurusan->id_jurusan) : route('admin.jurusan.store') }}">
                @csrf
                <div class="form-group">
                    <label>Inisial</label>
                    <input type="text" name="inisial" class="form-control" value="{{ old('inisial', $jurusan?->inisial) }}" required>
                </div>
                <div class="form-group">
                    <label>Nama Jurusan</label>
                    <input type="text" name="nama_jurusan" class="form-control" value="{{ old('nama_jurusan', $jurusan?->nama_jurusan) }}" required>
                </div>
                <a href="{{ route('admin.jurusan.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
