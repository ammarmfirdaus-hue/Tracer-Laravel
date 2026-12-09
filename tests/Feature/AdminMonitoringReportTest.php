<?php

namespace Tests\Feature;

use App\Models\Angkatan;
use App\Models\Jurusan;
use App\Models\Kuesioner;
use App\Models\KuesionerKuliah;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\CreatesTracerSchema;
use Tests\TestCase;

class AdminMonitoringReportTest extends TestCase
{
    use CreatesTracerSchema;

    private User $admin;
    private Profile $alumniProfile;
    private Kuesioner $kuesioner;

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

        $jurusan = Jurusan::create(['inisial' => 'ELIND', 'nama_jurusan' => 'Elektronika Industri']);
        $angkatan = Angkatan::create(['nomor_angkatan' => 14, 'tahun_masuk' => 2023, 'tahun_lulus' => 2026]);

        $alumni = User::create([
            'email' => 'alumni@test.com',
            'password' => Hash::make('secret123'),
            'nama' => 'Alumni Monitoring',
            'role' => 'alumni',
            'status' => true,
        ]);

        $this->alumniProfile = Profile::create([
            'id_login' => $alumni->id_login,
            'gender' => 'L',
            'id_jurusan' => $jurusan->id_jurusan,
            'id_angkatan' => $angkatan->id_angkatan,
            'nisn' => '0071112223',
            'no_hp' => '08123456789',
        ]);

        $this->kuesioner = Kuesioner::create([
            'id_profile' => $this->alumniProfile->id_profile,
            'status' => 'kuliah',
            'status_display' => 'Aktif',
            'feedback' => 'Bagus',
            'kesesuaian_jurusan' => 4,
        ]);

        KuesionerKuliah::create([
            'id_kuesioner' => $this->kuesioner->id_kuesioner,
            'kampus' => 'Politeknik Mitra Industri',
            'alamat_kampus' => 'Cikarang',
            'fakultas' => 'Teknik',
            'prodi' => 'TRPL',
            'ipk' => 3.70,
        ]);
    }

    public function test_admin_can_manage_alumni_and_kuesioner(): void
    {
        $this->actingAs($this->admin)->get('/admin_alumni')->assertStatus(200)->assertSee('Alumni Monitoring');

        $this->actingAs($this->admin)->post('/admin_alumni/deactivate/'.$this->alumniProfile->id_profile)
            ->assertRedirect(route('admin.alumni.index'));
        $this->assertDatabaseHas('tb_login', ['id_login' => $this->alumniProfile->id_login, 'status' => 0]);

        $this->actingAs($this->admin)->post('/admin_alumni/approve/'.$this->alumniProfile->id_profile)
            ->assertRedirect(route('admin.alumni.index'));
        $this->assertDatabaseHas('tb_login', ['id_login' => $this->alumniProfile->id_login, 'status' => 1]);

        $this->actingAs($this->admin)->get('/admin_kuesioner/detail/'.$this->alumniProfile->id_profile)->assertStatus(200)->assertSee('Kuliah');

        $this->actingAs($this->admin)->post('/admin_kuesioner/update/'.$this->kuesioner->id_kuesioner, [
            'status' => 'kuliah',
            'status_display' => 'Nonaktif',
            'tantangan_lulus' => 'Updated',
            'feedback' => 'Updated',
            'kesesuaian_jurusan' => 5,
        ])->assertRedirect(route('admin.kuesioner.detail', $this->alumniProfile->id_profile));

        $this->assertDatabaseHas('tb_kuesioner', [
            'id_kuesioner' => $this->kuesioner->id_kuesioner,
            'status_display' => 'Nonaktif',
        ]);
    }

    public function test_admin_can_view_laporan_and_export_excel_and_pdf(): void
    {
        $this->actingAs($this->admin)->get('/admin/laporan')->assertStatus(200)->assertSee('Alumni Monitoring');

        $excel = $this->actingAs($this->admin)->get('/admin/export_excel');
        $excel->assertStatus(200);
        $excel->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8');

        $pdf = $this->actingAs($this->admin)->get('/admin/export_pdf');
        $pdf->assertStatus(200)->assertSee('Cetak / Simpan PDF');
    }

    public function test_export_endpoint_is_rate_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->actingAs($this->admin)->get('/admin/export_excel')->assertStatus(200);
        }

        $this->actingAs($this->admin)->get('/admin/export_excel')->assertStatus(429);
    }
}
