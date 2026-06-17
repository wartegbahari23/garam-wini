<?php
// kirim_notifikasi_petani.php
require_once 'Koneksi/db.php';

function kirimNotifikasiKePetani($conn, $id_petani, $pesan, $jenis, $id_referensi)
{
    $stmt = $conn->prepare("
        INSERT INTO notifikasi (id_user, role, pesan, jenis, id_referensi, created_at, status_baca)
        VALUES (?, 'petani', ?, ?, ?, NOW(), 0)
    ");
    $stmt->bind_param("issi", $id_petani, $pesan, $jenis, $id_referensi);
    return $stmt->execute();
}
