<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Angkatan;
use App\Models\Jurusan;
use App\Services\LaporanService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request, LaporanService $service): View
    {
        $idAngkatan = $request->integer('angkatan') ?: null;
        $idJurusan = $request->integer('jurusan') ?: null;
        $statusFilter = $request->string('status')->toString() ?: null;
        $statusDisplay = $request->string('status_display')->toString() ?: 'Aktif';

        $data = $service->getFilteredData($idAngkatan, $idJurusan, $statusFilter, $statusDisplay);

        return view('admin.laporan', array_merge($data, [
            'angkatan_list' => Angkatan::orderBy('nomor_angkatan')->get(),
            'jurusan_list' => Jurusan::orderBy('nama_jurusan')->get(),
            'selected_angkatan' => $idAngkatan,
            'selected_jurusan' => $idJurusan,
            'selected_status' => $statusFilter,
            'selected_status_display' => $statusDisplay,
        ]));
    }

    public function exportExcel(Request $request, LaporanService $service): Response
    {
        $data = $this->prepareExportData($request, $service);
        $filename = 'Laporan_Tracer_Study_'.date('Y-m-d').'.xls';

        return response()
            ->view('admin.export_excel', $data)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', "attachment; filename={$filename}")
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function exportPdf(Request $request, LaporanService $service): View
    {
        return view('admin.export_pdf', $this->prepareExportData($request, $service));
    }

    private function prepareExportData(Request $request, LaporanService $service): array
    {
        $idAngkatan = $request->integer('angkatan') ?: null;
        $idJurusan = $request->integer('jurusan') ?: null;
        $statusFilter = $request->string('status')->toString() ?: null;
        $statusDisplay = $request->string('status_display')->toString() ?: 'Aktif';

        $data = $service->getFilteredData($idAngkatan, $idJurusan, $statusFilter, $statusDisplay);

        $namaAngkatan = 'Semua Angkatan';
        if ($idAngkatan && ($angkatan = Angkatan::find($idAngkatan))) {
            $namaAngkatan = 'Angkatan '.$angkatan->nomor_angkatan.' ('.$angkatan->tahun_masuk.')';
        }

        $namaJurusan = 'Semua Jurusan';
        if ($idJurusan && ($jurusan = Jurusan::find($idJurusan))) {
            $namaJurusan = $jurusan->nama_jurusan;
        }

        return array_merge($data, [
            'nama_angkatan' => $namaAngkatan,
            'nama_jurusan' => $namaJurusan,
            'tanggal' => now()->translatedFormat('d F Y'),
        ]);
    }
}
