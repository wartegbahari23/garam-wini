<?php
session_start();

require '../Koneksi/db.php';

if (!isset($_SESSION['user_id'])) {

    echo json_encode([
        'count' => 0
    ]);

    exit;
}

$id_user = $_SESSION['user_id'];

$q = mysqli_query($conn, "

SELECT COUNT(*) as total

FROM notifikasi

WHERE id_user='$id_user'

AND role='petani'

AND status_baca=0

");

$data = mysqli_fetch_assoc($q);

header('Content-Type: application/json');

echo json_encode([

    'count' => (int)$data['total']

]);
