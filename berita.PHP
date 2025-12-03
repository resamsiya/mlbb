<?php
include '../koneksi.php';
$sql = "SELECT * FROM news";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita</title>

    <!-- Link CSS cosmic -->
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <!-- Efek glowing & stars background -->
    <div class="bg-glow"></div>
    <div class="bg-glow"></div>
    <div class="stars"></div>

    <!-- === NAVBAR === -->
    <header>
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/pages/topup.php">Top-Up</a></li>
                <li><a href="/pages/joki.php">Joki</a></li>
                <li><a href="/pages/turnamen.php">Turnamen</a></li>
                <li><a href="/pages/berita.php" class="active">Berita</a></li>
            </ul>
        </nav>

        <div class="auth-buttons">
            <button class="login-btn"><a href="../login/login.php" style="text-decoration:none ;color:white">Login</a></button>
            <button class="signup-btn"><a href="../register/register.php" style="text-decoration:none ;color:white">Register</a></button>
        </div>
    </header>

    <!-- === PAGE TITLE === -->
    <section class="fanart-section" style="margin-top: 120px;">
        <h3>📰 Berita Terbaru</h3>

        <div class="fanart-gallery">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="fanart-item" style="width: 100%; max-width: 700px; text-align:left;">
                    <h4 style="color:white; margin-bottom:10px;"><?= $row['judul'] ?></h4>
                    <p><?= $row['isi'] ?></p>
                    <i style="color:#a8b6ff;"><?= $row['penutup'] ?></i>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- === FOOTER === -->
    <footer>
        <p>© 2025 Galaxy Topup • All Rights Reserved</p>
    </footer>

</body>

</html>
