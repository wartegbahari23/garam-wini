<?php
// ---------------------------------------------------------------
// api/unread_count.php
// Kembalikan jumlah pesan belum dibaca (JSON) untuk badge JS
// ---------------------------------------------------------------
require_once '../Koneksi/db.php';   // sesuaikan path jika folder berbeda

$count = 0;
$res   = $conn->query("SELECT COUNT(*) AS c FROM messages WHERE is_read = 0");
if ($res) $count = (int)$res->fetch_assoc()['c'];

header('Content-Type: application/json');
echo json_encode(['count' => $count]);
