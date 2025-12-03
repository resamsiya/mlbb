<?php
include '../koneksi.php';
$sql = "SELECT * FROM joki_service";
$result = mysqli_query($conn, $sql);

if (isset($_POST['pesan_joki'])) {
    $id_akun = $_POST['id'];
    $password_akun = $_POST['password'];
    $paket_joki = $_POST['paket_joki'];

    $joki_input = "INSERT INTO joki_orders (id_game, password, paket_joki) VALUES ('$id_akun', '$password_akun', '$paket_joki')";
    mysqli_query($conn, $joki_input);
}

$sql2 = "SELECT * FROM joki_service";
$result2 = mysqli_query($conn, $sql2);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joki</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <!-- Background efek -->
    <div class="bg-glow"></div>
    <div class="bg-glow"></div>
    <div class="stars"></div>

    <!-- NAVBAR -->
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
            <button class="login-btn"><a href="../login/login.php" style="text-decoration:none ;color:white">Login</a></button>
            <button class="signup-btn"><a href="../register/register.php" style="text-decoration:none ;color:white">Register</a></button>
        </div>
    </header>

    <section class="fanart-section" style="margin-top: 120px;">
        <h3>🎮 Jasa Joki Game</h3>

        <div class="fanart-gallery">
            <div class="fanart-item" style="width:100%; max-width:650px;">
                <form method="POST" action="">
                    <p style="color:white;">ID Akun Game :</p>
                    <input type="text" name="id" placeholder="Masukkan ID" required style="width:100%; padding:10px; border-radius:10px; margin-bottom:15px;">

                    <p style="color:white;">Password Akun :</p>
                    <input type="password" name="password" placeholder="Masukkan Password" required style="width:100%; padding:10px; border-radius:10px; margin-bottom:15px;">

                    <p style="color:white;">Pilih Paket Joki :</p>
                    <select name="paket_joki" required style="width:100%; padding:10px; border-radius:10px; margin-bottom:20px;">
                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                            <option value="<?= $row['id'] ?>"><?= $row['paket']; ?> - Rp<?= $row['harga']; ?></option>
                        <?php } ?>
                    </select>

                    <button type="submit" name="pesan_joki" class="view-more-btn" style="width:100%;">Pesan Joki</button>
                </form>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2025 Galaxy Topup • All Rights Reserved</p>
    </footer>

</body>

</html>
