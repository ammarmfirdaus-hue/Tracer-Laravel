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
    <form id="registerForm" method="POST" action="{{ route('register.submit') }}">
      @csrf
      <h3 class="mb-4 text-primary text-center">Register Alumni</h3>
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" value="{{ old('nama') }}" class="form-control" id="registerName" placeholder="Masukkan nama" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Email address</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control" id="registerEmail" placeholder="Masukkan email" required />
      </div>
      <div class="mb-3">
        <label class="form-label">NISN</label>
        <input type="text" name="nisn" value="{{ old('nisn') }}" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" class="form-control" id="registerNisn" placeholder="Masukkan 10 digit NISN" required />
        <div class="form-text">10 digit angka (1 NISN hanya untuk 1 akun).</div>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" id="registerPassword" placeholder="Masukkan password" required />
      </div>

      <button type="submit" class="btn bg-primary text-white w-100">Register</button>
      <div class="form-toggle"><a href="{{ route('login') }}">Sudah punya akun?</a></div>
    </form>
  </div>

  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    document.getElementById('registerNisn')?.addEventListener('input', function() {
      this.value = this.value.replace(/\D/g, '').slice(0, 10);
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
