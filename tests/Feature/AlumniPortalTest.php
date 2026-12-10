<?php

namespace Tests\Feature;

use App\Models\Angkatan;
use App\Models\Jurusan;
use App\Models\Kuesioner;
use App\Models\Perusahaan;
use App\Models\Profile;
use App\Models\TempatMagang;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\CreatesTracerSchema;
use Tests\TestCase;

class AlumniPortalTest extends TestCase
{
    use CreatesTracerSchema;

    private User $alumni;
    private Jurusan $jurusan;
    private Angkatan $angkatan;
    private Perusahaan $perusahaan;
    private TempatMagang $tempatMagang;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpTracerSchema();

        $this->jurusan = Jurusan::create(['inisial' => 'TKRO', 'nama_jurusan' => 'Teknik Kendaraan Ringan']);
        $this->angkatan = Angkatan::create(['nomor_angkatan' => 14, 'tahun_masuk' => 2023, 'tahun_lulus' => 2026]);
        $this->perusahaan = Perusahaan::create([
            'nama_perusahaan' => 'PT DENSO Indonesia',
            'alamat_perusahaan' => 'Kawasan MM2100',
            'kategori_perusahaan' => 'Jepang',
        ]);
        $this->tempatMagang = TempatMagang::create(['nama_tempat' => 'PT Toyota', 'lokasi' => 'Jepang']);

        $this->alumni = User::create([
            'email' => 'alumni@test.com',
            'password' => Hash::make('secret123'),
            'nama' => 'Alumni Satu',
            'role' => 'alumni',
            'status' => true,
        ]);

        Profile::create([
            'id_login' => $this->alumni->id_login,
            'gender' => 'L',
            'id_jurusan' => $this->jurusan->id_jurusan,
            'id_angkatan' => $this->angkatan->id_angkatan,
            'nisn' => '0071234567',
            'no_hp' => '08123456789',
        ]);
    }

    public function test_alumni_can_view_dashboard_and_profile(): void
    {
        $this->actingAs($this->alumni)->get('/alumni')
            ->assertStatus(200)
            ->assertSee('Dashboard Alumni')
            ->assertSee('Anda belum mengisi kuesioner');
        $this->actingAs($this->alumni)->get('/profile/detail')->assertStatus(200)->assertSee('Alumni Satu');
    }

    public function test_alumni_can_update_profile(): void
    {
        $response = $this->actingAs($this->alumni)->post('/profile/update', [
            'nama' => 'Alumni Updated',
            'gender' => 'P',
            'id_jurusan' => $this->jurusan->id_jurusan,
            'id_angkatan' => $this->angkatan->id_angkatan,
            'nisn' => '0079998888',
            'no_hp' => '08999999999',
        ]);

        $response->assertRedirect(route('alumni.profile.detail'));
        $this->assertDatabaseHas('tb_login', ['id_login' => $this->alumni->id_login, 'nama' => 'Alumni Updated']);
        $this->assertDatabaseHas('tb_profile', ['id_login' => $this->alumni->id_login, 'gender' => 'P', 'nisn' => '0079998888']);
    }

    public function test_alumni_can_submit_all_five_kuesioner_pathways(): void
    {
        $base = [
            'gender' => 'L',
            'id_jurusan' => $this->jurusan->id_jurusan,
            'id_angkatan' => $this->angkatan->id_angkatan,
            'nisn' => '0071234567',
            'no_hp' => '08123456789',
            'status_display' => 'Aktif',
            'tantangan_lulus' => 'Persaingan',
            'feedback' => 'Tingkatkan praktik',
            'kesesuaian_jurusan' => 4,
        ];

        // 1. Bekerja
        $this->actingAs($this->alumni)->post('/kuesioner/simpan', array_merge($base, [
            'status' => 'bekerja',
            'id_perusahaan' => $this->perusahaan->id_perusahaan,
            'jabatan' => 'Operator',
            'alamat_perusahaan' => 'MM2100',
            'status_pekerjaan' => 'Kontrak',
            'pendapatan' => '5.000.000',
            'tahun_mulai' => '2026',
        ]))->assertRedirect(route('alumni.profile.detail'));
        $this->assertDatabaseHas('tb_kuesioner_bekerja', ['jabatan' => 'Operator', 'tahun_mulai' => '2026-01-01']);

        // 2. Kuliah
        $this->actingAs($this->alumni)->post('/kuesioner/simpan', array_merge($base, [
            'status' => 'kuliah',
            'kampus' => 'Polmind',
            'alamat_kampus' => 'Vasanta',
            'fakultas' => 'Teknik',
            'prodi' => 'TRPL',
            'ipk' => 3.75,
            'tanggal_masuk' => '2026-09-01',
        ]))->assertRedirect(route('alumni.profile.detail'));
        $this->assertDatabaseHas('tb_kuesioner_kuliah', ['kampus' => 'Polmind', 'prodi' => 'TRPL']);

        // 3. Wirausaha
        $this->actingAs($this->alumni)->post('/kuesioner/simpan', array_merge($base, [
            'status' => 'wirausaha',
            'jenis_usaha' => 'Bengkel',
            'lokasi_usaha' => 'Bekasi',
            'lama_usaha' => '1 tahun',
            'lapangan_kerja' => 'Ya',
            'motivasi' => 'Mandiri',
        ]))->assertRedirect(route('alumni.profile.detail'));
        $this->assertDatabaseHas('tb_kuesioner_wirausaha', ['jenis_usaha' => 'Bengkel']);

        // 4. Magang (lainnya creates new tb_tempat_magang)
        $this->actingAs($this->alumni)->post('/kuesioner/simpan', array_merge($base, [
            'status' => 'magang',
            'id_tempat_magang' => 'lainnya',
            'tempat_magang_baru' => 'PT Baru LN',
            'lokasi_magang_baru' => 'Osaka',
            'durasi_magang' => 6,
            'manfaat_magang' => 'Sangat Bermanfaat',
            'pelajaran_magang' => 'CNC',
        ]))->assertRedirect(route('alumni.profile.detail'));
        $this->assertDatabaseHas('tb_tempat_magang', ['nama_tempat' => 'PT Baru LN']);
        $this->assertDatabaseHas('tb_kuesioner_magang', ['durasi_magang' => 6, 'lokasi_magang' => 'Osaka']);

        // 5. Belum
        $this->actingAs($this->alumni)->post('/kuesioner/simpan', array_merge($base, [
            'status' => 'belum',
            'aktivitas_saat_ini' => 'Kursus bahasa Jepang',
            'rencana_ke_depan' => 'Magang ke Jepang',
        ]))->assertRedirect(route('alumni.profile.detail'));
        $this->assertDatabaseHas('tb_kuesioner_belum', ['aktivitas_saat_ini' => 'Kursus bahasa Jepang']);

        // Dashboard after submitting kuesioner shows Option A cards
        $this->actingAs($this->alumni)->get('/alumni')
            ->assertStatus(200)
            ->assertSee('Kuesioner Aktif Anda')
            ->assertSee('Riwayat Perjalanan Anda')
            ->assertSee('Sebaran Industri')
            ->assertSee('Masukan Anda untuk Sekolah');
    }

    public function test_alumni_cannot_edit_other_users_kuesioner(): void
    {
        $other = User::create([
            'email' => 'other@test.com',
            'password' => Hash::make('secret123'),
            'nama' => 'Other Alumni',
            'role' => 'alumni',
            'status' => true,
        ]);
        $otherProfile = Profile::create(['id_login' => $other->id_login, 'gender' => 'L']);
        $kuesioner = Kuesioner::create([
            'id_profile' => $otherProfile->id_profile,
            'status' => 'belum',
            'status_display' => 'Aktif',
        ]);

        $this->actingAs($this->alumni)
            ->get(route('alumni.kuesioner.edit', $kuesioner->id_kuesioner))
            ->assertRedirect(route('alumni.profile.detail'));
    }
}
