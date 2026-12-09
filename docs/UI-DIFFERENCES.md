# Perbandingan UI & Perubahan Keamanan: CI3 vs Laravel 12

## 1. Kesesuaian UI
- **Landing Page (`/`):** Tampilan hero, navbar, kartu hasil tracer study, dan footer dipertahankan sama persis dengan `v_landing.php` CI3.
- **Auth (`auth/login`, `auth/admin`, `auth/register`):** Menggunakan `bootstrap.min.css`, background, form layout, dan SweetAlert2 yang sama dengan CI3.
- **Dashboard Alumni & Admin:** Menggunakan tema SB Admin 2 (`sb-admin-2.min.css`), kartu statistik 5 status, Chart.js (Area Chart angkatan, Pie Chart status & gender), dan progress bar jurusan.
- **Portal Alumni & Admin CRUD:** Menggunakan struktur tabel Bootstrap, ikon FontAwesome, dan alur navigasi sidebar yang sama dengan CI3.

## 2. Daftar Perbedaan & Penyesuaian
1. **Metode Logout (`POST` + CSRF vs `GET`):**
   - *CI3:* Tombol logout di landing page dan modal navbar memakai tautan `GET auth/logout`.
   - *Laravel 12:* Diubah menjadi `<form method="POST">` dengan `@csrf` agar terlindungi dari serangan *CSRF logout*, dengan tampilan tombol yang tetap sama.
2. **Metode Hapus Data (`DELETE` + CSRF vs `GET`):**
   - *CI3:* Aksi hapus di `angkatan`, `jurusan`, `tempatmagang`, `admin_perusahaan`, `admin_alumni`, dan `admin_kuesioner` memakai tautan `GET`.
   - *Laravel 12:* Diubah menjadi form `POST` dengan `@method('DELETE')` dan `@csrf` serta dialog konfirmasi agar aman dari CSRF.
3. **Kuesioner Multi-Halaman -> Single-Page Dinamis (`alumni/kuesioner`):**
   - *CI3:* Wizard multi-step dengan JavaScript kompleks.
   - *Laravel 12:* Disusun dalam satu form terstruktur (Data Diri -> Status -> Evaluasi) di mana bagian detail (`bekerja`, `kuliah`, `wirausaha`, `magang`, `belum`) muncul dinamis sesuai radio status yang dipilih, sehingga validasi server-side (`StoreKuesionerRequest`) dan `old()` input tetap terjaga saat ada error validasi.
4. **Input Tahun Bekerja pada Mode Strict MySQL (`tahun_mulai`, `tahun_selesai`):**
   - Kolom di `tb_kuesioner_bekerja` bertipe `DATE`. Input 4 digit tahun (mis. `2026`) otomatis dinormalisasi ke `2026-01-01` agar kompatibel dengan MySQL strict mode.
5. **Registrasi Alumni (`gender` default `'L'`):**
   - Form registrasi CI3 tidak memiliki field `gender`, sedangkan `tb_profile.gender` bertipe `ENUM('L','P') NOT NULL`. Laravel mengisi default `'L'` saat registrasi dan alumni dapat mengubahnya di halaman **Edit Profil**.
6. **Keamanan & Rate Limiting:**
   - CSRF aktif di seluruh endpoint mutasi, cookie `HttpOnly` & `SameSite=Lax`, header keamanan global (`SecurityHeadersMiddleware`), pengecekan `tb_login.status = 1`, proteksi `role:admin,kepsek` pada `Admin_alumni` & `Admin_kuesioner` (yang sebelumnya tidak dicek di CI3), serta rate limiter pada seluruh grup rute (`auth-strict`, `public-web`, `alumni-actions`, `admin-crud`, `admin-heavy`).
