@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm col-lg-7 mx-auto">
        <div class="card-header bg-white font-weight-bold text-primary">
            Import Data Perusahaan (Excel / CSV)
        </div>
        <div class="card-body">
            <p class="text-muted small">
                Unduh template terlebih dahulu agar format kolom sesuai (<code>nama_perusahaan</code>, <code>alamat_perusahaan</code>, <code>kategori_perusahaan</code>: Indonesia / Jepang / China / Eropa).
            </p>
            <div class="mb-3">
                <a href="{{ route('admin.perusahaan.template') }}" class="btn btn-outline-success btn-sm mr-2">
                    <i class="fas fa-download mr-1"></i> Download Template XLSX
                </a>
                <a href="{{ route('admin.perusahaan.template.csv') }}" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-download mr-1"></i> Download Template CSV
                </a>
            </div>

            <form method="POST" action="{{ route('admin.perusahaan.import.submit') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Pilih File (.xlsx, .xls, .csv)</label>
                    <input type="file" name="file" class="form-control-file" accept=".xlsx,.xls,.csv" required>
                </div>
                <a href="{{ route('admin.perusahaan.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Upload & Import</button>
            </form>
        </div>
    </div>
</div>
@endsection
