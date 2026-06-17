<?php
session_start();
require_once 'Koneksi/db.php';

function redirect_with_error($error)
{
    $_SESSION['login_error'] = $error;
    header('Location: login.php');
    exit();
}

if (isset($_SESSION['user_id']) && isset($_SESSION['user_type'])) {
    header('Location: index.php');
    exit();
}

$error_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        redirect_with_error('Username dan password harus diisi');
    }

    // CEK DI TABEL PETANI (DENGAN is_verified)
    $sql = "SELECT id_petani, nama, password, is_verified FROM petani WHERE username = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                // CEK STATUS VERIFIKASI
                if ($row['is_verified'] == 0) {
                    $error_message = 'Akun Anda masih menunggu verifikasi admin. Silakan hubungi admin.';
                } elseif ($row['is_verified'] == 2) {
                    $error_message = 'Akun Anda ditolak oleh admin.';
                } else {
                    $_SESSION['user_id'] = $row['id_petani'];
                    $_SESSION['user_type'] = 'petani';
                    $_SESSION['nama'] = $row['nama'];
                    header('Location: index.php');
                    exit();
                }
            } else {
                $error_message = 'Username atau password salah';
            }
        }
        $stmt->close();
    }

    // Jika belum ketemu, CEK DI TABEL MITRA (DENGAN is_verified)
    if (empty($error_message)) {
        $sql = "SELECT id_mitra, nama_perusahaan, password, is_verified FROM mitra WHERE username = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                if (password_verify($password, $row['password'])) {
                    // CEK STATUS VERIFIKASI
                    if ($row['is_verified'] == 0) {
                        $error_message = 'Akun Anda masih menunggu verifikasi admin. Silakan hubungi admin.';
                    } elseif ($row['is_verified'] == 2) {
                        $error_message = 'Akun Anda ditolak oleh admin.';
                    } else {
                        $_SESSION['user_id'] = $row['id_mitra'];
                        $_SESSION['user_type'] = 'mitra';
                        $_SESSION['nama'] = $row['nama_perusahaan'];
                        header('Location: index.php');
                        exit();
                    }
                } else {
                    $error_message = 'Username atau password salah';
                }
            } else {
                $error_message = 'Username atau password salah';
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Garam Desa Wini</title>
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
            background: linear-gradient(135deg, #2C5F8A 0%, #3A7BD5 50%, #4A90C4 100%);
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

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #b7c3e0;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group label i {
            margin-right: 8px;
            color: #4f7cff;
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
            background: rgba(255, 255, 255, 0.12);
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #4f7cff, #2E6BC5);
            color: white;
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

        .register-buttons {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .btn-register {
            flex: 1;
            padding: 10px;
            border-radius: 12px;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-register-petani {
            background: rgba(40, 167, 69, 0.15);
            border: 1px solid rgba(40, 167, 69, 0.5);
            color: #28a745;
        }

        .btn-register-petani:hover {
            background: #28a745;
            color: white;
            transform: translateY(-2px);
        }

        .btn-register-mitra {
            background: rgba(23, 162, 184, 0.15);
            border: 1px solid rgba(23, 162, 184, 0.5);
            color: #17a2b8;
        }

        .btn-register-mitra:hover {
            background: #17a2b8;
            color: white;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .login-image {
                min-height: 200px;
            }

            .register-buttons {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-image">
            <div class="image-caption">
                <i class="fas fa-leaf"></i> 🌾 Garam Desa Wini <i class="fas fa-tractor"></i>
            </div>
        </div>
        <div class="login-form">
            <h1 class="login-title">🌊 Login Sistem Garam</h1>
            <?php if (!empty($error_message)): ?>
                <div class="error-message"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error_message) ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</button>
            </form>
            <div class="divider">Belum punya akun?</div>
            <div class="register-buttons">
                <a href="register_petani.php" class="btn-register btn-register-petani"><i class="fas fa-tractor"></i> Daftar Petani</a>
                <a href="register_mitra.php" class="btn-register btn-register-mitra"><i class="fas fa-building"></i> Daftar Mitra</a>
            </div>
        </div>
    </div>
</body>

</html>