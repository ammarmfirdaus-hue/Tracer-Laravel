<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Auth | Tracer Study SMK MI MM2100</title>
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
  <style>
    body {
      background-image: url('{{ asset('assets/image/bg_login_alumni.jpg') }}');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .form-container {
      background: rgb(255, 255, 255);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgb(0 0 0 / 0.1);
      width: 100%;
      max-width: 380px;
    }
    .form-toggle {
      text-align: center;
      margin-top: 15px;
      cursor: pointer;
      color: #4e73df;
      user-select: none;
    }
    .form-toggle:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="form-container shadow">
    <form id="loginForm" method="POST" action="{{ route('login.submit') }}">
      @csrf
      <h3 class="mb-4 text-primary text-center">Login Alumni</h3>
      <div class="mb-3">
        <label class="form-label">Email address</label>
        <input name="email" type="email" value="{{ old('email') }}" class="form-control" id="loginEmail" placeholder="Masukkan email" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" id="loginPassword" placeholder="Masukkan password" required />
      </div>
      <button type="submit" class="btn btn-primary w-100">Sign In</button>
      <div class="d-flex justify-content-between mt-3">
        <a href="{{ route('register') }}" class="small">Belum punya akun?</a>
        <a href="{{ route('password.request') }}" class="small">Lupa Password?</a>
      </div>
    </form>

    <div style="display: flex; justify-content: space-between; gap: 10px; margin-top: 15px;">
      <a class="btn btn-sm btn-secondary" href="{{ route('landing') }}">← Kembali ke Halaman Utama</a>
      <a class="btn btn-sm btn-success" href="{{ route('admin.login') }}">Login Admin →</a>
    </div>
  </div>

  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
        showConfirmButton: false,
        timer: 2000
      });
    </script>
  @endif
</body>
</html>
