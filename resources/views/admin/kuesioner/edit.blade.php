@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm col-lg-7 mx-auto">
        <div class="card-header bg-white font-weight-bold text-primary">Edit Kuesioner</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.kuesioner.update', $kuesioner->id_kuesioner) }}">
                @csrf
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        @foreach(['bekerja', 'kuliah', 'wirausaha', 'magang', 'bekerja_kuliah', 'belum'] as $st)
                            <option value="{{ $st }}" {{ $kuesioner->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Status Display</label>
                    <select name="status_display" class="form-control">
                        <option value="Aktif" {{ $kuesioner->status_display === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ $kuesioner->status_display === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tantangan Lulus</label>
                    <textarea name="tantangan_lulus" class="form-control" rows="3">{{ old('tantangan_lulus', $kuesioner->tantangan_lulus) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Feedback</label>
                    <textarea name="feedback" class="form-control" rows="3">{{ old('feedback', $kuesioner->feedback) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Kesesuaian Jurusan (1-5)</label>
                    <input type="number" min="1" max="5" name="kesesuaian_jurusan" class="form-control" value="{{ old('kesesuaian_jurusan', $kuesioner->kesesuaian_jurusan) }}">
                </div>
                <a href="{{ route('admin.kuesioner.detail', $kuesioner->id_profile) }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
