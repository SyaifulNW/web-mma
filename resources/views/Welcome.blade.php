<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome - Mastermind Academy MBC</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon_clean.ico') }}">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: radial-gradient(circle at top left, #1b1b1b, #000);
      color: #fff;
      display: flex;
      flex-direction: row;
      min-height: 100vh;
      overflow-x: hidden;
    }

    .left-panel, .right-panel {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
      flex-direction: column;
      position: relative;
    }

    /* PANEL KIRI (Gold Glow) */
    .left-panel {
      background: linear-gradient(135deg, #000, #111);
      border-right: 1px solid rgba(255, 215, 0, 0.3);
      text-align: center;
      box-shadow: inset 0 0 80px rgba(255, 215, 0, 0.15);
    }

    .left-panel::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: radial-gradient(circle at 20% 30%, rgba(255, 215, 0, 0.12), transparent 70%);
      z-index: 0;
    }

    .left-panel > * { z-index: 2; }

    .logo-circle {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      background: #ffff;
      border: 2px solid #f8e473;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 0 25px rgba(255, 215, 0, 0.3);
      margin-bottom: 25px;
    }

    .logo-circle img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    h1 {
      font-size: 2.2rem;
      color: #f8e473;
      text-shadow: 0 0 12px rgba(255, 215, 0, 0.5);
      margin-bottom: 15px;
    }

    .headline-text {
      font-size: 1.2rem;
      color: #eee;
      font-weight: 600;
      margin-bottom: 15px;
    }

    .typing {
      font-size: 1rem;
      font-weight: 500;
      color: #f0f0f0;
      border-right: 2px solid #f8e473;
      white-space: nowrap;
      overflow: hidden;
      width: 0;
      animation: typing 4s steps(40, end) forwards, blink 0.8s infinite;
    }

    @keyframes typing { from { width: 0 } to { width: 100% } }
    @keyframes blink { 0%, 100% { border-color: transparent } 50% { border-color: #f8e473 } }

    .btn {
      padding: 12px 30px;
      border: none;
      border-radius: 50px;
      cursor: pointer;
      font-size: 16px;
      font-weight: 600;
      background: linear-gradient(90deg, #f8e473, #d4af37);
      color: #111;
      text-decoration: none;
      transition: 0.3s;
      margin: 10px;
      box-shadow: 0 0 15px rgba(255,215,0,0.3);
    }

    .btn:hover {
      box-shadow: 0 0 25px rgba(255,215,0,0.5);
      transform: translateY(-2px);
    }

    /* PANEL KANAN (CAROUSEL) */
    .right-panel {
      background: radial-gradient(circle at center, #0a0a0a, #000);
      color: #ccc;
      text-align: center;
    }

    .carousel {
      position: relative;
      width: 100%;
      max-width: 480px;
      overflow: hidden;
      border-radius: 15px;
      border: 2px solid rgba(255,215,0,0.2);
      box-shadow: 0 0 20px rgba(255,215,0,0.15);
    }

    .carousel img {
      width: 100%;
      display: none;
      border-radius: 15px;
    }

    .carousel img.active {
      display: block;
      animation: fade 1.5s;
    }

    @keyframes fade {
      from { opacity: 0.4 }
      to { opacity: 1 }
    }

    p.description {
      margin-top: 20px;
      max-width: 500px;
      font-size: 1rem;
      color: #ddd;
      line-height: 1.6;
      font-style: italic;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
      body {
        flex-direction: column;
      }
      .left-panel, .right-panel {
        width: 100%;
        padding: 30px 20px;
      }
      h1 { font-size: 1.8rem; }
      .headline-text { font-size: 1rem; }
      .typing { font-size: 0.9rem; }
      p.description { font-size: 0.9rem; }
    }
  </style>
</head>
<body>
  <!-- Panel Kiri -->
  <div class="left-panel">
    <div class="logo-circle">
      <img src="{{ asset('img/mma.png') }}" alt="Logo Mastermind Academy">
    </div>

    <h1>Selamat Datang di <br> Mastermind Academy MBC</h1>
    <div class="headline-text">“Pengusaha Langit – Mulia di dunia, bahagia di akhirat.”</div>
    <div class="typing">Wadah Eksklusif Membangun Pengusaha Muslim Sukses Dunia dan Akhirat.</div>

    <div style="margin-top: 30px;">
      <a href="{{ route('login') }}" class="btn">Login</a>
      <a href="{{ route('register') }}" class="btn">Register</a>
    </div>
  </div>

  <!-- Panel Kanan -->
  <div class="right-panel">
    <div class="carousel">
      <img src="{{ asset('img/gp11.jpg') }}" alt="Kegiatan 1" class="active">
      <img src="{{ asset('img/gp12.jpg') }}" alt="Kegiatan 2">
      <img src="{{ asset('img/gp13.jpg') }}" alt="Kegiatan 3">
    </div>

    <p class="description">
      “Mastermind Academy MBC adalah program mentoring bisnis berjenjang yang menyiapkan Anda bukan hanya sukses dalam bisnis, 
      tetapi juga menjadi mentor, pemimpin, dan penggerak perubahan yang berdampak.”
    </p>
  </div>

  <script>
    // Carousel otomatis
    let currentIndex = 0;
    const images = document.querySelectorAll(".carousel img");

    setInterval(() => {
      images[currentIndex].classList.remove("active");
      currentIndex = (currentIndex + 1) % images.length;
      images[currentIndex].classList.add("active");
    }, 4000);
  </script>
</body>
</html>
