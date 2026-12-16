@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm col-lg-6 mx-auto">
        <div class="card-header bg-white font-weight-bold text-primary">
            Edit Data Alumni - {{ $profile->login?->nama }}
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.alumni.update', $profile->id_profile) }}">
                @csrf
                <div class="form-group">
                    <label>Jurusan</label>
                    <select name="id_jurusan" class="form-control" required>
                        @foreach($jurusan as $j)
                            <option value="{{ $j->id_jurusan }}" {{ (string) $profile->id_jurusan === (string) $j->id_jurusan ? 'selected' : '' }}>
                                {{ $j->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Angkatan</label>
                    <select name="id_angkatan" class="form-control" required>
                        @foreach($angkatan as $a)
                            <option value="{{ $a->id_angkatan }}" {{ (string) $profile->id_angkatan === (string) $a->id_angkatan ? 'selected' : '' }}>
                                Angkatan {{ $a->nomor_angkatan }} ({{ $a->tahun_masuk }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>NISN</label>
                    <input type="text" name="nisn" class="form-control" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" placeholder="10 digit angka NISN" value="{{ old('nisn', $profile->nisn) }}" required>
                    <small class="form-text text-muted">Wajib 10 digit angka dan unik untuk setiap akun alumni.</small>
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $profile->no_hp) }}">
                </div>
                <a href="{{ route('admin.alumni.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
