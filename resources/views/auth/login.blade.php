<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login E-Learning SMKN 1 Bakung</title>
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-smkbakung.png') }}">
 <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo-smkbakung.png') }}">
 <link rel="apple-touch-icon" href="{{ asset('images/logo-smkbakung.png') }}">
 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --gray: #d1d3d6;
      --blue: #6fb9df;
      --blue-dark: #4a9dc7;
      --text-light: #f0f6fb;
      --text-muted: rgba(240,246,251,0.75);
    }

    body {
      font-family: 'Nunito', sans-serif;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      /* Background gambar langsung di body, TANPA overlay gelap sama sekali */
      background: url("{{ asset('images/bg-smkbakung.png') }}") no-repeat center center / cover;
      background-attachment: fixed;
    }

    /* ── Card Transparan ── */
    .card {
      position: relative;
      width: 420px;
      padding: 44px 40px 36px;
      /* Efek kaca: hanya card yang blur & transparan */
      background: rgba(255,255,255,0.18);
      backdrop-filter: blur(10px) saturate(1.8);
      -webkit-backdrop-filter: blur(20px) saturate(1.8);
      border-radius: 24px;
      border: 1px solid rgba(255,255,255,0.40);
      box-shadow:
        0 12px 48px rgba(0,0,0,0.20),
        0 1px 0 rgba(255,255,255,0.50) inset;
      animation: fadeUp 0.7s cubic-bezier(0.22,1,0.36,1) both;
    }

    /* Garis aksen biru tipis di atas card */
    .card::before {
      content: '';
      position: absolute;
      top: 0; left: 15%; right: 15%; height: 2px;
      background: linear-gradient(90deg, transparent, var(--blue), transparent);
      border-radius: 2px;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(28px) scale(0.97); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* ── Portal Header ── */
    .portal-title {
      font-family: 'Cinzel', serif;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 3px;
      text-transform: uppercase;
      color: #0d2233;
      text-align: center;
      margin-bottom: 4px;
    }
    .portal-sub {
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 2.5px;
      text-transform: uppercase;
      color: #1a3a52;
      text-align: center;
      margin-bottom: 20px;
      opacity: 0.70;
    }

    /* ── Logo ── */
    .logo-wrap {
      display: flex;
      justify-content: center;
      margin-bottom: 4px;
    }
    .logo-circle {
      width: 88px; height: 88px;
      border-radius: 50%;
      background: rgba(255,255,255,0.60);
      border: 2px solid rgba(111,185,223,0.55);
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 4px 20px rgba(111,185,223,0.25);
      overflow: hidden;
    }
    .logo-circle img {
      width: 72px; height: 72px;
      object-fit: contain;
    }

    /* ── Nama Sekolah ── */
    .school-name {
      font-family: 'Cinzel', serif;
      font-size: 15px;
      font-weight: 700;
      color: #0d2233;
      text-align: center;
      margin: 14px 0 3px;
      letter-spacing: 0.5px;
    }
    .school-tagline {
      font-size: 12px;
      color: #2a4a60;
      text-align: center;
      margin-bottom: 24px;
      letter-spacing: 0.4px;
    }

    /* ── Divider ── */
    .divider {
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(111,185,223,0.55), transparent);
      margin-bottom: 22px;
    }

    /* ── Error ── */
    .error {
      background: rgba(255,80,80,0.13);
      border: 1px solid rgba(255,80,80,0.35);
      border-radius: 8px;
      color: #c0392b;
      font-size: 13px;
      padding: 9px 12px;
      margin-bottom: 14px;
      text-align: center;
    }

    /* ── Role Label ── */
    .role-label {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: #1a3a52;
      margin-bottom: 10px;
      opacity: 0.80;
    }

    /* ── Role Buttons ── */
    .role-btn {
      display: flex;
      gap: 8px;
      margin-bottom: 20px;
    }
    .role-btn button {
      flex: 1;
      padding: 10px 6px;
      border: 1px solid rgba(111,185,223,0.35);
      border-radius: 10px;
      background: rgba(255,255,255,0.35);
      color: #1a3a52;
      font-family: 'Nunito', sans-serif;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.25s ease;
      letter-spacing: 0.4px;
    }
    .role-btn button:hover {
      background: rgba(111,185,223,0.22);
      border-color: var(--blue);
      color: #0d2233;
    }
    .role-btn button.active {
      background: linear-gradient(135deg, #6fb9df, #4a9dc7);
      border-color: var(--blue-dark);
      color: #fff;
      box-shadow: 0 4px 14px rgba(111,185,223,0.40);
    }

    /* ── Input ── */
    .input-group {
      position: relative;
      margin-bottom: 12px;
    }
    .input-group .icon {
      position: absolute;
      left: 14px; top: 50%;
      transform: translateY(-50%);
      font-size: 15px;
      opacity: 0.50;
      pointer-events: none;
    }
    .input-group input {
      width: 100%;
      padding: 13px 14px 13px 42px;
      border-radius: 11px;
      border: 1px solid rgba(111,185,223,0.30);
      background: rgba(255,255,255,0.45);
      color: #0d2233;
      font-family: 'Nunito', sans-serif;
      font-size: 14px;
      outline: none;
      transition: all 0.25s ease;
    }
    .input-group input::placeholder {
      color: rgba(30,70,100,0.45);
    }
    .input-group input:focus {
      border-color: var(--blue);
      background: rgba(255,255,255,0.65);
      box-shadow: 0 0 0 3px rgba(111,185,223,0.18);
    }

    /* ── Login Button ── */
    .login-btn {
      width: 100%;
      padding: 14px;
      margin-top: 8px;
      background: linear-gradient(135deg, #6fb9df, #4a9dc7);
      color: #fff;
      border: none;
      border-radius: 12px;
      font-family: 'Cinzel', serif;
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 2.5px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 20px rgba(111,185,223,0.40);
      position: relative;
      overflow: hidden;
    }
    .login-btn::after {
      content: '';
      position: absolute; inset: 0;
      background: linear-gradient(135deg, rgba(255,255,255,0.18), transparent);
    }
    .login-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 28px rgba(111,185,223,0.55);
    }
    .login-btn:active {
      transform: translateY(0);
    }

    /* ── Footer Note ── */
    .footer-note {
      text-align: center;
      margin-top: 18px;
      font-size: 12px;
      color: #2a4a60;
      letter-spacing: 0.3px;
    }
    .footer-note span {
      color: var(--blue-dark);
      font-weight: 700;
    }

    .wa-link {
    color: #25D366;
    font-weight: 700;
    text-decoration: none;
    transition: opacity 0.2s;
}
.wa-link:hover {
    opacity: 0.75;
    text-decoration: underline;
}

.btn-role {
    color: #3b82f6; /* biru terang */
    border: 1px solid #3b82f6;
    padding: 8px 14px;
    border-radius: 8px;
    background: transparent;
    transition: 0.3s;
}

.btn-role:hover {
    background: #3b82f6;
    color: white;

}


  </style>
</head>
<body>

  <!-- TIDAK ADA overlay/div background — body langsung pakai bg.jpg -->
  <!-- Hanya card yang transparan dengan efek kaca -->

  <div class="card">

    <div class="portal-title">E-Learning Portal pembelajaran</div>
    
    <div class="logo-wrap">
      <div class="logo-circle">
        <img src="{{ asset('images/logo-smkbakung.png') }}" alt="Logo SMKN 1 Bakung">
      </div>
    </div>

    <div class="school-name">SMKN 1 Bakung</div>
    <div class="school-tagline">Sistem Informasi Pembelajaran Digital</div>

    <div class="divider"></div>

    @if(session('error'))
      <div class="error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
      @csrf

      <div class="role-label">Login Sebagai</div>

      <div class="role-btn">
      <button type="button" onclick="setRole('siswa', this)" class="btn-role">
    <i class="fa-solid fa-user-graduate me-1"></i> Siswa
</button>

<button type="button" onclick="setRole('guru', this)" class="btn-role">
    <i class="fa-solid fa-chalkboard-user me-1"></i> Guru
</button>

<button type="button" onclick="setRole('admin', this)" class="btn-role">
    <i class="fa-solid fa-user-gear me-1"></i> Admin
</button>
      </div>

      <input type="hidden" name="role" id="role" required>

      <div class="input-group">
        <span class="icon">👤</span>
        <input type="text" name="username" placeholder="Username" required>
      </div>

      <div class="input-group">
        <span class="icon">🔒</span>
        <input type="password" name="password" placeholder="Password" required>
      </div>

      <button type="submit" class="login-btn">MASUK</button>
    </form>

    @php
    $waNumber = config('contact.admin_whatsapp') ?? env('ADMIN_WHATSAPP');
    $waMessage = urlencode('Halo Admin, saya ingin meminta akun E-Learning SMKN 1 Bakung.');
    $waLink = "https://wa.me/{$waNumber}?text={$waMessage}";
    @endphp

<div class="footer-note">
    Belum punya akun? 
    <a href="{{ $waLink }}" target="_blank" class="wa-link">
        Hubungi Admin
    </a>
</div>

  </div>

  <script>
    function setRole(role, el) {
      document.getElementById('role').value = role;
      document.querySelectorAll('.role-btn button').forEach(b => b.classList.remove('active'));
      el.classList.add('active');
    }
  </script>

</body>
</html>