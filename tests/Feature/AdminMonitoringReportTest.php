<?php

namespace Tests\Feature;

use App\Models\Angkatan;
use App\Models\Jurusan;
use App\Models\Kuesioner;
use App\Models\KuesionerKuliah;
use App\Models\Perusahaan;
use App\Models\Profile;
use App\Models\User;
use App\Services\DashboardStatsService;
use App\Services\LaporanService;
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

    public function test_admin_blocks_approving_duplicate_nisn_and_can_update_unique_nisn(): void
    {
        $dupUser = User::create([
            'email' => 'dup@test.com',
            'password' => Hash::make('secret123'),
            'nama' => 'Alumni Duplikat',
            'role' => 'alumni',
            'status' => false,
        ]);

        $dupProfile = Profile::create([
            'id_login' => $dupUser->id_login,
            'gender' => 'L',
            'id_jurusan' => $this->alumniProfile->id_jurusan,
            'id_angkatan' => $this->alumniProfile->id_angkatan,
            'nisn' => '0071112223',
            'no_hp' => '08123456780',
        ]);

        // Approving a duplicate NISN against an active account must be blocked
        $this->actingAs($this->admin)->post('/admin_alumni/approve/'.$dupProfile->id_profile)
            ->assertRedirect(route('admin.alumni.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('tb_login', ['id_login' => $dupUser->id_login, 'status' => 0]);

        // Admin updating NISN to a duplicate must fail validation
        $this->actingAs($this->admin)->post('/admin_alumni/update/'.$dupProfile->id_profile, [
            'id_jurusan' => $this->alumniProfile->id_jurusan,
            'id_angkatan' => $this->alumniProfile->id_angkatan,
            'nisn' => '0071112223',
            'no_hp' => '08123456780',
        ])->assertSessionHasErrors('nisn');

        // Updating to a unique 10-digit NISN succeeds and can then be approved
        $this->actingAs($this->admin)->post('/admin_alumni/update/'.$dupProfile->id_profile, [
            'id_jurusan' => $this->alumniProfile->id_jurusan,
            'id_angkatan' => $this->alumniProfile->id_angkatan,
            'nisn' => '0079991112',
            'no_hp' => '08123456780',
        ])->assertRedirect(route('admin.alumni.index'));

        $this->actingAs($this->admin)->post('/admin_alumni/approve/'.$dupProfile->id_profile)
            ->assertRedirect(route('admin.alumni.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tb_login', ['id_login' => $dupUser->id_login, 'status' => 1]);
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

    public function test_dashboard_and_laporan_sync_per_account_with_parallel_and_legacy_duplicates(): void
    {
        $perusahaan = Perusahaan::create([
            'nama_perusahaan' => 'PT Maju Jaya',
            'alamat_perusahaan' => 'Cikarang',
            'kategori_perusahaan' => 'Indonesia',
        ]);

        // Pending (unapproved) alumni with kuesioner must NOT be counted in active stats
        $pendingUser = User::create([
            'email' => 'pending@test.com',
            'password' => Hash::make('secret123'),
            'nama' => 'Pending Alumni',
            'role' => 'alumni',
            'status' => false,
        ]);
        $pendingProfile = Profile::create([
            'id_login' => $pendingUser->id_login,
            'gender' => 'P',
            'id_jurusan' => $this->alumniProfile->id_jurusan,
            'id_angkatan' => $this->alumniProfile->id_angkatan,
            'nisn' => '0075554443',
        ]);
        Kuesioner::create([
            'id_profile' => $pendingProfile->id_profile,
            'status' => 'wirausaha',
            'status_display' => 'Aktif',
            'feedback' => 'Pending',
            'kesesuaian_jurusan' => 3,
        ]);

        // Active alumni adds parallel 'bekerja' while keeping existing active 'kuliah'
        $alumniUser = User::find($this->alumniProfile->id_login);
        $this->actingAs($alumniUser)->post('/kuesioner/simpan', [
            'gender' => 'L',
            'id_jurusan' => $this->alumniProfile->id_jurusan,
            'id_angkatan' => $this->alumniProfile->id_angkatan,
            'nisn' => '0071112223',
            'no_hp' => '08123456789',
            'status' => 'bekerja',
            'update_mode' => 'parallel',
            'id_perusahaan' => $perusahaan->id_perusahaan,
            'jabatan' => 'Operator',
            'status_pekerjaan' => 'Tetap',
            'feedback' => 'Kerja sambil kuliah',
            'kesesuaian_jurusan' => 5,
        ])->assertRedirect(route('alumni.profile.detail'));

        // Legacy/same-status duplicate submission in 'bekerja' must deduplicate per account
        $this->actingAs($alumniUser)->post('/kuesioner/simpan', [
            'gender' => 'L',
            'id_jurusan' => $this->alumniProfile->id_jurusan,
            'id_angkatan' => $this->alumniProfile->id_angkatan,
            'nisn' => '0071112223',
            'no_hp' => '08123456789',
            'status' => 'bekerja',
            'update_mode' => 'parallel',
            'id_perusahaan' => $perusahaan->id_perusahaan,
            'jabatan' => 'Senior Operator',
            'status_pekerjaan' => 'Tetap',
            'feedback' => 'Promosi',
            'kesesuaian_jurusan' => 5,
        ])->assertRedirect(route('alumni.profile.detail'));

        $dashboard = app(DashboardStatsService::class)->getDashboardData();
        $this->assertSame(1, $dashboard['total_alumni_aktif']);
        $this->assertSame(1, $dashboard['total_sudah_mengisi']);
        $this->assertSame(0, $dashboard['total_belum_mengisi']);
        $this->assertSame(1, $dashboard['total_aktivitas_ganda']);
        $this->assertSame(1, $dashboard['jumlah_bekerja']);
        $this->assertSame(1, $dashboard['jumlah_kuliah']);
        $this->assertSame(0, $dashboard['jumlah_wirausaha']);

        $laporan = app(LaporanService::class)->getFilteredData(null, null, null, 'Aktif');
        $this->assertSame(1, $laporan['total_alumni']);
        $this->assertCount(1, $laporan['alumni_list']);
        $this->assertSame('Bekerja, Kuliah', $laporan['alumni_list']->first()->status_label);
        $this->assertCount(1, $laporan['detail_bekerja']);
        $this->assertSame('Senior Operator', $laporan['detail_bekerja']->first()->jabatan);
        $this->assertCount(1, $laporan['detail_kuliah']);

        // Switching to 'belum' with replace archives all prior active pathways
        $this->actingAs($alumniUser)->post('/kuesioner/simpan', [
            'gender' => 'L',
            'id_jurusan' => $this->alumniProfile->id_jurusan,
            'id_angkatan' => $this->alumniProfile->id_angkatan,
            'nisn' => '0071112223',
            'no_hp' => '08123456789',
            'status' => 'belum',
            'update_mode' => 'replace',
            'aktivitas_saat_ini' => 'Mencari peluang baru',
            'feedback' => 'Selesai kontrak',
            'kesesuaian_jurusan' => 4,
        ])->assertRedirect(route('alumni.profile.detail'));

        $dashboardAfter = app(DashboardStatsService::class)->getDashboardData();
        $this->assertSame(0, $dashboardAfter['jumlah_bekerja']);
        $this->assertSame(0, $dashboardAfter['jumlah_kuliah']);
        $this->assertSame(1, $dashboardAfter['jumlah_belum']);
        $this->assertSame(0, $dashboardAfter['total_aktivitas_ganda']);
    }
}
