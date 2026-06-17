<?php
require_once 'Koneksi/db.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    $no_hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    // Validasi field wajib
    if (empty($nama) || empty($email) || empty($username) || empty($password) || empty($password2) || empty($no_hp)) {
        $error = "Semua field wajib diisi.";
    } elseif ($password !== $password2) {
        $error = "Password tidak cocok.";
    } else {
        // Cek username sudah ada
        $cek = $conn->prepare("SELECT id_petani FROM petani WHERE username = ?");
        $cek->bind_param("s", $username);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $error = "Username sudah digunakan, silakan pilih yang lain.";
        } else {
            // Cek email sudah ada
            $cek_email = $conn->prepare("SELECT id_petani FROM petani WHERE email = ?");
            $cek_email->bind_param("s", $email);
            $cek_email->execute();
            $cek_email->store_result();

            if ($cek_email->num_rows > 0) {
                $error = "Email sudah terdaftar, silakan gunakan email lain.";
            } else {
                // Cek no hp sudah ada
                $cek_hp = $conn->prepare("SELECT id_petani FROM petani WHERE no_hp = ?");
                $cek_hp->bind_param("s", $no_hp);
                $cek_hp->execute();
                $cek_hp->store_result();

                if ($cek_hp->num_rows > 0) {
                    $error = "Nomor HP sudah terdaftar, silakan gunakan nomor lain.";
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);

                    // PERBAIKAN: Query dengan urutan yang benar
                    $stmt = $conn->prepare("
                        INSERT INTO petani 
                        (nama, alamat, no_hp, email, username, password, is_verified, tanggal_daftar) 
                        VALUES (?, ?, ?, ?, ?, ?, 0, CURDATE())
                    ");

                    $stmt->bind_param("ssssss", $nama, $alamat, $no_hp, $email, $username, $hash);

                    if ($stmt->execute()) {
                        echo "<!DOCTYPE html>
                        <html>
                        <head>
                            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                        </head>
                        <body>
                        <script>
                            Swal.fire({
                                icon: 'success',
                                title: 'Pendaftaran Berhasil!',
                                text: 'Akun Anda telah terdaftar. Silakan login.',
                                confirmButtonColor: '#28a745',
                                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                                color: 'white'
                            }).then(() => {
                                window.location.href = 'login.php';
                            });
                        </script>
                        </body>
                        </html>";
                        exit;
                    } else {
                        $error = "Pendaftaran gagal: " . mysqli_error($conn);
                    }
                    $stmt->close();
                }
                $cek_hp->close();
            }
            $cek_email->close();
        }
        $cek->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Petani - Sistem Garam Desa Wini</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-style: italic;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2C5F8A 0%, #3A7BD5 50%, #4A90C4 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-container {
            max-width: 500px;
            width: 100%;
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
            border: 1px solid rgba(70, 120, 255, 0.3);
            border-radius: 25px;
            padding: 35px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        }

        .register-title {
            text-align: center;
            color: #4f7cff;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .info-verifikasi {
            background: rgba(79, 124, 255, 0.1);
            border: 1px solid rgba(79, 124, 255, 0.3);
            border-radius: 12px;
            padding: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 12px;
            color: #b7c3e0;
        }

        .info-verifikasi i {
            color: #ffc107;
            margin-right: 5px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            color: #b7c3e0;
            margin-bottom: 5px;
            font-size: 12px;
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
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #4f7cff;
            background: rgba(255, 255, 255, 0.12);
        }

        .form-control::placeholder {
            color: #8fa3d1;
        }

        .btn-register {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #4f7cff, #2E6BC5);
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #2E6BC5, #1a4a8f);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid rgba(70, 120, 255, 0.2);
            color: #b7c3e0;
            font-size: 12px;
        }

        .login-link a {
            color: #4f7cff;
            text-decoration: none;
        }

        .error {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.5);
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
            color: #ff6b6b;
        }

        @media (max-width: 768px) {
            .register-container {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="register-container">
        <h1 class="register-title">
            <i class="fas fa-tractor"></i> Daftar Petani
        </h1>

        <div class="info-verifikasi">
            <i class="fas fa-clock"></i> Setelah mendaftar, akun Anda akan diverifikasi oleh admin terlebih dahulu.
        </div>

        <?php if (!empty($error)): ?>
            <div class="error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama lengkap" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-phone"></i> No HP</label>
                <input type="text" name="no_hp" class="form-control" placeholder="Nomor HP" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-map-marker-alt"></i> Alamat</label>
                <input type="text" name="alamat" class="form-control" placeholder="Alamat">
            </div>

            <div class="form-group">
                <label><i class="fas fa-user-circle"></i> Username</label>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock"></i> Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock"></i> Konfirmasi Password</label>
                <input type="password" name="password2" class="form-control" placeholder="Konfirmasi password" required>
            </div>

            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus"></i> Daftar
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login di sini</a>
        </div>
    </div>

</body>

</html>