<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Lupa Password | Tracer Study SMK MI MM2100</title>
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
    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <h3 class="mb-2 text-primary text-center">Lupa Password</h3>
      <p class="text-muted small text-center mb-4">
        Masukkan email alumni yang terdaftar. Kami akan mengirimkan kode OTP 6 digit ke email Anda.
      </p>
      <div class="mb-3">
        <label class="form-label">Email Terdaftar</label>
        <input name="email" type="email" value="{{ old('email') }}" class="form-control" placeholder="Masukkan email Anda" required />
      </div>
      <button type="submit" class="btn btn-primary w-100">Kirim Kode OTP</button>
    </form>

    <div class="text-center mt-3">
      <a href="{{ route('login') }}" class="small text-decoration-none">← Kembali ke Login Alumni</a>
    </div>
  </div>

  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  @if(session('error') || $errors->any())
    <script>
      Swal.fire({ icon: 'error', title: 'Gagal!', text: @json(session('error') ?? $errors->first()), showConfirmButton: true });
    </script>
  @endif
</body>
</html>
