<?php
session_start();
require_once 'Koneksi/db.php';

function redirect_with_error($error)
{
    $_SESSION['login_error'] = $error;
    header('Location: login_admin.php');
    exit();
}

if (isset($_SESSION['admin_id']) && isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        redirect_with_error('Username dan password harus diisi');
    }

    // QUERY SEDERHANA TANPA HASH
    $sql = "SELECT id_admin, username, password, nama FROM admin WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // PLAIN TEXT COMPARISON (LANGSUNG BANDINGKAN)
        if ($password == $row['password']) {
            $_SESSION['admin_id'] = $row['id_admin'];
            $_SESSION['admin_username'] = $row['username'];
            $_SESSION['admin_nama'] = $row['nama'];
            $_SESSION['admin_logged_in'] = true;

            header('Location: admin_dashboard.php');
            exit();
        } else {
            redirect_with_error('Password salah');
        }
    } else {
        redirect_with_error('Username tidak ditemukan');
    }
}

$error_message = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sistem Garam Desa Wini</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-style: italic;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #2C5F8A 0%, #3A7BD5 50%, #4A90C4 100%) !important;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            max-width: 950px;
            width: 100%;
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
            border: 1px solid rgba(70, 120, 255, 0.3);
            border-radius: 25px;
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        }

        .login-image {
            flex: 1;
            min-width: 250px;
            background: url('icons/petani.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding: 30px;
        }

        .image-caption {
            color: white;
            text-align: center;
            background: rgba(0, 0, 0, 0.4);
            padding: 10px 15px;
            border-radius: 20px;
            font-size: 14px;
            backdrop-filter: blur(4px);
            font-weight: bold;
            width: 100%;
        }

        .login-form {
            flex: 1;
            min-width: 300px;
            padding: 40px 35px;
        }

        .login-title {
            text-align: center;
            color: #4f7cff;
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .admin-badge {
            display: inline-block;
            background: rgba(255, 193, 7, 0.2);
            border: 1px solid #ffc107;
            color: #ffc107;
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 20px;
            margin-left: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #b7c3e0;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid rgba(70, 120, 255, 0.3);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.08);
            color: white;
            font-size: 15px;
        }

        .form-control:focus {
            outline: none;
            border-color: #4f7cff;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #ffc107, #e0a800);
            color: #333;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
        }

        .error-message {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.5);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 20px;
            text-align: center;
            color: #ff6b6b;
            font-size: 14px;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 25px 0 20px;
            color: #8fa3d1;
            font-size: 12px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(70, 120, 255, 0.3);
        }

        .divider::before {
            margin-right: 15px;
        }

        .divider::after {
            margin-left: 15px;
        }

        .btn-back {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            background: rgba(108, 117, 125, 0.15);
            border: 1px solid rgba(108, 117, 125, 0.5);
            color: #adb5bd;
        }

        .btn-back:hover {
            background: #6c757d;
            color: white;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .login-image {
                min-height: 200px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-image">
            <div class="image-caption">
                <i class="fas fa-user-shield"></i> 👑 Panel Administrator <i class="fas fa-chart-line"></i>
            </div>
        </div>
        <div class="login-form">
            <h1 class="login-title">
                <i class="fas fa-user-cog"></i> Login Admin
                <span class="admin-badge">ADMIN</span>
            </h1>
            <?php if (!empty($error_message)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Username Admin</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username admin" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password admin" required>
                </div>
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login sebagai Admin
                </button>
            </form>
            <div class="divider">
                <i class="fas fa-arrow-left"></i> Kembali ke
            </div>
            <a href="login.php" class="btn-back">
                <i class="fas fa-users"></i> Halaman Login User
            </a>
        </div>
    </div>
</body>

</html>