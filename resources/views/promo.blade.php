<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Benefit GEMA MMA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

    body {
      font-family: 'Poppins', sans-serif;
      background: radial-gradient(circle at top left, #222, #000);
      color: #f8f8f8;
      overflow-x: hidden;
    }

    /* HEADER */
    .hero {
      text-align: center;
      padding: 80px 20px 40px;
      background: linear-gradient(145deg, #111, #1c1c1c);
      position: relative;
      box-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
    }

    .hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(255,215,0,0.15), transparent);
      z-index: 0;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
      color: #f8e473;
      text-shadow: 0 0 12px rgba(255, 230, 0, 0.6);
      position: relative;
      z-index: 2;
    }

    .hero p {
      font-size: 1.1rem;
      color: #ddd;
      margin-top: 10px;
      position: relative;
      z-index: 2;
    }

    /* TABLE */
    .benefit-table {
      background: rgba(20, 20, 20, 0.9);
      border-radius: 15px;
      border: 1px solid rgba(255, 215, 0, 0.4);
      width: 90%;
      max-width: 1100px;
      margin: 60px auto;
      box-shadow: 0 0 25px rgba(255, 215, 0, 0.1);
      animation: fadeIn 1.2s ease;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      color: #fff;
    }

    thead {
      background: linear-gradient(90deg, #f8e473, #d4af37);
      color: #000;
      font-weight: 700;
    }

    th, td {
      text-align: center;
      padding: 14px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      font-size: 15px;
    }

    tbody tr:hover {
      background: rgba(255, 215, 0, 0.08);
      transition: 0.3s;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* FOOTER */
    footer {
      text-align: center;
      padding: 25px;
      color: #aaa;
      font-size: 14px;
      background: #0a0a0a;
      border-top: 1px solid rgba(255, 215, 0, 0.2);
    }

    /* SCROLL BUTTON */
    .scroll-top {
      position: fixed;
      bottom: 25px;
      right: 25px;
      background: linear-gradient(145deg, #d4af37, #f8e473);
      border-radius: 50%;
      width: 50px;
      height: 50px;
      display: none;
      justify-content: center;
      align-items: center;
      color: #000;
      font-weight: bold;
      cursor: pointer;
      box-shadow: 0 0 15px rgba(255, 215, 0, 0.4);
      transition: all 0.3s ease;
      z-index: 999;
    }
    .scroll-top:hover {
      transform: translateY(-4px);
      box-shadow: 0 0 25px rgba(255, 215, 0, 0.6);
    }

    /* GOLD GLOW EFFECT */
    .glow {
      color: #f8e473;
      text-shadow: 0 0 8px rgba(255, 215, 0, 0.7), 0 0 18px rgba(255, 215, 0, 0.4);
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <section class="hero">
    <h1 class="glow">Benefit GEMA MMA</h1>
    <p>Gebyar Entrepreneur Muslim Academy — Mastermind Business Community</p>
  </section>

  <!-- TABLE SECTION -->
  <div class="benefit-table">
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Benefit</th>
          <th>Mentor</th>
          <th>Keterangan</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>1</td><td>MBC Sekolah Kaya 50 Video E-Course</td><td>Coach Fitra</td><td>300.000</td><td>-</td></tr>
        <tr><td>2</td><td>Stars Voucher</td><td>Nofi M</td><td>200.000</td><td>-</td></tr>
        <tr><td>3</td><td>BMS 5x Order</td><td>IIN</td><td>10%</td><td>-</td></tr>
        <tr><td>4</td><td>Warung Mas Mbul</td><td>Febri</td><td>10%</td><td>-</td></tr>
        <tr><td>5</td><td>Chicken Campus</td><td>Pungky</td><td>10%</td><td>-</td></tr>
        <tr><td>6</td><td>Voucher Bariklana Travel</td><td>Loso & Khosi</td><td>1.000.000</td><td>-</td></tr>
        <tr><td>7</td><td>Najo Cake</td><td>Nada</td><td>10%</td><td>-</td></tr>
        <tr><td>8</td><td>Barber Voucher</td><td>Ira</td><td>10%</td><td>-</td></tr>
        <tr><td>9</td><td>Putra Bangsa</td><td>Bangkit</td><td>10%</td><td>-</td></tr>
        <tr><td>10</td><td>Universitas Kehidupan</td><td>Novi B</td><td>10%</td><td>-</td></tr>
      </tbody>
    </table>
  </div>

  <!-- SCROLL TO TOP -->
  <div class="scroll-top" onclick="scrollToTop()">↑</div>

  <!-- FOOTER -->
  <footer>
    © 2025 GEMA MMA | Mastermind Business Community · <span class="glow">mastermindmbc.com</span>
  </footer>

  <script>
    const scrollBtn = document.querySelector('.scroll-top');
    window.addEventListener('scroll', () => {
      scrollBtn.style.display = window.scrollY > 200 ? 'flex' : 'none';
    });
    function scrollToTop() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  </script>

</body>
</html>
