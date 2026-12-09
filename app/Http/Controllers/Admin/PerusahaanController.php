<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PerusahaanController extends Controller
{
    private const VALID_CATEGORIES = ['Indonesia', 'Jepang', 'China', 'Eropa'];

    public function index(): View
    {
        return view('admin.perusahaan.index', [
            'perusahaan' => Perusahaan::orderBy('nama_perusahaan')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.perusahaan.form', ['perusahaan' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'alamat_perusahaan' => ['required', 'string'],
            'kategori_perusahaan' => ['required', 'in:Indonesia,Jepang,China,Eropa'],
        ]);

        Perusahaan::create($validated);

        return redirect()->route('admin.perusahaan.index')->with('success', 'Data perusahaan berhasil ditambahkan');
    }

    public function edit(int $id): View
    {
        $perusahaan = Perusahaan::findOrFail($id);

        return view('admin.perusahaan.form', ['perusahaan' => $perusahaan]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $perusahaan = Perusahaan::findOrFail($id);
        $validated = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'alamat_perusahaan' => ['required', 'string'],
            'kategori_perusahaan' => ['required', 'in:Indonesia,Jepang,China,Eropa'],
        ]);

        $perusahaan->update($validated);

        return redirect()->route('admin.perusahaan.index')->with('success', 'Data perusahaan berhasil diperbarui');
    }

    public function destroy(int $id): RedirectResponse
    {
        Perusahaan::findOrFail($id)->delete();

        return redirect()->route('admin.perusahaan.index')->with('success', 'Data perusahaan berhasil dihapus');
    }

    public function importView(): View
    {
        return view('admin.perusahaan.import');
    }

    public function downloadTemplate(): StreamedResponse
    {
        if (class_exists(\ZipArchive::class)) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->fromArray([
                ['nama_perusahaan', 'alamat_perusahaan', 'kategori_perusahaan'],
                ['PT Contoh Indonesia', 'Kawasan Industri MM2100, Bekasi', 'Indonesia'],
            ]);

            return response()->streamDownload(function () use ($spreadsheet): void {
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            }, 'template_import_perusahaan.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }

        return $this->downloadTemplateCsv();
    }

    public function downloadTemplateCsv(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['nama_perusahaan', 'alamat_perusahaan', 'kategori_perusahaan']);
            fputcsv($handle, ['PT Contoh Indonesia', 'Kawasan Industri MM2100, Bekasi', 'Indonesia']);
            fclose($handle);
        }, 'template_import_perusahaan.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function importExcel(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx,xls', 'max:5120'],
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $errors = [];

        if (in_array($ext, ['csv', 'txt'], true)) {
            $rows = $this->parseCsv($file->getRealPath(), $errors);
        } else {
            $rows = $this->parseSpreadsheet($file->getRealPath(), $errors);
        }

        if (empty($rows)) {
            $msg = 'Tidak ada data valid yang ditemukan di file';
            if (! empty($errors)) {
                $msg .= ': '.implode('; ', array_slice($errors, 0, 3));
            }

            return redirect()->route('admin.perusahaan.import')->with('error', $msg);
        }

        DB::transaction(function () use ($rows): void {
            foreach ($rows as $row) {
                Perusahaan::create($row);
            }
        });

        $message = 'Berhasil import '.count($rows).' data perusahaan';
        if (! empty($errors)) {
            $message .= '. '.count($errors).' baris tidak valid';
        }

        return redirect()->route('admin.perusahaan.index')
            ->with('success', $message)
            ->with('import_errors', $errors);
    }

    private function parseCsv(string $path, array &$errors): array
    {
        $rows = [];
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return [];
        }

        fgetcsv($handle, 1000, ','); // skip header
        $lineNum = 1;

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            $lineNum++;
            $this->collectRow($row, $lineNum, $rows, $errors);
        }

        fclose($handle);

        return $rows;
    }

    private function parseSpreadsheet(string $path, array &$errors): array
    {
        $spreadsheet = IOFactory::load($path);
        $sheetRows = $spreadsheet->getActiveSheet()->toArray();
        $rows = [];

        foreach ($sheetRows as $index => $row) {
            if ($index === 0) {
                continue;
            }
            $this->collectRow($row, $index + 1, $rows, $errors);
        }

        return $rows;
    }

    private function collectRow(array $row, int $lineNum, array &$rows, array &$errors): void
    {
        $nama = trim((string) ($row[0] ?? ''));
        $alamat = trim((string) ($row[1] ?? ''));
        $kategori = trim((string) ($row[2] ?? ''));

        if ($nama === '' && $alamat === '' && $kategori === '') {
            return;
        }

        if ($nama === '' || $alamat === '' || $kategori === '') {
            $errors[] = "Baris {$lineNum}: Data tidak lengkap";

            return;
        }

        if (! in_array($kategori, self::VALID_CATEGORIES, true)) {
            $errors[] = "Baris {$lineNum}: Kategori '{$kategori}' tidak valid";

            return;
        }

        $rows[] = [
            'nama_perusahaan' => $nama,
            'alamat_perusahaan' => $alamat,
            'kategori_perusahaan' => $kategori,
        ];
    }
}
