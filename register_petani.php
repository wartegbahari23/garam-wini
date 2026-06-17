<?php
session_start();
require_once 'Koneksi/db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    $alamat = trim($_POST['alamat'] ?? '');

    $error = '';

    if (empty($nama) || empty($email) || empty($no_hp) || empty($username) || empty($password) || empty($password2)) {
        $error = "Semua field wajib diisi!";
    } elseif ($password !== $password2) {
        $error = "Password tidak cocok!";
    } else {
        // Cek username sudah ada
        $cek = $conn->prepare("SELECT id_petani FROM petani WHERE username = ?");
        $cek->bind_param("s", $username);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $error = "Username sudah digunakan!";
        } else {
            // Cek email sudah ada
            $cek_email = $conn->prepare("SELECT id_petani FROM petani WHERE email = ?");
            $cek_email->bind_param("s", $email);
            $cek_email->execute();
            $cek_email->store_result();

            if ($cek_email->num_rows > 0) {
                $error = "Email sudah terdaftar!";
            } else {
                // Cek no hp sudah ada
                $cek_hp = $conn->prepare("SELECT id_petani FROM petani WHERE no_hp = ?");
                $cek_hp->bind_param("s", $no_hp);
                $cek_hp->execute();
                $cek_hp->store_result();

                if ($cek_hp->num_rows > 0) {
                    $error = "Nomor HP sudah terdaftar!";
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);

                    $sql = "INSERT INTO petani (nama, email, no_hp, username, password, alamat, is_verified, tanggal_daftar) 
                            VALUES (?, ?, ?, ?, ?, ?, 1, CURDATE())";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ssssss", $nama, $email, $no_hp, $username, $hash, $alamat);

                    if ($stmt->execute()) {
                        echo "<script>
                            alert('✅ Pendaftaran Berhasil! Silakan login.');
                            window.location.href = 'login.php';
                        </script>";
                        exit;
                    } else {
                        $error = "Gagal mendaftar: " . $conn->error;
                    }
                    $stmt->close();
                }
                $cek_hp->close();
            }
            $cek_email->close();
        }
        $cek->close();
    }

    if (!empty($error)) {
        echo "<script>alert('❌ $error'); window.location.href='register_petani.php';</script>";
        exit;
    }
} else {
    header("Location: register_petani.php");
    exit;
}
