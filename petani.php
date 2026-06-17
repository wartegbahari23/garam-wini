<?php
session_start();
include 'Koneksi/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Check in petani table
    $petani = query("SELECT * FROM petani WHERE username = '$username'");
    if (count($petani) === 1) {
        if (password_verify($password, $petani[0]['password'])) {
            $_SESSION['user_id'] = $petani[0]['id_petani'];
            $_SESSION['user_type'] = 'petani';
            $_SESSION['nama'] = $petani[0]['nama'];
            header("Location: index.php");
            exit();
        }
    }

    // Check in mitra table
    $mitra = query("SELECT * FROM mitra WHERE username = '$username'");
    if (count($mitra) === 1) {
        if (password_verify($password, $mitra[0]['password'])) {
            $_SESSION['user_id'] = $mitra[0]['id_mitra'];
            $_SESSION['user_type'] = 'mitra';
            $_SESSION['nama'] = $mitra[0]['nama_perusahaan'];
            header("Location: index.php");
            exit();
        }
    }

    echo "<script>alert('Username atau password salah!'); window.location='login.php';</script>";
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login - Sistem Garam Desa Wini</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
        }

        h2 {
            color: #2c3e50;
            text-align: center;
        }

        form {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        button {
            background: #3498db;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #2980b9;
        }
    </style>
</head>

<body>
    <h2>Login Sistem Garam Desa Wini</h2>
    <form method="POST">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</body>

</html>