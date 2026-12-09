@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm col-lg-6 mx-auto">
        <div class="card-header bg-white font-weight-bold text-primary">
            {{ $tempat_magang ? 'Edit Tempat Magang LN' : 'Tambah Tempat Magang LN' }}
        </div>
        <div class="card-body">
            <form method="POST" action="{{ $tempat_magang ? route('admin.magang.update', $tempat_magang->id_tempat_magang) : route('admin.magang.store') }}">
                @csrf
                <div class="form-group">
                    <label>Nama Tempat</label>
                    <input type="text" name="nama_tempat" class="form-control" value="{{ old('nama_tempat', $tempat_magang?->nama_tempat) }}" required>
                </div>
                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $tempat_magang?->lokasi) }}" required>
                </div>
                <a href="{{ route('admin.magang.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
