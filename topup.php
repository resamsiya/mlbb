<?php
include '../koneksi.php';

// PROSES TOP UP AMAN
if (isset($_POST['bayar'])) {
  $id_player = $_POST['id_player'];
  $jumlah_diamond = $_POST['jumlah_diamond'];
  $harga = $_POST['harga'];

  // Prepared Statement → Mencegah SQL Injection
  $stmt = $conn->prepare("INSERT INTO top_up_orders (id_player, jumlah_diamond, harga) VALUES (?, ?, ?)");
  $stmt->bind_param("iii", $id_player, $jumlah_diamond, $harga);

  if ($stmt->execute()) {
    header("Location: ../payment/payment.html");
    exit;
  } else {
    echo "<script>alert('Gagal memproses pesanan');</script>";
  }
}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Turnamen</title>
  <link rel="stylesheet" href="../style.css">

  <style>
    /* ROOT */
    :root {
      --bg1: #36164bff;
      --bg2: #0a0c19ff;
      --card: rgba(128, 15, 113, 0.27);
      --border: rgba(255, 255, 255, 0.1);
      --text: #eaf1ff;
      --muted: #9ca6c2;
      --accent1: #7aa8ff;
      --accent2: #c299ff;
      --radius: 18px;
      --shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
      font-family: 'Inter', sans-serif;
    }

    /* ========== HEADER CLEAN ========== */
    header {
      width: 100%;
      padding: 20px 30px;
      /* tidak terlalu besar, supaya tidak mendorong kanan */
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.07);

      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    /* NAV */
    nav ul {
      display: flex;
      gap: 30px;
      list-style: none;
      padding: 0;
      margin: 0;
    }

    nav ul li a {
      color: #b395ff;
      text-decoration: none;
      font-size: 17px;
      font-weight: 500;
    }

    nav ul li a:hover {
      color: #ffffff;
    }

    /* AUTH BUTTONS */
    .auth-buttons {
      display: flex;
      gap: 12px;
    }

    .auth-buttons a {
      padding: 8px 20px;
      background: linear-gradient(135deg, #8ab4ff, #b694ff);
      border-radius: 10px;
      color: #0b1226;
      text-decoration: none;
      font-weight: 700;
      transition: .25s;
    }

    .auth-buttons a:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 14px rgba(140, 116, 255, .45);
    }


    .logo {
      font-size: 28px;
      font-weight: bold;
      color: #7db3ff;
    }

    nav ul {
      display: flex;
      gap: 35px;
      list-style: none;
      /* HILANGKAN BULLET */
      margin: 0;
      padding: 0;
    }

    nav ul li a {
      color: #b395ff;
      text-decoration: none;
      font-size: 18px;
    }

    nav ul li a:hover {
      color: #ffffff;
    }

    .auth-buttons {
      display: flex;
      gap: 12px;
    }

    .auth-buttons a {
      padding: 6px 15px;
      background: #ffffff;
      border-radius: 6px;
      text-decoration: none;
      color: #000;
      font-weight: 600;
    }

    body {
      margin: 0;
      background: linear-gradient(180deg, var(--bg1), var(--bg2));
      color: var(--text);
    }

    /* NAV MENU */
    nav ul {
      display: flex;
      gap: 35px;
      list-style: none;
      padding: 0;
      margin: 0;
    }

    nav ul li a {
      color: #b395ff;
      text-decoration: none;
      font-size: 18px;
    }

    nav ul li a:hover {
      color: white;
    }

    /* AUTH BUTTONS */
    .auth-buttons {
      display: flex;
      gap: 14px;
    }

    .auth-buttons a {
      padding: 8px 20px;
      background: linear-gradient(135deg, #8ab4ff, #b694ff);
      /* cosmic */
      border-radius: 12px;
      text-decoration: none;
      color: #0b1226;
      font-weight: 700;
      transition: 0.25s;
      display: flex;
      align-items: center;
    }

    .auth-buttons a:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 14px rgba(150, 130, 255, 0.45);
    }


    /* ------ PAGE ------ */
    main {
      padding: 45px 20px;
      display: flex;
      justify-content: center;
    }

    .topup-card {
      width: 100%;
      max-width: 1300px;
      /* ✔ CARD JADI LEBIH KECIL */
      padding: 32px;
      background: rgba(255, 255, 255, 0.06);
      border-radius: var(--radius);
      backdrop-filter: blur(15px);
      border: 1px solid var(--border);
      box-shadow: var(--shadow);
    }

    .page-title {
      text-align: center;
      margin-bottom: 28px;
      font-size: 2rem;
      font-weight: 700;
      background: linear-gradient(90deg, var(--accent1), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* INPUT */
    label {
      color: var(--muted);
      font-size: 14px;
      margin-bottom: 6px;
      display: block;
    }

    input {
      width: 100%;
      padding: 12px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.07);
      border: 1px solid rgba(255, 255, 255, 0.15);
      color: white;
      margin-bottom: 18px;
      transition: 0.2s;
    }

    input:focus {
      border-color: var(--accent1);
      background: rgba(255, 255, 255, 0.14);
      outline: none;
    }

    /* AMOUNTS */
    .amounts {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
      margin-bottom: 6px;
    }

    .amount {
      padding: 6px 4px;
      text-align: center;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.12);
      cursor: pointer;
      transition: .25s;
    }

    .amount:hover {
      background: rgba(255, 255, 255, 0.18);
    }

    .amount.selected {
      background: linear-gradient(90deg, var(--accent1), var(--accent2));
      color: #0b1a2d;
      border: none;
      font-weight: 700;
    }

    /* SUMMARY */
    .summary-row {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px dashed rgba(255, 255, 255, 0.15);
      margin-bottom: 6px;
    }

    /* BUTTON */
    .btn {
      width: 100%;
      padding: 15px;
      border: 0;
      border-radius: 12px;
      font-weight: 700;
      color: #0b1a2d;
      background: linear-gradient(90deg, var(--accent1), var(--accent2));
      box-shadow: var(--shadow);
      margin-top: 20px;
      cursor: pointer;
      transition: .25s;
    }

    .btn:hover {
      transform: translateY(-3px);
    }
  </style>
</head>

<body>

  <header>
    <nav>
      <ul>
        <li><a href="/index.php">Home</a></li>
        <li><a href="/pages/topup.php">Top-Up</a></li>
        <li><a href="/pages/joki.php" class="active">Joki</a></li>
        <li><a href="/pages/turnamen.php">Turnamen</a></li>
        <li><a href="/pages/berita.php">Berita</a></li>
      </ul>
    </nav>

    <div class="auth-buttons">
      <a href="../login/login.php">Login</a>
      <a href="../register/register.php">Register</a>
    </div>
  </header>

  <main>
    <div class="topup-card">
      <h2 class="page-title">Top Up Diamond</h2>

      <form method="POST" action="">
        <h2 style="margin-top:0;">Isi Data</h2>

        <label>User ID</label>
        <input type="text" placeholder="Masukkan User ID" name="id_player" required>

        <label>Pilih Jumlah Diamond</label>
        <div class="amounts" id="amounts">
          <div class="amount" data-value="3">3 DM</div>
          <div class="amount" data-value="10">10 DM</div>
          <div class="amount" data-value="12">12 DM</div>
          <div class="amount" data-value="14">14 DM</div>
          <div class="amount" data-value="18">18 DM</div>
          <div class="amount" data-value="86">86 DM</div>
          <div class="amount" data-value="130">130 DM</div>
          <div class="amount" data-value="172">172 DM</div>
          <div class="amount" data-value="257">257 DM</div>
          <div class="amount" data-value="344">344 DM</div>
        </div>

        <h2>Ringkasan</h2>

        <input type="hidden" name="jumlah_diamond" id="jumlah_diamond">
        <input type="hidden" name="harga" id="harga">

        <div class="summary-row">
          <span>Jumlah</span>
          <span id="sumAmount">-</span>
        </div>

        <div class="summary-row">
          <span>Total Bayar</span>
          <span id="sumTotal">-</span>
        </div>

        <button class="btn" type="button" onclick="window.location.href='../payment/payment.html'">
          Bayar Sekarang
        </button>

      </form>
    </div>
  </main>

  <script>
    // JS INTERAKTIF
    const amounts = document.querySelectorAll('.amount');
    const sumAmount = document.getElementById('sumAmount');
    const sumTotal = document.getElementById('sumTotal');

    amounts.forEach(a => {
      a.addEventListener('click', () => {
        amounts.forEach(x => x.classList.remove('selected'));
        a.classList.add('selected');

        const v = a.dataset.value;
        document.getElementById('jumlah_diamond').value = v;
        document.getElementById('harga').value = v * 210;

        sumAmount.textContent = v + " DM";
        sumTotal.textContent = "Rp " + (v * 210).toLocaleString("id-ID");
      });
    });
  </script>

</body>

</html>