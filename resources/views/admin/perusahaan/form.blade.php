@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm col-lg-6 mx-auto">
        <div class="card-header bg-white font-weight-bold text-primary">
            {{ $perusahaan ? 'Edit Perusahaan' : 'Tambah Perusahaan' }}
        </div>
        <div class="card-body">
            <form method="POST" action="{{ $perusahaan ? route('admin.perusahaan.update', $perusahaan->id_perusahaan) : route('admin.perusahaan.store') }}">
                @csrf
                <div class="form-group">
                    <label>Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan" class="form-control" value="{{ old('nama_perusahaan', $perusahaan?->nama_perusahaan) }}" required>
                </div>
                <div class="form-group">
                    <label>Alamat Perusahaan</label>
                    <textarea name="alamat_perusahaan" class="form-control" rows="3" required>{{ old('alamat_perusahaan', $perusahaan?->alamat_perusahaan) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Kategori Perusahaan</label>
                    <select name="kategori_perusahaan" class="form-control" required>
                        @foreach(['Indonesia', 'Jepang', 'China', 'Eropa'] as $kat)
                            <option value="{{ $kat }}" {{ old('kategori_perusahaan', $perusahaan?->kategori_perusahaan) === $kat ? 'selected' : '' }}>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <a href="{{ route('admin.perusahaan.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
