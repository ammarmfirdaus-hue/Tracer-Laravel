<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\CreatesTracerSchema;
use Tests\TestCase;

class AdminMasterDataTest extends TestCase
{
    use CreatesTracerSchema;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpTracerSchema();

        $this->admin = User::create([
            'email' => 'admin@test.com',
            'password' => Hash::make('admin123'),
            'nama' => 'Administrator',
            'role' => 'admin',
            'status' => true,
        ]);
    }

    public function test_admin_can_crud_angkatan_jurusan_and_tempat_magang(): void
    {
        // Angkatan
        $this->actingAs($this->admin)->post('/angkatan/store', [
            'nomor_angkatan' => 15,
            'tahun_masuk' => 2024,
            'tahun_lulus' => 2027,
        ])->assertRedirect(route('admin.angkatan.index'));
        $this->assertDatabaseHas('tb_angkatan', ['nomor_angkatan' => 15]);

        // Jurusan
        $this->actingAs($this->admin)->post('/jurusan/store', [
            'inisial' => 'RPL',
            'nama_jurusan' => 'Rekayasa Perangkat Lunak',
        ])->assertRedirect(route('admin.jurusan.index'));
        $this->assertDatabaseHas('tb_jurusan', ['inisial' => 'RPL']);

        // Tempat Magang
        $this->actingAs($this->admin)->post('/tempatmagang/store', [
            'nama_tempat' => 'PT Honda Motor',
            'lokasi' => 'Tokyo, Jepang',
        ])->assertRedirect(route('admin.magang.index'));
        $this->assertDatabaseHas('tb_tempat_magang', ['nama_tempat' => 'PT Honda Motor']);
    }

    public function test_admin_can_crud_and_import_perusahaan_csv(): void
    {
        $this->actingAs($this->admin)->post('/admin_perusahaan/store', [
            'nama_perusahaan' => 'PT Test Indonesia',
            'alamat_perusahaan' => 'MM2100',
            'kategori_perusahaan' => 'Indonesia',
        ])->assertRedirect(route('admin.perusahaan.index'));
        $this->assertDatabaseHas('tb_perusahaan', ['nama_perusahaan' => 'PT Test Indonesia']);

        $csvContent = "nama_perusahaan,alamat_perusahaan,kategori_perusahaan\n"
            ."PT Valid Jepang,Kawasan MM2100,Jepang\n"
            ."PT Invalid Kategori,Kawasan MM2100,Mars\n";

        $file = UploadedFile::fake()->createWithContent('perusahaan.csv', $csvContent);

        $this->actingAs($this->admin)->post('/admin_perusahaan/import', [
            'file' => $file,
        ])->assertRedirect(route('admin.perusahaan.index'));

        $this->assertDatabaseHas('tb_perusahaan', ['nama_perusahaan' => 'PT Valid Jepang', 'kategori_perusahaan' => 'Jepang']);
        $this->assertDatabaseMissing('tb_perusahaan', ['nama_perusahaan' => 'PT Invalid Kategori']);
    }

    public function test_admin_can_download_csv_template(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin_perusahaan/template-csv');
        $response->assertStatus(200);
        $response->assertHeader('content-disposition', 'attachment; filename=template_import_perusahaan.csv');
    }
}
