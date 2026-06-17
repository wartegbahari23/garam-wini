<?php
session_start();
require_once 'Koneksi/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'mitra') {
    header("Location: login.php");
    exit;
}

$id_mitra = $_SESSION['user_id'];
$id_pesanan = (int)$_GET['id'];
$status = $_GET['status'];

// Validasi status
if ($status !== 'selesai') {
    header("Location: index.php?menu=pemesanan");
    exit;
}

// Cek apakah pesanan milik mitra ini dan statusnya 'dikirim'
$cek = query("
    SELECT p.*, s.id_petani, pr.jenis_garam
    FROM pesanan p
    JOIN stok s ON p.id_stok = s.id_stok
    JOIN produk pr ON s.id_produk = pr.id_produk
    WHERE p.id_pesanan = $id_pesanan AND p.id_mitra = $id_mitra AND p.status = 'dikirim'
");

if (count($cek) === 0) {
    header("Location: index.php?menu=pemesanan");
    exit;
}

$data = $cek[0];
$id_petani = $data['id_petani'];

// ========== UPDATE STATUS DAN PEMBAYARAN ==========
mysqli_query($conn, "
    UPDATE pesanan 
    SET status = 'selesai', status_pembayaran = 'lunas' 
    WHERE id_pesanan = $id_pesanan
");

// Kirim notifikasi ke petani
mysqli_query($conn, "
    INSERT INTO notifikasi (id_user, role, pesan, jenis, id_referensi, created_at, status_baca)
    VALUES ($id_petani, 'petani', '✅ Pesanan #{$id_pesanan} telah dikonfirmasi selesai oleh mitra', 'pesanan_selesai', $id_pesanan, NOW(), 0)
");

// Redirect ke detail pesanan dengan SweetAlert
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
            title: 'Pesanan Selesai!',
            text: 'Pesanan telah selesai. Status pembayaran: LUNAS',
            confirmButtonColor: '#28a745',
            background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
            color: 'white',
            timer: 1500,
            showConfirmButton: true
        }).then(() => {
            window.location.href = 'detail_pesanan.php?id=$id_pesanan';
        });
    </script>
</body>
</html>
";
exit;
