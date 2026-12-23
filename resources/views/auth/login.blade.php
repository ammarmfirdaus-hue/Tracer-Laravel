<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Alumni | Tracer Study SMK MI MM2100</title>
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
      <h1 class="auth-title">Login Alumni</h1>
      <p class="auth-subtitle">Tracer Study SMK Mitra Industri MM2100</p>
    </div>

    <form id="loginForm" method="POST" action="{{ route('login.submit') }}">
      @csrf
      <div style="margin-bottom: 1rem;">
        <label class="auth-label" for="loginEmail">Email</label>
        <div class="auth-input-group">
          <span class="auth-input-icon"><i class="fas fa-envelope"></i></span>
          <input name="email" type="email" value="{{ old('email') }}" class="auth-input" id="loginEmail" placeholder="Masukkan email terdaftar" required autofocus />
        </div>
      </div>

      <div style="margin-bottom: 1.25rem;">
        <label class="auth-label" for="loginPassword">Password</label>
        <div class="auth-input-group">
          <span class="auth-input-icon"><i class="fas fa-lock"></i></span>
          <input name="password" type="password" class="auth-input" id="loginPassword" placeholder="Masukkan password" required />
          <button type="button" class="auth-toggle-pw" data-target="loginPassword" aria-label="Tampilkan password">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="auth-btn">
        <i class="fas fa-sign-in-alt"></i> Masuk
      </button>

      <div class="auth-meta-links">
        <a href="{{ route('register') }}">Belum punya akun?</a>
        <a href="{{ route('password.request') }}">Lupa Password?</a>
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

  @if(session('error') || $errors->any())
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: @json(session('error') ?? $errors->first()),
        showConfirmButton: true
      });
    </script>
  @endif

  @if(session('r_success'))
    <script>
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: @json(session('r_success')),
        showConfirmButton: true
      });
    </script>
  @endif
</body>
</html>
