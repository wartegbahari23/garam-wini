<?php
header('Content-Type: application/json');
require_once '../Koneksi/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Hanya mitra yang bisa akses
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'mitra') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized access']);
    exit;
}

$query = "SELECT id_petani, nama, alamat, no_hp, lat, lng FROM petani WHERE lat IS NOT NULL AND lng IS NOT NULL";
$result = $conn->query($query);

if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
    exit;
}

$petani = [];
while ($row = $result->fetch_assoc()) {
    $petani[] = [
        'id' => $row['id_petani'],
        'nama' => $row['nama'],
        'alamat' => $row['alamat'],
        'no_hp' => $row['no_hp'],
        'lat' => (float)$row['lat'],
        'lng' => (float)$row['lng']
    ];
}

echo json_encode($petani);
$conn->close();
