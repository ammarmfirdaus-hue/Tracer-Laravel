@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="font-weight-bold text-primary mb-0">Detail Kuesioner: {{ $profile->login?->nama }}</h4>
        <a href="{{ route('admin.kuesioner.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-enhanced" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Status</th>
                            <th>Ringkasan</th>
                            <th>Display</th>
                            <th>Kesesuaian</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kuesioner_list as $i => $k)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><span class="badge badge-primary">{{ ucfirst($k->status) }}</span></td>
                                <td>
                                    {{ $k->bekerja?->perusahaan?->nama_perusahaan ?? $k->kuliah?->kampus ?? $k->wirausaha?->jenis_usaha ?? $k->magang?->tempatMagang?->nama_tempat ?? $k->belum?->aktivitas_saat_ini ?? '-' }}
                                </td>
                                <td>{{ $k->status_display }}</td>
                                <td>{{ $k->kesesuaian_jurusan }}/5</td>
                                <td>{{ $k->created_at }}</td>
                                <td>
                                    <a href="{{ route('admin.kuesioner.edit', $k->id_kuesioner) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.kuesioner.destroy', [$k->id_kuesioner, $profile->id_profile]) }}" style="display:inline;" data-confirm="Hapus kuesioner ini?" data-confirm-title="Hapus Kuesioner?" data-confirm-text="Ya, Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">Belum ada kuesioner</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
