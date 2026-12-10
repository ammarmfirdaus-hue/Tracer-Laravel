@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="m-0 font-weight-bold text-primary text-center">
                        <i class="fas fa-user-edit mr-2"></i> Edit Profil Alumni
                    </h5>
                    <p class="text-muted small text-center mb-0 mt-2">Perbarui informasi data diri Anda di bawah ini</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('alumni.profile.update') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-8 mb-4">
                                <label class="font-weight-bold text-dark">Nama Lengkap</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0"><i class="fas fa-user text-primary"></i></span>
                                    </div>
                                    <input type="text" name="nama" class="form-control border-left-0 pl-0 bg-light" value="{{ old('nama', $profile?->login?->nama ?? auth()->user()->nama) }}" required placeholder="Masukkan nama lengkap">
                                </div>
                            </div>

                            <div class="col-md-4 mb-4">
                                <label class="font-weight-bold text-dark">Gender</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0"><i class="fas fa-venus-mars text-primary"></i></span>
                                    </div>
                                    <select name="gender" class="form-control border-left-0 pl-0 bg-light" required>
                                        <option value="" disabled {{ empty(old('gender', $profile?->gender)) ? 'selected' : '' }}>-- Pilih --</option>
                                        <option value="L" {{ old('gender', $profile?->gender) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('gender', $profile?->gender) === 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark">Jurusan</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-right-0"><i class="fas fa-graduation-cap text-primary"></i></span>
                                </div>
                                <select name="id_jurusan" class="form-control border-left-0 pl-0 bg-light" required>
                                    <option value="">-- Pilih Jurusan --</option>
                                    @foreach($jurusan as $j)
                                        <option value="{{ $j->id_jurusan }}" {{ (string) old('id_jurusan', $profile?->id_jurusan) === (string) $j->id_jurusan ? 'selected' : '' }}>
                                            {{ $j->nama_jurusan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark">Angkatan</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-right-0"><i class="fas fa-calendar-alt text-primary"></i></span>
                                </div>
                                <select name="id_angkatan" id="id_angkatan_edit" class="form-control border-left-0 pl-0 bg-light" required>
                                    <option value="">-- Pilih Angkatan --</option>
                                    @foreach($angkatan as $a)
                                        <option value="{{ $a->id_angkatan }}"
                                            data-masuk="{{ $a->tahun_masuk }}"
                                            data-lulus="{{ $a->tahun_lulus }}"
                                            {{ (string) old('id_angkatan', $profile?->id_angkatan) === (string) $a->id_angkatan ? 'selected' : '' }}>
                                            Angkatan {{ $a->nomor_angkatan }} ({{ $a->tahun_masuk }} - {{ $a->tahun_lulus }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-6">
                                <label class="font-weight-bold text-dark small">Tahun Masuk</label>
                                <input type="number" id="tahun_masuk_edit" class="form-control bg-light border-0" value="{{ $profile?->angkatan?->tahun_masuk }}" readonly>
                            </div>
                            <div class="col-6">
                                <label class="font-weight-bold text-dark small">Tahun Lulus</label>
                                <input type="number" id="tahun_lulus_edit" class="form-control bg-light border-0" value="{{ $profile?->angkatan?->tahun_lulus }}" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="font-weight-bold text-dark">NISN</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0"><i class="fas fa-id-card text-primary"></i></span>
                                    </div>
                                    <input type="text" name="nisn" class="form-control border-left-0 pl-0 bg-light" value="{{ old('nisn', $profile?->nisn) }}" required placeholder="Masukkan NISN">
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="font-weight-bold text-dark">No HP Aktif</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0"><i class="fab fa-whatsapp text-primary"></i></span>
                                    </div>
                                    <input type="text" name="no_hp" class="form-control border-left-0 pl-0 bg-light" value="{{ old('no_hp', $profile?->no_hp) }}" required placeholder="Contoh: 08123456789">
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <a href="{{ route('alumni.profile.detail') }}" class="btn btn-light px-4">
                                <i class="fas fa-arrow-left mr-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                <i class="fas fa-save mr-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Ubah Password --}}
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-key mr-2"></i> Ubah Password
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if($errors->has('current_password') || $errors->has('password'))
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('alumni.profile.password') }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark">Password Lama</label>
                            <input type="password" name="current_password" class="form-control bg-light" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-dark">Password Baru</label>
                                <input type="password" name="password" class="form-control bg-light" placeholder="Minimal 6 karakter" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-dark">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control bg-light" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning px-4 shadow-sm">
                            <i class="fas fa-key mr-1"></i> Perbarui Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('id_angkatan_edit')?.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        document.getElementById('tahun_masuk_edit').value = opt?.dataset?.masuk || '';
        document.getElementById('tahun_lulus_edit').value = opt?.dataset?.lulus || '';
    });
</script>
@endpush
