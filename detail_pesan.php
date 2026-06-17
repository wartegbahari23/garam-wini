<?php
require 'auth_petani.php';
require_once 'Koneksi/db.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) die('ID tidak valid.');

$conn->query("UPDATE messages SET is_read = 1 WHERE id = $id");

$m = $conn->query("SELECT * FROM messages WHERE id = $id")->fetch_assoc();
if (!$m) die('Pesan tidak ditemukan.');
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Detail Pesan | Sistem Garam Desa Wini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            background: url('Icons/petani3.jpg') center/cover fixed no-repeat;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(126, 119, 224, .45);
            backdrop-filter: blur(6px);
        }

        .page-wrap {
            position: relative;
            z-index: 1;
            width: 92%;
            max-width: 800px;
            margin: 60px auto;
            padding: 35px 40px;
            background: rgba(255, 255, 255, .8);
            backdrop-filter: blur(8px);
            border-radius: 20px;
            box-shadow: 0 16px 32px rgba(0, 0, 0, .15);
        }
    </style>
</head>

<body>
    <div class="page-wrap">
        <a href="inbox_petani.php" class="btn btn-secondary mb-4">← Kembali</a>

        <h3 class="mb-3" style="color:#065a9c;font-weight:700">Detail Pesan</h3>

        <ul class="list-group mb-4">
            <li class="list-group-item"><strong>Nama:</strong> <?= htmlspecialchars($m['nama']) ?></li>
            <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($m['email']) ?></li>
            <li class="list-group-item"><strong>Metode:</strong>
                <?= $m['metode'] === 'antar' ? 'Diantar' : 'Ambil di lokasi' ?>
            </li>
            <?php if ($m['metode'] === 'antar' && !empty($m['alamat'])): ?>
                <li class="list-group-item"><strong>Alamat Pengantaran:</strong> <?= htmlspecialchars($m['alamat']) ?></li>
            <?php endif; ?>
            <li class="list-group-item"><strong>Waktu:</strong>
                <?= date('d/m/Y H:i', strtotime($m['created_at'])) ?>
            </li>
        </ul>

        <div class="card shadow">
            <div class="card-header bg-info-subtle"><strong>Isi Pesan</strong></div>
            <div class="card-body">
                <?= nl2br(htmlspecialchars($m['pesan'])) ?>
            </div>
        </div>
    </div>
</body>

</html>