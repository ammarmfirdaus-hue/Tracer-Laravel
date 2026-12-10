<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode OTP Reset Password</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f8f9fc; padding: 24px; color: #333;">
    <div style="max-width: 520px; margin: auto; background: #fff; border-radius: 8px; padding: 24px; border: 1px solid #e3e6f0;">
        <h2 style="color: #224abe; margin-top: 0;">Reset Password Tracer Study</h2>
        <p>Halo <strong>{{ $nama }}</strong>,</p>
        <p>Berikut adalah kode OTP 6 digit untuk mengatur ulang password akun Tracer Study SMK Mitra Industri MM2100 Anda:</p>
        <div style="text-align: center; margin: 24px 0;">
            <span style="display: inline-block; font-size: 28px; font-weight: bold; letter-spacing: 6px; padding: 12px 24px; background: #eef2ff; color: #224abe; border-radius: 8px;">
                {{ $otp }}
            </span>
        </div>
        <p style="font-size: 13px; color: #666;">Kode ini berlaku selama <strong>15 menit</strong>. Jangan bagikan kode ini kepada siapa pun.</p>
    </div>
</body>
</html>
