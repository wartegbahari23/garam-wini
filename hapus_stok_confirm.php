<?php
session_start();
require_once 'Koneksi/db.php';

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['user_type'] !== 'petani'
) {
    header('Location: login.php');
    exit();
}

$id_stok = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$id_petani = (int)$_SESSION['user_id'];

// Ambil data stok untuk ditampilkan di konfirmasi
$stok = query("
    SELECT s.*, p.jenis_garam 
    FROM stok s
    JOIN produk p ON s.id_produk = p.id_produk
    WHERE s.id_stok = $id_stok AND s.id_petani = $id_petani
");

if (count($stok) === 0) {
    header('Location: index.php?menu=stok');
    exit();
}

$data = $stok[0];
?>

<!DOCTYPE html>
<html>

<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <script>
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Ingin menghapus stok <?= $data['jenis_garam'] ?> (<?= $data['jumlah_kg'] ?> kg)?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
            color: 'white'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'hapus_stok.php?id=<?= $id_stok ?>';
            } else {
                window.location.href = 'index.php?menu=stok';
            }
        });
    </script>
</body>

</html>