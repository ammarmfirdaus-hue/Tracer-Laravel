<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register Alumni | Tracer Study SMK MI MM2100</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
  <link href="{{ asset('assets/css/auth-modern.css') }}?v={{ filemtime(public_path('assets/css/auth-modern.css')) }}" rel="stylesheet" />
</head>
<body class="auth-page" style="background-image: url('{{ asset('assets/image/bg_login_alumni.jpg') }}');">
  <div class="auth-card">
    <div class="auth-brand">
      <img src="{{ asset('assets/image/LogoMitra.png') }}" alt="Logo SMK Mitra Industri" class="auth-logo">
      <h1 class="auth-title">Register Alumni</h1>
      <p class="auth-subtitle">Buat akun Tracer Study SMK Mitra Industri MM2100</p>
    </div>

    <form id="registerForm" method="POST" action="{{ route('register.submit') }}">
      @csrf
      <div style="margin-bottom: 0.9rem;">
        <label class="auth-label" for="registerName">Nama Lengkap</label>
        <div class="auth-input-group">
          <span class="auth-input-icon"><i class="fas fa-user"></i></span>
          <input type="text" name="nama" value="{{ old('nama') }}" class="auth-input" id="registerName" placeholder="Masukkan nama lengkap" required autofocus />
        </div>
      </div>

      <div style="margin-bottom: 0.9rem;">
        <label class="auth-label" for="registerEmail">Email</label>
        <div class="auth-input-group">
          <span class="auth-input-icon"><i class="fas fa-envelope"></i></span>
          <input type="email" name="email" value="{{ old('email') }}" class="auth-input" id="registerEmail" placeholder="Masukkan email aktif" required />
        </div>
      </div>

      <div style="margin-bottom: 0.9rem;">
        <label class="auth-label" for="registerNisn">NISN</label>
        <div class="auth-input-group">
          <span class="auth-input-icon"><i class="fas fa-id-card"></i></span>
          <input type="text" name="nisn" value="{{ old('nisn') }}" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" class="auth-input" id="registerNisn" placeholder="Masukkan 10 digit NISN" required />
        </div>
        <div class="auth-help">10 digit angka (1 NISN hanya untuk 1 akun).</div>
      </div>

      <div style="margin-bottom: 1.25rem;">
        <label class="auth-label" for="registerPassword">Password</label>
        <div class="auth-input-group">
          <span class="auth-input-icon"><i class="fas fa-lock"></i></span>
          <input type="password" name="password" class="auth-input" id="registerPassword" placeholder="Minimal 6 karakter" required />
          <button type="button" class="auth-toggle-pw" data-target="registerPassword" aria-label="Tampilkan password">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="auth-btn">
        <i class="fas fa-user-plus"></i> Daftar Akun
      </button>

      <div class="auth-meta-links center">
        <a href="{{ route('login') }}">Sudah punya akun? Masuk di sini</a>
      </div>
    </form>

    <div class="auth-divider"></div>

    <div class="auth-footer-nav">
      <a class="auth-nav-btn" href="{{ route('landing') }}">
        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
      </a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    document.getElementById('registerNisn')?.addEventListener('input', function () {
      this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });

    document.querySelectorAll('.auth-toggle-pw').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var input = document.getElementById(this.dataset.target);
        var icon = this.querySelector('i');
        if (!input) return;
        var isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        if (icon) {
          icon.classList.toggle('fa-eye', !isHidden);
          icon.classList.toggle('fa-eye-slash', isHidden);
        }
      });
    });
  </script>

  @if(session('r_error') || $errors->any())
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: @json(session('r_error') ?? $errors->first()),
        showConfirmButton: true
      });
    </script>
  @endif
</body>
</html>
