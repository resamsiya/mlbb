<?php
include '../koneksi.php';
$sql = "SELECT * FROM top_up_orders";
$result = mysqli_query($conn, $sql);

$sql2 = "SELECT * FROM joki_orders";
$result2 = mysqli_query($conn, $sql2);
?>
<?php
if (isset($_POST['upload_berita'])) {
    $judul = $_POST['judul_berita'];
    $isi = $_POST['isi_berita'];
    $penutup = $_POST['penutup_berita'];
    
    $input_berita = "INSERT INTO news (judul, isi, penutup) VALUES ('$judul', '$isi', '$penutup')";
    mysqli_query($conn, $input_berita);
}

if (isset($_POST['upload_joki_service'])) {
    $paket_joki = $_POST['paket_joki'];
    $harga_joki = $_POST['harga_joki'];

    $input_joki_service = "INSERT INTO joki_service (paket, harga) VALUES ('$paket_joki', '$harga_joki')";
    mysqli_query($conn, $input_joki_service);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: white;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        ul {
            display: flex;
            gap: 20px;
            justify-content: center;
            list-style: none;
            padding: 0;
        }

        ul li a {
            text-decoration: none;
            color: #38bdf8;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1e293b;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        table th {
            background: #334155;
            padding: 12px;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #334155;
        }

        button {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            color: white;
        }

        .done-btn { background: #22c55e; }
        .back-btn { background: #ef4444; }

        textarea {
            width: 100%;
            height: 70px;
            background: #1e293b;
            border: none;
            border-radius: 8px;
            color: white;
            padding: 10px;
            margin-bottom: 10px;
        }

        .form-section {
            background: #1e293b;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .form-section button {
            background: #3b82f6;
        }
    </style>
</head>

<body>

    <h2>Admin Page</h2>

    <ul>
        <li><a href="#top_up">Top Up</a></li>
        <li><a href="#joki">Joki</a></li>
        <li><a href="#turnamen">Turnamen</a></li>
        <li><a href="#berita">Berita</a></li>
    </ul>

    <!-- TOP UP ORDERS -->
    <h3 id="top_up">Top Up Orders</h3>
    <table>
        <tr>
            <th>No</th>
            <th>ID Player</th>
            <th>Jumlah Top Up</th>
            <th>Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['id_player'] ?></td>
                <td><?= $row['jumlah_diamond'] ?></td>
                <td>
                    <form action="" method="POST">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">

                        <?php if ($row['status'] == "Belum") { ?>
                            <button type="submit" name="set_selesai" class="done-btn">Tandai Selesai</button>
                        <?php } else { ?>
                            <button type="submit" name="set_belum" class="back-btn">Kembalikan Belum</button>
                        <?php } ?>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <!-- BERITA -->
    <h3 id="berita">Upload Berita</h3>
    <div class="form-section">
        <form method="POST" action="">
            <textarea name="judul_berita" placeholder="Judul Berita"></textarea>
            <textarea name="isi_berita" placeholder="Isi Berita"></textarea>
            <textarea name="penutup_berita" placeholder="Penutup Berita"></textarea>
            <button type="submit" name="upload_berita">Upload Berita</button>
        </form>
    </div>

    <!-- JOKI ORDERS -->
    <h3 id="joki">Joki Orders</h3>
    <table>
        <tr>
            <th>No</th>
            <th>ID Game</th>
            <th>Password</th>
            <th>Paket Joki</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result2)) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['id_game'] ?></td>
                <td><?= $row['password'] ?></td>
                <td><?= $row['paket_joki'] ?></td>
            </tr>
        <?php } ?>
    </table>

    <!-- JOKI SERVICE -->
    <h3 id="joki_service">Tambah Joki Service</h3>
    <div class="form-section">
        <form method="POST" action="">
            <textarea name="paket_joki" placeholder="Paket Joki"></textarea>
            <textarea name="harga_joki" placeholder="Harga Joki"></textarea>
            <button type="submit" name="upload_joki_service">Upload Joki Service</button>
        </form>
    </div>

</body>
</html>
