<?php
include '../koneksi.php';
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $register_query = "INSERT INTO user (username, password) VALUES ('$username', '$password')";
    $register = mysqli_query($conn, $register_query);
    if ($register) {
        echo "<p style='color:lime;text-align:center;'>Register berhasil!</p>";
    } else {
        echo "<p style='color:red;text-align:center;'>Gagal: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0d1117, #1f2937);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .register-container {
            background: #111827;
            padding: 25px 35px;
            border-radius: 12px;
            width: 320px;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }

        .register-container h3 {
            text-align: center;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        .register-container input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            margin-top: 8px;
            margin-bottom: 15px;
            background: #1f2937;
            color: #fff;
        }

        .register-container button {
            width: 100%;
            padding: 10px;
            background: #10b981;
            border: none;
            color: white;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .register-container button:hover {
            background: #059669;
        }
    </style>

</head>
<body>

<div class="register-container">
    <h3>Buat Akun</h3>

    <form method="POST" action="">
        <input type="text" name="username" placeholder="Masukkan Username">
        <input type="password" name="password" placeholder="Masukkan Password">
        <button type="submit" name="register">Register</button>
    </form>
</div>

</body>
</html>
