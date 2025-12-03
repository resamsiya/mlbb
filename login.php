<?php
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['choose'];


    $admin_username = "mrstrawhat";
    $admin_password = "mugiwara";

    if($role == "admin" && $username == "mrstrawhat" && $password =="mugiwara"){ header("Location: ../admin_page/index.php");
        exit();
    }

    if($role == "user") {
        include '../koneksi.php';
        $login_query = "SELECT * FROM user WHERE username='$username' AND password='$password'";
        $result = mysqli_query($conn, $login_query);

        if (mysqli_num_rows($result) == 1) {
            header("Location: ../index.php");
            exit();
        } else {
            echo "<p style='color:red;'>Login gagal: Username atau password salah.</p>";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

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

        .login-container {
            background: #111827;
            padding: 25px 35px;
            border-radius: 12px;
            width: 320px;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }

        .login-container h3 {
            text-align: center;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        .login-container input,
        .login-container select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            margin-top: 8px;
            margin-bottom: 15px;
            background: #1f2937;
            color: #fff;
        }

        .login-container input::placeholder {
            color: #9ca3af;
        }

        .login-container button {
            width: 100%;
            padding: 10px;
            background: #3b82f6;
            border: none;
            color: white;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-container button:hover {
            background: #2563eb;
        }

        p {
            margin-bottom: 5px;
            font-size: 14px;
        }

    </style>

</head>
<body>

<div class="login-container">
    <h3>Log-in</h3>

    <form method="POST" action="">
        Username :
        <input type="text" name="username" placeholder="Masukkan Username">

        Password :
        <input type="password" name="password" placeholder="Masukkan Password">

        <p>Login sebagai :</p>
        <select name="choose">
            <option value="admin">Admin</option>
            <option value="user">User</option>
        </select>

        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>
