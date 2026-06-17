<?php
session_start();
include 'Koneksi/db.php';

if ($_SESSION['user_type'] != 'mitra') {
    exit;
}

$id = intval($_GET['id']);

mysqli_query($conn, "
UPDATE pesanan
SET status='selesai'
WHERE id_pesanan='$id'
");

$data = mysqli_query($conn, "
SELECT s.id_petani
FROM pesanan p
JOIN stok s ON p.id_stok=s.id_stok
WHERE p.id_pesanan='$id'
");

$d = mysqli_fetch_assoc($data);

mysqli_query($conn, "
INSERT INTO notifikasi
(id_user, role, pesan)
VALUES
(
'" . $d['id_petani'] . "',
'petani',
'Pesanan telah selesai diterima mitra'
)
");

header("Location:index.php?menu=pemesanan");
exit;
