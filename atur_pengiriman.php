<?php
include 'Koneksi/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $waktu_kirim = date('Y-m-d H:i:s');

    $update = mysqli_query($conn, "UPDATE pesanan 
                                   SET status = 'selesai', 
                                       waktu_kirim = '$waktu_kirim' 
                                   WHERE id_pesanan = $id");

    if ($update) {
        echo "<script>alert('Pesanan berhasil diatur dan ditandai selesai.');
              window.location='index.php?menu=dashboard_petani';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui status pesanan!');</script>";
    }
} else {
    echo "ID pesanan tidak valid.";
}
