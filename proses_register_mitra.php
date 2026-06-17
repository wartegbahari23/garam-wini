<?php
session_start();
require_once 'Koneksi/db.php';

if (isset($_POST['submit'])) {

    // =====================================================
    // AMBIL DATA FORM
    // =====================================================

    $nama_perusahaan = trim($_POST['nama_perusahaan'] ?? '');
    $nama_pemilik = trim($_POST['nama_pemilik'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    // =====================================================
    // VALIDASI FIELD WAJIB
    // =====================================================

    $required_fields = ['nama_perusahaan', 'nama_pemilik', 'email', 'no_hp', 'username', 'password', 'password2'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            echo "
            <!DOCTYPE html>
            <html>
            <head>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            </head>
            <body>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Semua field wajib diisi!',
                    confirmButtonColor: '#dc3545',
                    background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                    color: 'white'
                }).then(() => {
                    window.location.href = 'register_mitra.php';
                });
            </script>
            </body>
            </html>
            ";
            exit;
        }
    }

    // =====================================================
    // VALIDASI PASSWORD
    // =====================================================

    if ($password !== $password2) {
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Password tidak cocok!',
                confirmButtonColor: '#dc3545',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white'
            }).then(() => {
                window.location.href = 'register_mitra.php';
            });
        </script>
        </body>
        </html>
        ";
        exit;
    }

    // Enkripsi password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $tanggal = date('Y-m-d');

    // =====================================================
    // CEK USERNAME SUDAH ADA
    // =====================================================

    $cek = $conn->prepare("SELECT * FROM mitra WHERE username=?");
    $cek->bind_param("s", $username);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Username sudah digunakan!',
                confirmButtonColor: '#dc3545',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white'
            }).then(() => {
                window.location.href = 'register_mitra.php';
            });
        </script>
        </body>
        </html>
        ";
        exit;
    }

    // =====================================================
    // CEK EMAIL SUDAH ADA
    // =====================================================

    $cek_email = $conn->prepare("SELECT * FROM mitra WHERE email=?");
    $cek_email->bind_param("s", $email);
    $cek_email->execute();
    $result_email = $cek_email->get_result();

    if ($result_email->num_rows > 0) {
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Email sudah terdaftar!',
                confirmButtonColor: '#dc3545',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white'
            }).then(() => {
                window.location.href = 'register_mitra.php';
            });
        </script>
        </body>
        </html>
        ";
        exit;
    }

    // =====================================================
    // CEK NO HP SUDAH ADA
    // =====================================================

    $cek_hp = $conn->prepare("SELECT * FROM mitra WHERE no_hp=?");
    $cek_hp->bind_param("s", $no_hp);
    $cek_hp->execute();
    $result_hp = $cek_hp->get_result();

    if ($result_hp->num_rows > 0) {
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Nomor HP sudah terdaftar!',
                confirmButtonColor: '#dc3545',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white'
            }).then(() => {
                window.location.href = 'register_mitra.php';
            });
        </script>
        </body>
        </html>
        ";
        exit;
    }

    // =====================================================
    // INSERT DATA KE DATABASE (HAPUS BIDANG USAHA)
    // =====================================================

    $stmt = $conn->prepare("
        INSERT INTO mitra
        (
            nama_perusahaan,
            nama_pemilik,
            alamat,
            no_hp,
            email,
            username,
            password,
            is_verified,
            tanggal_kerja_sama,
            status
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?, 'aktif')
    ");

    $stmt->bind_param(
        "ssssssss",
        $nama_perusahaan,
        $nama_pemilik,
        $alamat,
        $no_hp,
        $email,
        $username,
        $hashed_password,
        $tanggal
    );

    // =====================================================
    // JIKA BERHASIL REGISTER
    // =====================================================

    if ($stmt->execute()) {

        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Pendaftaran Berhasil!',
                html: 'Akun Anda telah terdaftar.<br><br>Silakan menunggu verifikasi dari admin.<br><br>Admin akan memverifikasi akun Anda dalam waktu 1x24 jam.',
                confirmButtonColor: '#4f7cff',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'login.php';
            });
        </script>
        </body>
        </html>
        ";
        exit;
    } else {

        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Registrasi gagal! Silakan coba lagi.',
                confirmButtonColor: '#dc3545',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white'
            }).then(() => {
                window.location.href = 'register_mitra.php';
            });
        </script>
        </body>
        </html>
        ";
    }
} else {

    header("Location: register_mitra.php");
    exit;
}
