<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mastermind Academy MBC - Login</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon_clean.ico') }}">

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Arial, sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: row;
    }

    .left-panel, .right-panel {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
    }

    .left-panel {
      background: #fff;
      color: #333;
      flex-direction: column;
    }

    .right-panel {
      background: linear-gradient(135deg, #2980b9, #27ae60);
      color: white;
      text-align: center;
      flex-direction: column;
      justify-content: center;
    }

    .login-box {
      width: 100%;
      max-width: 360px;
      text-align: center;
      background: #fafafa;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }

    .logo {
      width: 180px;
      margin-bottom: 15px;
    }

    h1 { margin: 10px 0 5px; font-size: 22px; font-weight: bold; }
    h2 { font-size: 14px; margin-bottom: 20px; color: #777; }

    input {
      width: 100%;
      padding: 12px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      transition: border-color 0.2s ease-in-out;
    }

    input:focus {
      border-color: #8e44ad;
      outline: none;
    }

    .btn {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      font-weight: bold;
      background: #8e44ad;
      color: white;
      transition: 0.3s;
    }

    .btn:hover { opacity: 0.9; }

    .kelas-img {
      max-width: 85%;
      border-radius: 15px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.35);
      margin-bottom: 20px;
    }

    .quote-box { max-width: 500px; margin-top: 20px; }
    .quote { font-size: 18px; font-style: italic; margin-bottom: 10px; }
    .quote-author { font-weight: bold; }

    .forgot-password, .register-link {
      display: block;
      margin-top: 12px;
      font-size: 13px;
      color: #2980b9;
      text-decoration: none;
      transition: 0.2s;
    }

    .forgot-password:hover, .register-link:hover { text-decoration: underline; color: #1a5276; }

    /* RESPONSIVE MOBILE */
    @media (max-width: 768px) {
      body {
        flex-direction: column;
      }
      .left-panel, .right-panel {
        width: 100%;
        padding: 20px;
      }
      .login-box {
        max-width: 90%;
      }
      .kelas-img {
        max-height: 220px;
      }
      h1 { font-size: 20px; }
      h2 { font-size: 12px; }
      .quote { font-size: 16px; }
    }
  </style>
</head>
<body>
  <!-- Panel Kiri (Form Login) -->
  <div class="left-panel">
    <div class="login-box">
      <img src="{{ asset('img/mma.png') }}" alt="Logo Mastermind Academy" class="logo">
      <h1>Mastermind Academy MBC</h1>
      <h2>Growth Management System</h2>

      <!-- Login Form -->
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="text" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn">Login</button>
        <a href="{{ route('password.request') }}" class="forgot-password">Lupa kata sandi?</a>
        <a href="{{ route('register') }}" class="register-link">Belum punya akun? Daftar sekarang</a>
      </form>
    </div>
  </div>

  <!-- Panel Kanan (Foto Kelas + Quote) -->
  <div class="right-panel">
    <img src="{{ asset('img/gp11.jpg') }}" alt="Foto Kelas Mastermind" class="kelas-img">
    <div class="quote-box">
      <div class="quote">“Menjadi gerakan yang melahirkan pengusaha Muslim langit — berilmu, bertauhid, bermental juang.”</div>
      <div class="quote-author">– Mastermind Academy</div>
    </div>
  </div>

  <!-- SweetAlert Error -->
  @if(session('error'))
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Login Gagal',
        text: '{{ session('error') }}',
        confirmButtonColor: '#8e44ad'
      });
    </script>
  @endif

  <!-- SweetAlert Success -->
  @if(session('success'))
    <script>
      Swal.fire({
        icon: 'success',
        title: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2000
      });
    </script>
  @endif
</body>
</html>
