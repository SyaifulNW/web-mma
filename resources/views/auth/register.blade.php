<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - Mastermind Academy MBC</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon_clean.ico') }}">
  <style>
    /* === STYLE GLOBAL === */
    body {
      margin: 0;
      font-family: "Poppins", Arial, sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: row;
      background: #f9f9f9;
    }

    h1, h2 {
      margin: 5px 0;
    }

    /* === PANEL KIRI (FORM) === */
    .left-panel {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      background: #fff;
      padding: 50px 30px;
    }

    .register-box {
      width: 100%;
      max-width: 420px;
      text-align: center;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      border-radius: 20px;
      padding: 40px 30px;
      background: #fff;
      animation: fadeIn 1.2s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* === LOGO === */
    .logo {
      width: 150px;
      margin-bottom: 10px;
      mix-blend-mode: multiply; /* hilangkan putih logo */
    }

    h1 {
      font-size: 24px;
      font-weight: 700;
      color: #2c3e50;
    }

    h2 {
      font-size: 15px;
      color: #888;
      margin-bottom: 25px;
    }

    /* === INPUT === */
    input, select {
      width: 100%;
      padding: 12px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      transition: all 0.2s ease;
    }

    input:focus, select:focus {
      border-color: #27ae60;
      box-shadow: 0 0 6px rgba(39,174,96,0.3);
      outline: none;
    }

    /* === BUTTON === */
    .btn {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-size: 16px;
      font-weight: bold;
      transition: 0.3s;
    }

    .btn.primary {
      background: linear-gradient(135deg, #27ae60, #2ecc71);
      color: white;
    }

    .btn.secondary {
      background: linear-gradient(135deg, #2980b9, #3498db);
      color: white;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(0,0,0,0.1);
    }

    .login-link {
      display: block;
      margin-top: 15px;
      font-size: 13px;
      color: #2980b9;
      text-decoration: none;
    }

    .login-link:hover {
      text-decoration: underline;
      color: #1a5276;
    }

    /* === PANEL KANAN === */
    .right-panel {
      flex: 1;
      background: linear-gradient(135deg, #27ae60, #2980b9);
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 40px;
      text-align: center;
    }

    .right-panel img {
      width: 85%;
      max-width: 500px;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.3);
      animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    .quote {
      margin-top: 25px;
      font-size: 18px;
      font-style: italic;
      line-height: 1.6;
    }

    .quote-author {
      margin-top: 5px;
      font-weight: 600;
    }

    /* === FORM STEP === */
    .form-step { display: none; }
    .form-step.active { display: block; }

    /* === RESPONSIVE === */
    @media (max-width: 900px) {
      body { flex-direction: column; }
      .left-panel, .right-panel {
        width: 100%;
        padding: 20px;
      }
      .register-box {
        box-shadow: none;
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>
  <!-- PANEL KIRI -->
  <div class="left-panel">
    <div class="register-box">
      <img src="{{ asset('img/mma.png') }}" alt="Logo Mastermind Academy" class="logo">
      <h1>Daftar Akun Baru</h1>
      <h2>Mastermind Academy MBC</h2>

      <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- STEP 1 -->
        <div class="form-step step-1 active">
          <input id="name" type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
          @error('name') <small style="color:red">{{ $message }}</small> @enderror

          <input id="email" type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
          @error('email') <small style="color:red">{{ $message }}</small> @enderror

          <input id="password" type="password" name="password" placeholder="Password" required>
          <input id="password-confirm" type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
          @error('password') <small style="color:red">{{ $message }}</small> @enderror

          <button type="button" class="btn secondary" id="nextStep">Lanjut ➜</button>
        </div>

        <!-- STEP 2 -->
        <div class="form-step step-2">
          <select id="omsetTambah" name="omset" required>
            <option value="">-- Pilih Omset --</option>
            <option value="0-100">0 - 100 Juta</option>
            <option value="100-300">100 - 300 Juta</option>
            <option value="300-500">300 - 500 Juta</option>
            <option value="500-1000">500 Juta - 1 M</option>
            <option value="1000-up">> 1 M</option>
          </select>

          <input type="text" id="level_text_tambah" placeholder="Level Otomatis" readonly>
          <input type="hidden" name="level" id="level_tambah">

          <input type="text" name="wa" placeholder="Nomor WhatsApp" required>

          <select name="jenisbisnis" id="jenisbisnis" required>
            <option value="">-- Pilih Jenis Bisnis --</option>
            <option value="Bisnis Properti">Bisnis Properti</option>
            <option value="Bisnis Jasa">Bisnis Jasa</option>
            <option value="Bisnis Digital">Bisnis Digital</option>
            <option value="Bisnis F&B (Food & Beverage)">Bisnis F&B</option>
            <option value="Bisnis Online">Bisnis Online</option>
            <option value="Bisnis Edukasi">Bisnis Edukasi</option>
            <option value="Bisnis Kreatif">Bisnis Kreatif</option>
            <option value="Bisnis Agribisnis">Bisnis Agribisnis</option>
          </select>

          <select id="provinsi" name="provinsi_id" required>
            <option value="">Pilih Provinsi</option>
          </select>
          <input type="hidden" name="provinsi_nama" id="provinsi_nama">

          <select id="kota" name="kota_id" required>
            <option value="">Pilih Kota</option>
          </select>
          <input type="hidden" name="kota_nama" id="kota_nama">

          <button type="button" class="btn secondary" id="prevStep">← Kembali</button>
          <button type="submit" class="btn primary">Daftar</button>
          <a href="{{ route('login') }}" class="login-link">Sudah punya akun? Login di sini</a>
        </div>
      </form>
    </div>
  </div>

  <!-- PANEL KANAN -->
  <div class="right-panel">
    <img src="{{ asset('img/gp11.jpg') }}" alt="Kegiatan Mastermind">
    <div class="quote">
      “Bersama-sama tumbuh, melahirkan pengusaha Muslim langit yang bermental juang.”
      <div class="quote-author">– Mastermind Academy</div>
    </div>
  </div>

  <!-- SCRIPT -->
  <script>
    const step1 = document.querySelector('.step-1');
    const step2 = document.querySelector('.step-2');
    document.getElementById('nextStep').addEventListener('click', () => {
      step1.classList.remove('active');
      step2.classList.add('active');
    });
    document.getElementById('prevStep').addEventListener('click', () => {
      step2.classList.remove('active');
      step1.classList.add('active');
    });

    // Level otomatis
    function getLevel(val) {
      switch (val) {
        case '0-100': return 'Start-Up 🚀';
        case '100-300': return 'Stand-Up 💪';
        case '300-500': return 'Step-Up 📈';
        case '500-1000': return 'Grow-Up 🌱';
        case '1000-up': return 'Scale-Up 🌍';
        default: return '';
      }
    }
    document.getElementById('omsetTambah').addEventListener('change', function() {
      let level = getLevel(this.value);
      document.getElementById('level_text_tambah').value = level;
      document.getElementById('level_tambah').value = level;
    });

    // Fetch provinsi & kota
    fetch('/wilayah/provinsi')
      .then(res => res.json())
      .then(data => {
        const provinsiSelect = document.getElementById('provinsi');
        data.forEach(p => provinsiSelect.innerHTML += `<option value="${p.id}">${p.name}</option>`);
      });

    document.getElementById('provinsi').addEventListener('change', function() {
      const id = this.value;
      const nama = this.options[this.selectedIndex].text;
      document.getElementById('provinsi_nama').value = nama;

      fetch(`/wilayah/kota/${id}`)
        .then(res => res.json())
        .then(data => {
          const kotaSelect = document.getElementById('kota');
          kotaSelect.innerHTML = '<option value="">Pilih Kota</option>';
          data.forEach(k => kotaSelect.innerHTML += `<option value="${k.id}">${k.name}</option>`);
        });
    });

    document.getElementById('kota').addEventListener('change', function() {
      const nama = this.options[this.selectedIndex].text;
      document.getElementById('kota_nama').value = nama;
    });
  </script>
</body>
</html>
