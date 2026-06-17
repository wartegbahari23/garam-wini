<?php
session_start();
include 'Koneksi/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'petani') {
    exit("Akses ditolak");
}

$id_petani = $_SESSION['user_id'];

$id = intval($_GET['id']);
$status = $_GET['status'];

// Validasi status yang diperbolehkan
$allowed_status = ['disetujui', 'ditolak', 'diproses', 'dikirim', 'selesai'];
if (!in_array($status, $allowed_status)) {
    exit("Status tidak valid");
}

$data = mysqli_query($conn, "
SELECT p.*, s.id_petani
FROM pesanan p
JOIN stok s ON p.id_stok = s.id_stok
WHERE p.id_pesanan = '$id'
");

$pesanan = mysqli_fetch_assoc($data);

if (!$pesanan || $pesanan['id_petani'] != $id_petani) {
    exit("Pesanan tidak ditemukan");
}

// ========== UPDATE STATUS DAN PEMBAYARAN ==========
if ($status == 'selesai') {
    mysqli_query($conn, "
        UPDATE pesanan
        SET status = '$status', status_pembayaran = 'lunas'
        WHERE id_pesanan = '$id'
    ");
} else {
    mysqli_query($conn, "
        UPDATE pesanan
        SET status = '$status'
        WHERE id_pesanan = '$id'
    ");
}

// Tentukan pesan notifikasi dan jenis berdasarkan status
$notif = "";
$jenis = "";

switch ($status) {
    case 'disetujui':
        $notif = "✅ Pesanan #{$id} telah disetujui oleh petani";
        $jenis = "pesanan_disetujui";
        break;
    case 'ditolak':
        $notif = "❌ Pesanan #{$id} ditolak oleh petani";
        $jenis = "pesanan_ditolak";
        break;
    case 'diproses':
        $notif = "⚙️ Pesanan #{$id} sedang diproses oleh petani";
        $jenis = "pesanan_diproses";
        break;
    case 'dikirim':
        $notif = "🚚 Pesanan #{$id} sedang dalam perjalanan (dikirim)";
        $jenis = "pesanan_dikirim";
        break;
    case 'selesai':
        $notif = "✅ Pesanan #{$id} telah selesai. Terima kasih!";
        $jenis = "pesanan_selesai";
        break;
}

// NOTIFIKASI KE MITRA
mysqli_query($conn, "
INSERT INTO notifikasi
(
    id_user,
    role,
    pesan,
    jenis,
    id_referensi,
    created_at,
    status_baca
)
VALUES
(
    '{$pesanan['id_mitra']}',
    'mitra',
    '$notif',
    '$jenis',
    '$id',
    NOW(),
    0
)
");

// NOTIFIKASI KE PETANI (KONFIRMASI UPDATE STATUS)
$notif_petani = "";
$jenis_petani = "";

switch ($status) {
    case 'disetujui':
        $notif_petani = "✅ Anda telah menyetujui pesanan #{$id}";
        $jenis_petani = "update_status";
        break;
    case 'ditolak':
        $notif_petani = "❌ Anda telah menolak pesanan #{$id}";
        $jenis_petani = "update_status";
        break;
    case 'diproses':
        $notif_petani = "⚙️ Pesanan #{$id} sedang diproses";
        $jenis_petani = "update_status";
        break;
    case 'dikirim':
        $notif_petani = "🚚 Pesanan #{$id} telah dikirim";
        $jenis_petani = "update_status";
        break;
    case 'selesai':
        $notif_petani = "✅ Pesanan #{$id} telah selesai";
        $jenis_petani = "update_status";
        break;
}

mysqli_query($conn, "
INSERT INTO notifikasi
(
    id_user,
    role,
    pesan,
    jenis,
    id_referensi,
    created_at,
    status_baca
)
VALUES
(
    '$id_petani',
    'petani',
    '$notif_petani',
    '$jenis_petani',
    '$id',
    NOW(),
    0
)
");

// Redirect ke DETAIL PESANAN
$status_text = "";
switch ($status) {
    case 'disetujui':
        $status_text = "DISETUJUI";
        break;
    case 'ditolak':
        $status_text = "DITOLAK";
        break;
    case 'diproses':
        $status_text = "DIPROSES";
        break;
    case 'dikirim':
        $status_text = "DIKIRIM";
        break;
    case 'selesai':
        $status_text = "SELESAI";
        break;
}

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
            title: 'Berhasil!',
            text: 'Status pesanan berhasil diubah menjadi {$status_text}',
            confirmButtonColor: '#28a745',
            background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
            color: 'white',
            timer: 1500,
            showConfirmButton: true
        }).then(() => {
            window.location.href = 'detail_pesanan_petani.php?id={$id}';
        });
    </script>
</body>
</html>
";
exit;
