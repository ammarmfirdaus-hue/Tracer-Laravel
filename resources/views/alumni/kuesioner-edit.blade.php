@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-edit mr-2"></i> Edit Kuesioner ({{ ucfirst($kuesioner->status) }})
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('alumni.kuesioner.update', $kuesioner->id_kuesioner) }}">
                        @csrf

                        @if($kuesioner->status === 'bekerja')
                            <div class="mb-3">
                                <label>Perusahaan</label>
                                <select name="id_perusahaan" class="form-control">
                                    @foreach($perusahaan as $p)
                                        <option value="{{ $p->id_perusahaan }}" {{ (string) $detail?->id_perusahaan === (string) $p->id_perusahaan ? 'selected' : '' }}>
                                            {{ $p->nama_perusahaan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Jabatan</label>
                                <input type="text" name="jabatan" class="form-control" value="{{ $detail?->jabatan }}">
                            </div>
                            <div class="mb-3">
                                <label>Alamat Perusahaan</label>
                                <input type="text" name="alamat_perusahaan" class="form-control" value="{{ $detail?->alamat_perusahaan }}">
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label>Status Pekerjaan</label>
                                    <input type="text" name="status_pekerjaan" class="form-control" value="{{ $detail?->status_pekerjaan }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>Pendapatan</label>
                                    <input type="text" name="pendapatan" class="form-control" value="{{ $detail?->pendapatan }}">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label>Tahun Mulai</label>
                                    <input type="text" name="tahun_mulai" class="form-control" value="{{ $detail?->tahun_mulai }}">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label>Tahun Selesai</label>
                                    <input type="text" name="tahun_selesai" class="form-control" value="{{ $detail?->tahun_selesai }}">
                                </div>
                            </div>
                        @elseif($kuesioner->status === 'kuliah')
                            <div class="mb-3"><label>Kampus</label><input type="text" name="kampus" class="form-control" value="{{ $detail?->kampus }}"></div>
                            <div class="mb-3"><label>Alamat Kampus</label><input type="text" name="alamat_kampus" class="form-control" value="{{ $detail?->alamat_kampus }}"></div>
                            <div class="row">
                                <div class="col-md-4 mb-3"><label>Fakultas</label><input type="text" name="fakultas" class="form-control" value="{{ $detail?->fakultas }}"></div>
                                <div class="col-md-4 mb-3"><label>Prodi</label><input type="text" name="prodi" class="form-control" value="{{ $detail?->prodi }}"></div>
                                <div class="col-md-4 mb-3"><label>IPK</label><input type="number" step="0.01" name="ipk" class="form-control" value="{{ $detail?->ipk }}"></div>
                                <div class="col-md-6 mb-3"><label>Tanggal Masuk</label><input type="date" name="tanggal_masuk" class="form-control" value="{{ $detail?->tanggal_masuk }}"></div>
                                <div class="col-md-6 mb-3"><label>Tanggal Lulus</label><input type="date" name="tanggal_lulus" class="form-control" value="{{ $detail?->tanggal_lulus }}"></div>
                            </div>
                        @elseif($kuesioner->status === 'wirausaha')
                            <div class="mb-3"><label>Jenis Usaha</label><input type="text" name="jenis_usaha" class="form-control" value="{{ $detail?->jenis_usaha }}"></div>
                            <div class="mb-3"><label>Lokasi Usaha</label><input type="text" name="lokasi_usaha" class="form-control" value="{{ $detail?->lokasi_usaha }}"></div>
                            <div class="row">
                                <div class="col-md-4 mb-3"><label>Lama Usaha</label><input type="text" name="lama_usaha" class="form-control" value="{{ $detail?->lama_usaha }}"></div>
                                <div class="col-md-4 mb-3"><label>Lapangan Kerja</label><input type="text" name="lapangan_kerja" class="form-control" value="{{ $detail?->lapangan_kerja }}"></div>
                                <div class="col-md-4 mb-3"><label>Motivasi</label><input type="text" name="motivasi" class="form-control" value="{{ $detail?->motivasi }}"></div>
                            </div>
                        @elseif($kuesioner->status === 'magang')
                            <div class="mb-3">
                                <label>Tempat Magang</label>
                                <select name="id_tempat_magang" class="form-control">
                                    @foreach($tempat_magang as $tm)
                                        <option value="{{ $tm->id_tempat_magang }}" {{ (string) $detail?->id_tempat_magang === (string) $tm->id_tempat_magang ? 'selected' : '' }}>
                                            {{ $tm->nama_tempat }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3"><label>Durasi (Bulan)</label><input type="number" name="durasi_magang" class="form-control" value="{{ $detail?->durasi_magang }}"></div>
                                <div class="col-md-4 mb-3"><label>Lokasi</label><input type="text" name="lokasi_magang" class="form-control" value="{{ $detail?->lokasi_magang }}"></div>
                                <div class="col-md-4 mb-3"><label>Manfaat</label><input type="text" name="manfaat_magang" class="form-control" value="{{ $detail?->manfaat_magang }}"></div>
                            </div>
                            <div class="mb-3"><label>Pelajaran</label><input type="text" name="pelajaran_magang" class="form-control" value="{{ $detail?->pelajaran_magang }}"></div>
                        @elseif($kuesioner->status === 'belum')
                            <div class="mb-3"><label>Aktivitas Saat Ini</label><textarea name="aktivitas_saat_ini" class="form-control" rows="3">{{ $detail?->aktivitas_saat_ini }}</textarea></div>
                            <div class="mb-3"><label>Rencana Ke Depan</label><textarea name="rencana_ke_depan" class="form-control" rows="3">{{ $detail?->rencana_ke_depan }}</textarea></div>
                        @endif

                        <hr>
                        <div class="mb-3">
                            <label>Status Display</label>
                            <select name="status_display" class="form-control">
                                <option value="Aktif" {{ $kuesioner->status_display === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Nonaktif" {{ $kuesioner->status_display === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                        <div class="mb-3"><label>Tantangan Lulus</label><textarea name="tantangan_lulus" class="form-control" rows="3">{{ $kuesioner->tantangan_lulus }}</textarea></div>
                        <div class="mb-3"><label>Feedback</label><textarea name="feedback" class="form-control" rows="3">{{ $kuesioner->feedback }}</textarea></div>
                        <div class="mb-4"><label>Kesesuaian Jurusan (1-5)</label><input type="number" min="1" max="5" name="kesesuaian_jurusan" class="form-control" value="{{ $kuesioner->kesesuaian_jurusan }}"></div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('alumni.profile.detail') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
