@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        height: 38px;
        padding: 0.375rem 0.75rem;
        background-color: #f8f9fa;
        font-size: 0.95rem;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default .select2-selection--single:focus {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #495057;
        padding-left: 0;
        line-height: 1.25;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
        right: 3px;
    }
    .select2-dropdown {
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        background-color: #fff;
    }
    .wizard-card {
        border-radius: 12px;
        overflow: hidden;
        border: none;
    }
    .wizard-header {
        background: linear-gradient(135deg, #224abe 0%, #4e73df 100%);
        color: #fff;
        padding: 1.75rem 1.5rem;
        text-align: center;
    }
    .wizard-stepper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 560px;
        margin: 0 auto 2rem;
        position: relative;
    }
    .wizard-stepper::before {
        content: '';
        position: absolute;
        top: 18px;
        left: 10%;
        right: 10%;
        height: 2px;
        background: #e3e6f0;
        z-index: 0;
    }
    .step-item {
        position: relative;
        z-index: 1;
        text-align: center;
        flex: 1;
    }
    .step-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #e3e6f0;
        color: #6e707e;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 6px;
        transition: all 0.25s ease;
    }
    .step-item.active .step-circle {
        background: #4e73df;
        color: #fff;
        box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.2);
    }
    .step-item.completed .step-circle {
        background: #1cc88a;
        color: #fff;
    }
    .step-label {
        font-size: 0.8rem;
        color: #858796;
        font-weight: 600;
    }
    .step-item.active .step-label {
        color: #4e73df;
    }
    .step-item.completed .step-label {
        color: #1cc88a;
    }
    .status-choice-card {
        border: 2px solid #e3e6f0;
        border-radius: 10px;
        padding: 1rem 1.15rem;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #fff;
        display: flex;
        align-items: center;
        gap: 14px;
        height: 100%;
    }
    .status-choice-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    .status-choice-card.selected-bekerja { border-color: #4e73df; background: #f4f7ff; }
    .status-choice-card.selected-kuliah { border-color: #1cc88a; background: #f2fbf7; }
    .status-choice-card.selected-wirausaha { border-color: #36b9cc; background: #f1fbfd; }
    .status-choice-card.selected-magang { border-color: #f6c23e; background: #fffdf3; }
    .status-choice-card.selected-belum { border-color: #e74a3b; background: #fff5f4; }
    .status-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .rating-option {
        border: 2px solid #e3e6f0;
        border-radius: 10px;
        padding: 0.75rem 0.5rem;
        cursor: pointer;
        text-align: center;
        transition: all 0.2s ease;
        background: #fff;
        height: 100%;
    }
    .rating-option:hover { transform: translateY(-2px); }
    .rating-option.active-1 { border-color: #e74a3b; background: #fff5f4; color: #e74a3b; }
    .rating-option.active-2 { border-color: #fd7e14; background: #fff8f1; color: #fd7e14; }
    .rating-option.active-3 { border-color: #f6c23e; background: #fffdf3; color: #d39e00; }
    .rating-option.active-4 { border-color: #1cc88a; background: #f2fbf7; color: #17a673; }
    .rating-option.active-5 { border-color: #4e73df; background: #f4f7ff; color: #224abe; }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow wizard-card">
                <div class="wizard-header">
                    <h4 class="font-weight-bold mb-1">
                        <i class="fas fa-file-alt mr-2"></i> Form Kuesioner Alumni
                    </h4>
                    <p class="mb-0 small" style="opacity: 0.9;">
                        Bantu kami meningkatkan kualitas pendidikan dengan mengisi kuesioner ini
                    </p>
                </div>

                <div class="card-body p-4 p-md-5">
                    {{-- 4-Step Stepper --}}
                    <div class="wizard-stepper">
                        <div class="step-item active" data-step-indicator="1">
                            <div class="step-circle">1</div>
                            <div class="step-label">Data Diri</div>
                        </div>
                        <div class="step-item" data-step-indicator="2">
                            <div class="step-circle">2</div>
                            <div class="step-label">Status</div>
                        </div>
                        <div class="step-item" data-step-indicator="3">
                            <div class="step-circle">3</div>
                            <div class="step-label">Detail</div>
                        </div>
                        <div class="step-item" data-step-indicator="4">
                            <div class="step-circle">4</div>
                            <div class="step-label">Selesai</div>
                        </div>
                    </div>

                    <form id="wizardForm" method="POST" action="{{ route('alumni.kuesioner.store') }}">
                        @csrf

                        {{-- STEP 1: DATA DIRI --}}
                        <div class="wizard-step" id="step-1">
                            <h5 class="font-weight-bold text-primary mb-3">
                                <span class="badge badge-primary rounded-circle p-2 mr-2"><i class="fas fa-user"></i></span>
                                Data Diri Alumni
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control bg-light" value="{{ $profile?->login?->nama ?? auth()->user()->nama }}" readonly />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">Gender <span class="text-danger">*</span></label>
                                    <select class="form-control bg-light" id="gender_diri" name="gender" required>
                                        <option value="">-- Pilih Gender --</option>
                                        <option value="L" {{ old('gender', $profile?->gender) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('gender', $profile?->gender) === 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">Jurusan <span class="text-danger">*</span></label>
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
                                    <label class="font-weight-bold">Angkatan <span class="text-danger">*</span></label>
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
                                    <label class="font-weight-bold">NISN <span class="text-danger">*</span></label>
                                    <input type="text" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" placeholder="10 digit NISN" class="form-control bg-light" id="nisn_diri" name="nisn" value="{{ old('nisn', $profile?->nisn) }}" required />
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">No. HP <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control bg-light" id="no_hp_diri" name="no_hp" value="{{ old('no_hp', $profile?->no_hp) }}" required />
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <button type="button" class="btn btn-primary px-4" onclick="nextStep(1)">
                                    Selanjutnya <i class="fas fa-chevron-right ml-1"></i>
                                </button>
                            </div>
                        </div>

                        {{-- STEP 2: STATUS SAAT INI --}}
                        <div class="wizard-step d-none" id="step-2">
                            <h5 class="font-weight-bold text-primary mb-2">
                                <span class="badge badge-primary rounded-circle p-2 mr-2"><i class="fas fa-briefcase"></i></span>
                                Status Saat Ini <span class="text-danger">*</span>
                            </h5>
                            <p class="text-muted text-center mb-4">Pilih salah satu status yang paling menggambarkan kondisi Anda saat ini:</p>

                            @php
                                $statusCards = [
                                    ['val' => 'bekerja', 'title' => 'Bekerja', 'desc' => 'Karyawan swasta, PNS, honorer, dll.', 'icon' => 'fa-building', 'bg' => '#e8eeff', 'color' => '#4e73df'],
                                    ['val' => 'kuliah', 'title' => 'Kuliah', 'desc' => 'Melanjutkan pendidikan ke jenjang tinggi.', 'icon' => 'fa-university', 'bg' => '#e6f9f1', 'color' => '#1cc88a'],
                                    ['val' => 'wirausaha', 'title' => 'Wirausaha', 'desc' => 'Memiliki usaha sendiri atau bisnis mandiri.', 'icon' => 'fa-store', 'bg' => '#e5f7fa', 'color' => '#36b9cc'],
                                    ['val' => 'magang', 'title' => 'Program Magang/Luar Negeri', 'desc' => 'Mengikuti magang Luar Negeri/sejenis.', 'icon' => 'fa-user-tie', 'bg' => '#fff8e1', 'color' => '#f6c23e'],
                                    ['val' => 'belum', 'title' => 'Belum ada Kegiatan/Lainnya', 'desc' => 'Sedang mencari pekerjaan/kuliah atau beristirahat.', 'icon' => 'fa-clock', 'bg' => '#fdecea', 'color' => '#e74a3b'],
                                ];
                            @endphp

                            <div class="row">
                                @foreach($statusCards as $idx => $card)
                                    <div class="{{ $idx === 4 ? 'col-12' : 'col-md-6' }} mb-3">
                                        <label class="status-choice-card mb-0" data-status-card="{{ $card['val'] }}">
                                            <input type="radio" name="status" value="{{ $card['val'] }}" class="d-none status-radio" {{ old('status') === $card['val'] ? 'checked' : '' }} required>
                                            <div class="status-icon-box" style="background: {{ $card['bg'] }}; color: {{ $card['color'] }};">
                                                <i class="fas {{ $card['icon'] }}"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold text-dark">{{ $card['title'] }}</div>
                                                <small class="text-muted">{{ $card['desc'] }}</small>
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            @if($has_active_kuesioner ?? false)
                                <div id="updateModeBox" class="border rounded p-3 mt-2 bg-light">
                                    <div class="font-weight-bold text-dark small mb-2">
                                        <i class="fas fa-sync-alt text-primary mr-1"></i>
                                        Status aktif Anda saat ini:
                                        @foreach($active_statuses as $st)
                                            <span class="badge badge-primary mr-1">{{ \App\Models\Kuesioner::statusLabel($st) }}</span>
                                        @endforeach
                                    </div>
                                    <div class="custom-control custom-radio mb-2">
                                        <input type="radio" id="modeReplace" name="update_mode" value="replace" class="custom-control-input" {{ old('update_mode', 'replace') === 'replace' ? 'checked' : '' }}>
                                        <label class="custom-control-label small text-dark" for="modeReplace">
                                            <strong>Gantikan status aktif sebelumnya</strong> — aktivitas sebelumnya sudah selesai/berhenti (status lama disimpan sebagai riwayat).
                                        </label>
                                    </div>
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="modeParallel" name="update_mode" value="parallel" class="custom-control-input" {{ old('update_mode') === 'parallel' ? 'checked' : '' }}>
                                        <label class="custom-control-label small text-dark" for="modeParallel">
                                            <strong>Tambahkan sebagai aktivitas paralel</strong> — aktivitas sebelumnya masih berjalan bersamaan (mis. Bekerja sambil Kuliah kelas karyawan, Wirausaha, atau Magang).
                                        </label>
                                    </div>
                                </div>
                            @endif

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-light border px-4" onclick="goToStep(1)">
                                    <i class="fas fa-chevron-left mr-1"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-primary px-4" onclick="nextStep(2)">
                                    Selanjutnya <i class="fas fa-chevron-right ml-1"></i>
                                </button>
                            </div>
                        </div>

                        {{-- STEP 3: DETAIL SESUAI STATUS --}}
                        <div class="wizard-step d-none" id="step-3">
                            {{-- Bekerja --}}
                            <div id="section_bekerja" class="status-section border border-primary rounded p-4 mb-3 d-none" style="background:#f9fbff;">
                                <h5 class="font-weight-bold text-primary mb-3"><i class="fas fa-building mr-2"></i> Detail Pekerjaan</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold">Perusahaan <span class="text-danger">*</span></label>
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
                                        <label class="font-weight-bold">Jabatan <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="jabatan" value="{{ old('jabatan') }}" placeholder="Contoh: Operator Produksi" />
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="font-weight-bold">Alamat Perusahaan</label>
                                        <input type="text" class="form-control" id="alamat_perusahaan" name="alamat_perusahaan" value="{{ old('alamat_perusahaan') }}" />
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Status Pekerjaan <span class="text-danger">*</span></label>
                                        <select class="form-control" name="status_pekerjaan">
                                            <option value="">-- Pilih --</option>
                                            @foreach(['Tetap', 'Kontrak', 'Freelance'] as $sp)
                                                <option value="{{ $sp }}" {{ old('status_pekerjaan') === $sp ? 'selected' : '' }}>{{ $sp }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Pendapatan</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text font-weight-bold bg-light">Rp</span>
                                            </div>
                                            <input type="text" class="form-control" id="pendapatan_input" name="pendapatan" value="{{ old('pendapatan') }}" placeholder="Contoh: 4.500.000" inputmode="numeric" />
                                        </div>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="font-weight-bold">Tahun Mulai</label>
                                        <input type="number" class="form-control" name="tahun_mulai" value="{{ old('tahun_mulai') }}" placeholder="2024" min="1900" max="2099" />
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="font-weight-bold">Tahun Selesai</label>
                                        <input type="number" class="form-control" name="tahun_selesai" value="{{ old('tahun_selesai') }}" placeholder="Opsional" min="1900" max="2099" />
                                    </div>
                                </div>
                            </div>

                            {{-- Kuliah --}}
                            <div id="section_kuliah" class="status-section border border-success rounded p-4 mb-3 d-none" style="background:#f6fdf9;">
                                <h5 class="font-weight-bold text-success mb-3"><i class="fas fa-university mr-2"></i> Detail Kuliah</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold">Nama Kampus <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="kampus" value="{{ old('kampus') }}" />
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold">Alamat Kampus <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="alamat_kampus" value="{{ old('alamat_kampus') }}" />
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Fakultas</label>
                                        <input type="text" class="form-control" name="fakultas" value="{{ old('fakultas') }}" />
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Program Studi <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="prodi" value="{{ old('prodi') }}" />
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">IPK</label>
                                        <input type="number" step="0.01" min="0" max="4" class="form-control" name="ipk" value="{{ old('ipk') }}" />
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold">Tanggal Masuk</label>
                                        <input type="date" class="form-control" name="tanggal_masuk" value="{{ old('tanggal_masuk') }}" />
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold">Tanggal Lulus (Opsional)</label>
                                        <input type="date" class="form-control" name="tanggal_lulus" value="{{ old('tanggal_lulus') }}" />
                                    </div>
                                </div>
                            </div>

                            {{-- Wirausaha --}}
                            <div id="section_wirausaha" class="status-section border border-info rounded p-4 mb-3 d-none" style="background:#f5fcfd;">
                                <h5 class="font-weight-bold text-info mb-3"><i class="fas fa-store mr-2"></i> Detail Wirausaha</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold">Jenis Usaha <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="jenis_usaha" value="{{ old('jenis_usaha') }}" />
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold">Lokasi Usaha <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="lokasi_usaha" value="{{ old('lokasi_usaha') }}" />
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Lama Usaha</label>
                                        <input type="text" class="form-control" name="lama_usaha" value="{{ old('lama_usaha') }}" />
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Membuka Lapangan Kerja?</label>
                                        <select class="form-control" name="lapangan_kerja">
                                            <option value="Ya" {{ old('lapangan_kerja') === 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak" {{ old('lapangan_kerja') === 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Motivasi <span class="text-danger">*</span></label>
                                        <select class="form-control" name="motivasi">
                                            <option value="Mandiri">Ingin Mandiri</option>
                                            <option value="Peluang">Melihat Peluang</option>
                                            <option value="Hobi">Hobi / Minat</option>
                                            <option value="Keluarga">Usaha Keluarga</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- Magang --}}
                            <div id="section_magang" class="status-section border border-warning rounded p-4 mb-3 d-none" style="background:#fffdf6;">
                                <h5 class="font-weight-bold text-warning mb-3"><i class="fas fa-user-tie mr-2"></i> Detail Program Magang / Luar Negeri</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold">Tempat Magang <span class="text-danger">*</span></label>
                                        <select name="id_tempat_magang" id="tempat_magang_kuesioner" class="form-control">
                                            <option value="">-- Pilih Tempat Magang --</option>
                                            @foreach($tempat_magang as $tm)
                                                <option value="{{ $tm->id_tempat_magang }}" data-lokasi="{{ $tm->lokasi }}">{{ $tm->nama_tempat }}</option>
                                            @endforeach
                                            <option value="lainnya">Lainnya (Input Manual)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold">Lokasi Magang</label>
                                        <input type="text" name="lokasi_magang" id="lokasi_magang_kuesioner" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="col-md-6 mb-3 d-none" id="magang_baru_wrap">
                                        <label class="font-weight-bold">Nama Tempat Magang Baru <span class="text-danger">*</span></label>
                                        <input type="text" name="tempat_magang_baru" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3 d-none" id="lokasi_baru_wrap">
                                        <label class="font-weight-bold">Lokasi Magang Baru <span class="text-danger">*</span></label>
                                        <input type="text" name="lokasi_magang_baru" class="form-control">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Durasi Magang (Bulan) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="durasi_magang" value="{{ old('durasi_magang') }}" />
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Manfaat Magang</label>
                                        <select class="form-control" name="manfaat_magang">
                                            <option value="Sangat Bermanfaat">Sangat Bermanfaat</option>
                                            <option value="Bermanfaat">Bermanfaat</option>
                                            <option value="Cukup">Cukup</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Pelajaran/Skill Diperoleh</label>
                                        <input type="text" class="form-control" name="pelajaran_magang" value="{{ old('pelajaran_magang') }}" />
                                    </div>
                                </div>
                            </div>

                            {{-- Belum --}}
                            <div id="section_belum" class="status-section border border-danger rounded p-4 mb-3 d-none" style="background:#fff7f6;">
                                <h5 class="font-weight-bold text-danger mb-3"><i class="fas fa-clock mr-2"></i> Detail Aktivitas Saat Ini</h5>
                                <div class="mb-3">
                                    <label class="font-weight-bold">Aktivitas Saat Ini <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="aktivitas_saat_ini" rows="3">{{ old('aktivitas_saat_ini') }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="font-weight-bold">Rencana ke Depan</label>
                                    <textarea class="form-control" name="rencana_ke_depan" rows="3">{{ old('rencana_ke_depan') }}</textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-light border px-4" onclick="goToStep(2)">
                                    <i class="fas fa-chevron-left mr-1"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-primary px-4" onclick="nextStep(3)">
                                    Selanjutnya <i class="fas fa-chevron-right ml-1"></i>
                                </button>
                            </div>
                        </div>

                        {{-- STEP 4: SELESAI & EVALUASI --}}
                        <div class="wizard-step d-none" id="step-4">
                            <h5 class="font-weight-bold text-primary mb-3">
                                <span class="badge badge-primary rounded-circle p-2 mr-2"><i class="fas fa-check"></i></span>
                                Evaluasi & Penyelesaian
                            </h5>

                            <div class="form-group mb-4">
                                <label class="font-weight-bold">Status Display <span class="text-danger">*</span></label>
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="statusAktif" name="status_display" class="custom-control-input" value="Aktif" checked>
                                    <label class="custom-control-label" for="statusAktif">
                                        <span class="badge badge-success">Aktif</span> - Tampilkan sebagai status utama saat ini
                                    </label>
                                </div>
                                <div class="custom-control custom-radio mt-2">
                                    <input type="radio" id="statusNonaktif" name="status_display" class="custom-control-input" value="Nonaktif">
                                    <label class="custom-control-label" for="statusNonaktif">
                                        <span class="badge badge-secondary">Nonaktif</span> - Simpan ke riwayat pengisian
                                    </label>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Tantangan Setelah Lulus</label>
                                <textarea class="form-control" name="tantangan_lulus" rows="3" placeholder="Misal: Kesulitan mencari kerja, persaingan ketat, atau tantangan finansial...">{{ old('tantangan_lulus') }}</textarea>
                            </div>

                            <div class="form-group mb-4">
                                <label class="font-weight-bold">Feedback untuk Program Pendidikan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="feedback" name="feedback" rows="3" placeholder="Contoh: Kurikulum perlu disesuaikan dengan industri..." required>{{ old('feedback') }}</textarea>
                            </div>

                            {{-- Interactive Kesesuaian Jurusan 1-5 --}}
                            <div class="form-group mb-4">
                                <label class="font-weight-bold d-block">
                                    Seberapa Sesuai Kegiatan Saat Ini dengan Jurusan SMK Anda? <span class="text-danger">*</span>
                                </label>
                                <small class="text-muted d-block mb-3">Pilih salah satu tingkat kesesuaian di bawah ini:</small>

                                @php
                                    $selectedRating = (int) old('kesesuaian_jurusan', 3);
                                    $ratings = [
                                        1 => ['label' => 'Sangat Tidak Sesuai', 'icon' => 'fa-frown'],
                                        2 => ['label' => 'Tidak Sesuai', 'icon' => 'fa-meh-rolling-eyes'],
                                        3 => ['label' => 'Cukup Sesuai', 'icon' => 'fa-meh'],
                                        4 => ['label' => 'Sesuai', 'icon' => 'fa-smile'],
                                        5 => ['label' => 'Sangat Sesuai', 'icon' => 'fa-grin-stars'],
                                    ];
                                @endphp
                                <input type="hidden" name="kesesuaian_jurusan" id="kesesuaian_jurusan" value="{{ $selectedRating }}">
                                <div class="row">
                                    @foreach($ratings as $score => $meta)
                                        <div class="col-6 col-md mb-2">
                                            <div class="rating-option {{ $selectedRating === $score ? 'active-'.$score : '' }}" data-rating="{{ $score }}" onclick="selectRating({{ $score }})">
                                                <i class="fas {{ $meta['icon'] }} fa-lg mb-1 d-block"></i>
                                                <div class="font-weight-bold">{{ $score }}</div>
                                                <small style="font-size: 11px;">{{ $meta['label'] }}</small>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="card bg-light border-0 mb-4 p-3">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="termCheck" required>
                                    <label class="custom-control-label small text-muted" for="termCheck">
                                        Saya menyatakan bahwa data yang saya masukkan adalah benar dan dapat dipertanggungjawabkan. <span class="text-danger">*</span>
                                    </label>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-light border px-4" onclick="goToStep(3)">
                                    <i class="fas fa-chevron-left mr-1"></i> Kembali
                                </button>
                                <button type="submit" class="btn btn-success px-4 shadow-sm">
                                    <i class="fas fa-paper-plane mr-1"></i> Simpan Kuesioner
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    var currentStep = 1;

    function goToStep(step) {
        currentStep = step;
        document.querySelectorAll('.wizard-step').forEach(el => el.classList.add('d-none'));
        document.getElementById('step-' + step)?.classList.remove('d-none');

        document.querySelectorAll('.step-item').forEach(item => {
            const s = parseInt(item.dataset.stepIndicator, 10);
            const circle = item.querySelector('.step-circle');
            item.classList.remove('active', 'completed');
            if (s < step) {
                item.classList.add('completed');
                circle.innerHTML = '<i class="fas fa-check"></i>';
            } else if (s === step) {
                item.classList.add('active');
                circle.textContent = s;
            } else {
                circle.textContent = s;
            }
        });
    }

    function nextStep(step) {
        if (step === 1) {
            const req1 = ['gender_diri', 'id_jurusan_diri', 'id_angkatan_kuesioner', 'nisn_diri', 'no_hp_diri'];
            for (const id of req1) {
                if (!(document.getElementById(id)?.value || '').trim()) {
                    Swal.fire({ icon: 'warning', title: 'Lengkapi Data Diri', text: 'Mohon isi semua field bertanda * pada Data Diri.' });
                    return;
                }
            }
        }
        if (step === 2) {
            const selected = document.querySelector('input[name="status"]:checked');
            if (!selected) {
                Swal.fire({ icon: 'warning', title: 'Pilih Status', text: 'Silakan pilih salah satu status Anda saat ini.' });
                return;
            }
            toggleStatusSection(selected.value);
        }
        if (step === 3) {
            const selected = document.querySelector('input[name="status"]:checked')?.value;
            const valOf = (selector) => (document.querySelector(selector)?.value || '').trim();
            let missing = false;

            if (selected === 'bekerja') {
                missing = !valOf('select[name="id_perusahaan"]') || !valOf('input[name="jabatan"]') || !valOf('select[name="status_pekerjaan"]');
            } else if (selected === 'kuliah') {
                missing = !valOf('input[name="kampus"]') || !valOf('input[name="alamat_kampus"]') || !valOf('input[name="prodi"]');
            } else if (selected === 'wirausaha') {
                missing = !valOf('input[name="jenis_usaha"]') || !valOf('input[name="lokasi_usaha"]') || !valOf('select[name="motivasi"]');
            } else if (selected === 'magang') {
                const tm = valOf('select[name="id_tempat_magang"]');
                missing = !tm || !valOf('input[name="durasi_magang"]');
                if (!missing && tm === 'lainnya') {
                    missing = !valOf('input[name="tempat_magang_baru"]') || !valOf('input[name="lokasi_magang_baru"]');
                }
            } else if (selected === 'belum') {
                missing = !valOf('textarea[name="aktivitas_saat_ini"]');
            }

            if (missing) {
                Swal.fire({ icon: 'warning', title: 'Lengkapi Detail', text: 'Mohon isi semua field bertanda * sebelum melanjutkan.' });
                return;
            }
        }
        goToStep(step + 1);
    }

    function toggleStatusSection(status) {
        document.querySelectorAll('.status-section').forEach(el => el.classList.add('d-none'));
        if (status) {
            document.getElementById('section_' + status)?.classList.remove('d-none');
        }
        var modeParallel = document.getElementById('modeParallel');
        var modeReplace = document.getElementById('modeReplace');
        if (modeParallel && modeReplace) {
            var isBelum = status === 'belum';
            modeParallel.disabled = isBelum;
            if (isBelum) {
                modeReplace.checked = true;
            }
        }
    }

    function selectRating(score) {
        document.getElementById('kesesuaian_jurusan').value = score;
        document.querySelectorAll('.rating-option').forEach(el => {
            el.classList.remove('active-1', 'active-2', 'active-3', 'active-4', 'active-5');
            if (parseInt(el.dataset.rating, 10) === score) {
                el.classList.add('active-' + score);
            }
        });
    }

    document.querySelectorAll('.status-choice-card').forEach(card => {
        card.addEventListener('click', function() {
            const radio = this.querySelector('.status-radio');
            radio.checked = true;
            document.querySelectorAll('.status-choice-card').forEach(c => {
                c.classList.remove('selected-bekerja', 'selected-kuliah', 'selected-wirausaha', 'selected-magang', 'selected-belum');
            });
            this.classList.add('selected-' + radio.value);
            toggleStatusSection(radio.value);
        });
    });

    window.onPageReady(function() {
        const preChecked = document.querySelector('input[name="status"]:checked');
        if (preChecked) {
            preChecked.closest('.status-choice-card')?.classList.add('selected-' + preChecked.value);
            toggleStatusSection(preChecked.value);
        }

        if ($('#id_perusahaan').length && $.fn.select2) {
            $('#id_perusahaan').select2({ placeholder: '-- Pilih Perusahaan --', width: '100%' });
            $('#id_perusahaan').on('change', function() {
                const alamat = $(this).find(':selected').data('alamat') || '';
                document.getElementById('alamat_perusahaan').value = alamat;
            });
        }
    });

    document.getElementById('id_angkatan_kuesioner')?.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        document.getElementById('tahun_masuk_kuesioner').value = opt?.dataset?.masuk || '';
        document.getElementById('tahun_lulus_kuesioner').value = opt?.dataset?.lulus || '';
    });

    document.getElementById('pendapatan_input')?.addEventListener('input', function() {
        const digits = this.value.replace(/\D/g, '');
        this.value = digits ? digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    });

    document.getElementById('wizardForm')?.addEventListener('submit', function(e) {
        const feedback = (document.getElementById('feedback')?.value || '').trim();
        const checked = document.getElementById('termCheck')?.checked;
        if (!feedback || !checked) {
            e.preventDefault();
            Swal.fire({ icon: 'warning', title: 'Form Belum Lengkap', text: 'Mohon isi Feedback dan centang pernyataan kebenaran data.' });
        }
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
