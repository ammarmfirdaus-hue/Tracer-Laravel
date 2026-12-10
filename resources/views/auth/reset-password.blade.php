<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Reset Password | Tracer Study SMK MI MM2100</title>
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
      max-width: 400px;
    }
  </style>
</head>
<body>
  <div class="form-container shadow">
    <form method="POST" action="{{ route('password.update') }}">
      @csrf
      <h3 class="mb-2 text-primary text-center">Verifikasi OTP</h3>
      <p class="text-muted small text-center mb-4">
        Masukkan kode OTP 6 digit dari email Anda beserta password baru.
      </p>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" value="{{ $email }}" class="form-control" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Kode OTP (6 Digit)</label>
        <input name="otp" type="text" maxlength="6" inputmode="numeric" class="form-control text-center fw-bold" placeholder="123456" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Password Baru</label>
        <input name="password" type="password" class="form-control" placeholder="Minimal 6 karakter" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Konfirmasi Password Baru</label>
        <input name="password_confirmation" type="password" class="form-control" placeholder="Ulangi password baru" required />
      </div>
      <button type="submit" class="btn btn-primary w-100">Simpan Password Baru</button>
    </form>

    <div class="d-flex justify-content-between mt-3">
      <a href="{{ route('password.request') }}" class="small text-decoration-none">Kirim Ulang OTP</a>
      <a href="{{ route('login') }}" class="small text-decoration-none">Kembali ke Login</a>
    </div>
  </div>

  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  @if(session('error') || $errors->any())
    <script>
      Swal.fire({ icon: 'error', title: 'Gagal!', text: @json(session('error') ?? $errors->first()), showConfirmButton: true });
    </script>
  @endif
  @if(session('r_success'))
    <script>
      Swal.fire({ icon: 'success', title: 'Info', text: @json(session('r_success')), showConfirmButton: true });
    </script>
  @endif
</body>
</html>
