<?php

namespace Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

trait CreatesTracerSchema
{
    protected function setUpTracerSchema(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('tb_kuesioner_wirausaha');
        Schema::dropIfExists('tb_kuesioner_magang');
        Schema::dropIfExists('tb_kuesioner_kuliah');
        Schema::dropIfExists('tb_kuesioner_belum');
        Schema::dropIfExists('tb_kuesioner_bekerja');
        Schema::dropIfExists('tb_kuesioner');
        Schema::dropIfExists('tb_profile');
        Schema::dropIfExists('tb_tempat_magang');
        Schema::dropIfExists('tb_perusahaan');
        Schema::dropIfExists('tb_login');
        Schema::dropIfExists('tb_jurusan');
        Schema::dropIfExists('tb_angkatan');

        Schema::create('tb_angkatan', function (Blueprint $table) {
            $table->increments('id_angkatan');
            $table->integer('nomor_angkatan')->nullable();
            $table->integer('tahun_masuk')->nullable();
            $table->integer('tahun_lulus')->nullable();
        });

        Schema::create('tb_jurusan', function (Blueprint $table) {
            $table->increments('id_jurusan');
            $table->string('inisial', 50)->nullable();
            $table->string('nama_jurusan', 255)->nullable();
        });

        Schema::create('tb_login', function (Blueprint $table) {
            $table->increments('id_login');
            $table->string('email', 255);
            $table->string('password', 255);
            $table->string('nama', 255);
            $table->string('role', 20)->default('alumni');
            $table->boolean('status')->default(false);
        });

        Schema::create('tb_perusahaan', function (Blueprint $table) {
            $table->increments('id_perusahaan');
            $table->string('nama_perusahaan', 255);
            $table->text('alamat_perusahaan');
            $table->string('kategori_perusahaan', 50);
            $table->timestamps();
        });

        Schema::create('tb_tempat_magang', function (Blueprint $table) {
            $table->increments('id_tempat_magang');
            $table->string('nama_tempat', 150);
            $table->string('lokasi', 200)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('tb_profile', function (Blueprint $table) {
            $table->increments('id_profile');
            $table->unsignedInteger('id_login')->nullable();
            $table->string('gender', 1);
            $table->unsignedInteger('id_jurusan')->nullable();
            $table->unsignedInteger('id_angkatan')->nullable();
            $table->string('nisn', 20)->nullable();
            $table->string('no_hp', 20)->nullable();
        });

        Schema::create('tb_kuesioner', function (Blueprint $table) {
            $table->increments('id_kuesioner');
            $table->unsignedInteger('id_profile');
            $table->string('status', 30);
            $table->text('tantangan_lulus')->nullable();
            $table->string('status_display', 20)->default('Aktif');
            $table->text('feedback')->nullable();
            $table->integer('kesesuaian_jurusan')->default(3);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('tb_kuesioner_bekerja', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_kuesioner');
            $table->unsignedInteger('id_perusahaan')->nullable();
            $table->string('jabatan', 100)->nullable();
            $table->string('alamat_perusahaan', 200)->nullable();
            $table->string('status_pekerjaan', 50)->nullable();
            $table->decimal('pendapatan', 15, 2)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->date('tahun_mulai')->nullable();
            $table->date('tahun_selesai')->nullable();
        });

        Schema::create('tb_kuesioner_belum', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_kuesioner');
            $table->text('aktivitas_saat_ini')->nullable();
            $table->text('rencana_ke_depan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('tb_kuesioner_kuliah', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_kuesioner');
            $table->string('kampus', 150)->nullable();
            $table->string('alamat_kampus', 200)->nullable();
            $table->string('fakultas', 100)->nullable();
            $table->string('prodi', 100)->nullable();
            $table->decimal('ipk', 3, 2)->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->date('tanggal_lulus')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('tb_kuesioner_magang', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_kuesioner');
            $table->unsignedInteger('id_tempat_magang')->nullable();
            $table->integer('durasi_magang')->nullable();
            $table->string('lokasi_magang', 200)->nullable();
            $table->string('manfaat_magang', 100)->nullable();
            $table->string('pelajaran_magang', 100)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('tb_kuesioner_wirausaha', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_kuesioner');
            $table->string('jenis_usaha', 150)->nullable();
            $table->string('lokasi_usaha', 200)->nullable();
            $table->string('lama_usaha', 50)->nullable();
            $table->string('lapangan_kerja', 10)->nullable();
            $table->string('motivasi', 100)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }
}
