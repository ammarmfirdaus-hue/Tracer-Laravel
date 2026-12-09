@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm col-lg-6 mx-auto">
        <div class="card-header bg-white font-weight-bold text-primary">
            {{ $angkatan ? 'Edit Angkatan' : 'Tambah Angkatan' }}
        </div>
        <div class="card-body">
            <form method="POST" action="{{ $angkatan ? route('admin.angkatan.update', $angkatan->id_angkatan) : route('admin.angkatan.store') }}">
                @csrf
                <div class="form-group">
                    <label>Nomor Angkatan</label>
                    <input type="number" name="nomor_angkatan" class="form-control" value="{{ old('nomor_angkatan', $angkatan?->nomor_angkatan) }}" required>
                </div>
                <div class="form-group">
                    <label>Tahun Masuk</label>
                    <input type="number" name="tahun_masuk" class="form-control" value="{{ old('tahun_masuk', $angkatan?->tahun_masuk) }}" required>
                </div>
                <div class="form-group">
                    <label>Tahun Lulus</label>
                    <input type="number" name="tahun_lulus" class="form-control" value="{{ old('tahun_lulus', $angkatan?->tahun_lulus) }}" required>
                </div>
                <a href="{{ route('admin.angkatan.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
