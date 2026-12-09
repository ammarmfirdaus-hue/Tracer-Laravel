@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="m-0 font-weight-bold text-primary text-center">
                        <i class="fas fa-clipboard-list mr-2"></i> Kuesioner Tracer Study Alumni
                    </h5>
                </div>
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="wizardForm" method="POST" action="{{ route('alumni.kuesioner.store') }}">
                        @csrf

                        <h6 class="font-weight-bold text-primary mb-3">1. Data Diri</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Nama Lengkap</label>
                                <input type="text" class="form-control bg-light" value="{{ $profile?->login?->nama ?? auth()->user()->nama }}" readonly />
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Gender</label>
                                <select class="form-control bg-light" id="gender_diri" name="gender" required>
                                    <option value="">-- Pilih Gender --</option>
                                    <option value="L" {{ old('gender', $profile?->gender) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('gender', $profile?->gender) === 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Jurusan</label>
                                <select name="id_jurusan" id="id_jurusan_diri" class="form-control bg-light" required>
                                    <option value="">-- Pilih Jurusan --</option>
                                    @foreach($jurusan as $j)
                                        <option value="{{ $j->id_jurusan }}" {{ (string) old('id_jurusan', $profile?->id_jurusan) === (string) $j->id_jurusan ? 'selected' : '' }}>
                                            {{ $j->nama_jurusan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Angkatan</label>
                                <select name="id_angkatan" id="id_angkatan_kuesioner" class="form-control bg-light" required>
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
                            <div class="col-md-3 mb-3">
                                <label class="font-weight-bold">Tahun Masuk</label>
                                <input type="number" id="tahun_masuk_kuesioner" class="form-control bg-light" value="{{ $profile?->angkatan?->tahun_masuk }}" readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="font-weight-bold">Tahun Lulus</label>
                                <input type="number" id="tahun_lulus_kuesioner" class="form-control bg-light" value="{{ $profile?->angkatan?->tahun_lulus }}" readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="font-weight-bold">NISN</label>
                                <input type="text" class="form-control bg-light" name="nisn" value="{{ old('nisn', $profile?->nisn) }}" required />
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="font-weight-bold">No. HP</label>
                                <input type="text" class="form-control bg-light" name="no_hp" value="{{ old('no_hp', $profile?->no_hp) }}" required />
                            </div>
                        </div>

                        <hr>
                        <h6 class="font-weight-bold text-primary mb-3">2. Status Saat Ini</h6>
                        <div class="row mb-3">
                            @foreach(['bekerja' => 'Bekerja', 'kuliah' => 'Kuliah', 'wirausaha' => 'Wirausaha', 'magang' => 'Magang', 'belum' => 'Belum Bekerja/Kuliah'] as $val => $label)
                                <div class="col-md-4 mb-2">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="status_{{ $val }}" name="status" value="{{ $val }}" class="custom-control-input status-radio" {{ old('status') === $val ? 'checked' : '' }} required>
                                        <label class="custom-control-label font-weight-bold" for="status_{{ $val }}">{{ $label }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Section Bekerja --}}
                        <div id="section_bekerja" class="status-section border rounded p-3 mb-3 d-none">
                            <h6 class="font-weight-bold text-primary">Detail Pekerjaan</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Perusahaan</label>
                                    <select class="form-control" id="id_perusahaan" name="id_perusahaan" style="width: 100%;">
                                        <option value="">-- Pilih Perusahaan --</option>
                                        @foreach($perusahaan as $p)
                                            <option value="{{ $p->id_perusahaan }}" data-alamat="{{ $p->alamat_perusahaan }}" {{ (string) old('id_perusahaan') === (string) $p->id_perusahaan ? 'selected' : '' }}>
                                                {{ $p->nama_perusahaan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Jabatan</label>
                                    <input type="text" class="form-control" name="jabatan" value="{{ old('jabatan') }}" placeholder="Contoh: Operator Produksi" />
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label>Alamat Perusahaan</label>
                                    <input type="text" class="form-control" id="alamat_perusahaan" name="alamat_perusahaan" value="{{ old('alamat_perusahaan') }}" />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>Status Pekerjaan</label>
                                    <select class="form-control" name="status_pekerjaan">
                                        <option value="">-- Pilih --</option>
                                        @foreach(['Tetap', 'Kontrak', 'Freelance'] as $sp)
                                            <option value="{{ $sp }}" {{ old('status_pekerjaan') === $sp ? 'selected' : '' }}>{{ $sp }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>Pendapatan (Rp)</label>
                                    <input type="text" class="form-control" name="pendapatan" value="{{ old('pendapatan') }}" placeholder="Contoh: 4.500.000" />
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label>Tahun Mulai</label>
                                    <input type="number" class="form-control" name="tahun_mulai" value="{{ old('tahun_mulai') }}" placeholder="2024" min="1900" max="2099" />
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label>Tahun Selesai</label>
                                    <input type="number" class="form-control" name="tahun_selesai" value="{{ old('tahun_selesai') }}" placeholder="Opsional" min="1900" max="2099" />
                                </div>
                            </div>
                        </div>

                        {{-- Section Kuliah --}}
                        <div id="section_kuliah" class="status-section border rounded p-3 mb-3 d-none">
                            <h6 class="font-weight-bold text-success">Detail Kuliah</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Nama Kampus</label>
                                    <input type="text" class="form-control" name="kampus" value="{{ old('kampus') }}" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Alamat Kampus</label>
                                    <input type="text" class="form-control" name="alamat_kampus" value="{{ old('alamat_kampus') }}" />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>Fakultas</label>
                                    <input type="text" class="form-control" name="fakultas" value="{{ old('fakultas') }}" />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>Program Studi</label>
                                    <input type="text" class="form-control" name="prodi" value="{{ old('prodi') }}" />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>IPK</label>
                                    <input type="number" step="0.01" min="0" max="4" class="form-control" name="ipk" value="{{ old('ipk') }}" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Tanggal Masuk</label>
                                    <input type="date" class="form-control" name="tanggal_masuk" value="{{ old('tanggal_masuk') }}" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Tanggal Lulus (Opsional)</label>
                                    <input type="date" class="form-control" name="tanggal_lulus" value="{{ old('tanggal_lulus') }}" />
                                </div>
                            </div>
                        </div>

                        {{-- Section Wirausaha --}}
                        <div id="section_wirausaha" class="status-section border rounded p-3 mb-3 d-none">
                            <h6 class="font-weight-bold text-info">Detail Wirausaha</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Jenis Usaha</label>
                                    <input type="text" class="form-control" name="jenis_usaha" value="{{ old('jenis_usaha') }}" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Lokasi Usaha</label>
                                    <input type="text" class="form-control" name="lokasi_usaha" value="{{ old('lokasi_usaha') }}" />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>Lama Usaha</label>
                                    <input type="text" class="form-control" name="lama_usaha" value="{{ old('lama_usaha') }}" />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>Membuka Lapangan Kerja?</label>
                                    <select class="form-control" name="lapangan_kerja">
                                        <option value="Ya" {{ old('lapangan_kerja') === 'Ya' ? 'selected' : '' }}>Ya</option>
                                        <option value="Tidak" {{ old('lapangan_kerja') === 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>Motivasi</label>
                                    <select class="form-control" name="motivasi">
                                        <option value="Mandiri">Ingin Mandiri</option>
                                        <option value="Peluang">Melihat Peluang</option>
                                        <option value="Hobi">Hobi / Minat</option>
                                        <option value="Keluarga">Usaha Keluarga</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Section Magang --}}
                        <div id="section_magang" class="status-section border rounded p-3 mb-3 d-none">
                            <h6 class="font-weight-bold text-warning">Detail Program Magang</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Tempat Magang</label>
                                    <select name="id_tempat_magang" id="tempat_magang_kuesioner" class="form-control">
                                        <option value="">-- Pilih Tempat Magang --</option>
                                        @foreach($tempat_magang as $tm)
                                            <option value="{{ $tm->id_tempat_magang }}" data-lokasi="{{ $tm->lokasi }}">{{ $tm->nama_tempat }}</option>
                                        @endforeach
                                        <option value="lainnya">Lainnya (Input Manual)</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Lokasi Magang</label>
                                    <input type="text" name="lokasi_magang" id="lokasi_magang_kuesioner" class="form-control bg-light" readonly>
                                </div>
                                <div class="col-md-6 mb-3 d-none" id="magang_baru_wrap">
                                    <label>Nama Tempat Magang Baru</label>
                                    <input type="text" name="tempat_magang_baru" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3 d-none" id="lokasi_baru_wrap">
                                    <label>Lokasi Magang Baru</label>
                                    <input type="text" name="lokasi_magang_baru" class="form-control">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>Durasi Magang (Bulan)</label>
                                    <input type="number" class="form-control" name="durasi_magang" value="{{ old('durasi_magang') }}" />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>Manfaat Magang</label>
                                    <select class="form-control" name="manfaat_magang">
                                        <option value="Sangat Bermanfaat">Sangat Bermanfaat</option>
                                        <option value="Bermanfaat">Bermanfaat</option>
                                        <option value="Cukup">Cukup</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>Pelajaran/Skill Diperoleh</label>
                                    <input type="text" class="form-control" name="pelajaran_magang" value="{{ old('pelajaran_magang') }}" />
                                </div>
                            </div>
                        </div>

                        {{-- Section Belum --}}
                        <div id="section_belum" class="status-section border rounded p-3 mb-3 d-none">
                            <h6 class="font-weight-bold text-danger">Detail Aktivitas Saat Ini</h6>
                            <div class="mb-3">
                                <label>Aktivitas Saat Ini</label>
                                <textarea class="form-control" name="aktivitas_saat_ini" rows="3">{{ old('aktivitas_saat_ini') }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label>Rencana ke Depan</label>
                                <textarea class="form-control" name="rencana_ke_depan" rows="3">{{ old('rencana_ke_depan') }}</textarea>
                            </div>
                        </div>

                        <hr>
                        <h6 class="font-weight-bold text-primary mb-3">3. Evaluasi & Masukan</h6>
                        <div class="mb-3">
                            <label class="font-weight-bold">Status Display</label><br>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="statusAktif" name="status_display" class="custom-control-input" value="Aktif" checked>
                                <label class="custom-control-label" for="statusAktif">Aktif</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="statusNonaktif" name="status_display" class="custom-control-input" value="Nonaktif">
                                <label class="custom-control-label" for="statusNonaktif">Nonaktif</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="font-weight-bold">Tantangan Setelah Lulus</label>
                            <textarea class="form-control" name="tantangan_lulus" rows="3">{{ old('tantangan_lulus') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="font-weight-bold">Masukan / Feedback untuk Sekolah</label>
                            <textarea class="form-control" id="feedback" name="feedback" rows="3" required>{{ old('feedback') }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label class="font-weight-bold">Kesesuaian Jurusan (1 - 5)</label>
                            <input type="range" class="custom-range" id="kesesuaian_jurusan" name="kesesuaian_jurusan" min="1" max="5" value="{{ old('kesesuaian_jurusan', 3) }}" step="1">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-paper-plane mr-1"></i> Simpan Kuesioner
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
    function toggleStatusSection(status) {
        document.querySelectorAll('.status-section').forEach(el => el.classList.add('d-none'));
        if (status) {
            document.getElementById('section_' + status)?.classList.remove('d-none');
        }
    }

    document.querySelectorAll('.status-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            toggleStatusSection(this.value);
        });
        if (radio.checked) {
            toggleStatusSection(radio.value);
        }
    });

    document.getElementById('id_angkatan_kuesioner')?.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        document.getElementById('tahun_masuk_kuesioner').value = opt?.dataset?.masuk || '';
        document.getElementById('tahun_lulus_kuesioner').value = opt?.dataset?.lulus || '';
    });

    document.getElementById('id_perusahaan')?.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        document.getElementById('alamat_perusahaan').value = opt?.dataset?.alamat || '';
    });

    document.getElementById('tempat_magang_kuesioner')?.addEventListener('change', function() {
        const val = this.value;
        const isLainnya = val === 'lainnya';
        document.getElementById('magang_baru_wrap').classList.toggle('d-none', !isLainnya);
        document.getElementById('lokasi_baru_wrap').classList.toggle('d-none', !isLainnya);
        const opt = this.options[this.selectedIndex];
        document.getElementById('lokasi_magang_kuesioner').value = isLainnya ? '' : (opt?.dataset?.lokasi || '');
    });
</script>
@endpush
