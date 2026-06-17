<?php
require_once 'Koneksi/db.php'; // pastikan file ini ada dan berisi fungsi query()

// Ambil data dari database
$produk = query("SELECT * FROM produk ORDER BY jenis_garam");
$stokTersedia = query("
SELECT
    s.*,
    p.jenis_garam,
    p.gambar,
    pt.nama AS nama_petani
FROM stok s
JOIN produk p ON s.id_produk = p.id_produk
JOIN petani pt ON s.id_petani = pt.id_petani
WHERE s.status='tersedia'
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Mitra - Lihat Produk</title>
    <style>
        /* TEMA BIRU SEDANG - KONSISTEN DENGAN INDEX */
        * {
            font-style: italic !important;
        }

        body {
            background: linear-gradient(135deg, #2C5F8A 0%, #3A7BD5 50%, #4A90C4 100%) !important;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }

        .card {
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
            border: 1px solid rgba(70, 120, 255, 0.3);
            border-radius: 25px;
            padding: 25px;
            margin-bottom: 30px;
            color: white;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeIn 0.8s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
        }

        h3 {
            margin-top: 0;
            color: #4f7cff;
            font-size: 24px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(70, 120, 255, 0.3);
            font-weight: bold;
        }

        h4 {
            color: white;
            font-size: 18px;
            margin: 0 0 10px 0;
        }

        p {
            color: #b7c3e0;
            margin: 5px 0;
        }

        /* Produk Item */
        .produk-item {
            border: 1px solid rgba(70, 120, 255, 0.3);
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            gap: 25px;
            align-items: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .produk-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(70, 120, 255, 0.5);
        }

        .produk-item img {
            width: 130px;
            height: 130px;
            border-radius: 16px;
            object-fit: cover;
            background: white;
            padding: 5px;
            border: 1px solid rgba(70, 120, 255, 0.3);
        }

        /* Tabel Stok */
        .table-stok {
            width: 100%;
            border-collapse: collapse;
            background: #0d1117 !important;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .table-stok thead tr {
            background: #1a2a4a !important;
        }

        .table-stok thead th {
            color: #ffffff !important;
            font-weight: bold;
            padding: 14px 16px;
            font-size: 14px;
            text-align: left;
            border-bottom: 2px solid #4f7cff;
            background: #1a2a4a !important;
        }

        .table-stok tbody tr {
            background: #0d1117 !important;
        }

        .table-stok tbody td {
            color: #ffffff !important;
            padding: 12px 16px;
            border-bottom: 1px solid #2a3a5a;
            background: #0d1117 !important;
        }

        .table-stok tbody tr:hover td {
            background: #1a2a4a !important;
            color: #ffffff !important;
        }

        .table-stok img {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid rgba(70, 120, 255, 0.3);
        }

        .btn-pesan {
            background: #4f7cff;
            color: white;
            padding: 8px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-pesan:hover {
            background: #2E6BC5;
            transform: translateY(-2px);
            color: white;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .produk-item {
                flex-direction: column;
                text-align: center;
            }

            .produk-item img {
                width: 100px;
                height: 100px;
            }

            .table-stok thead th,
            .table-stok tbody td {
                padding: 8px 10px;
                font-size: 12px;
            }

            .table-stok img {
                width: 40px;
                height: 40px;
            }

            .btn-pesan {
                padding: 6px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <!-- DAFTAR PRODUK -->
    <div class="card">
        <h3>🧂 Daftar Produk Garam</h3>

        <?php foreach ($produk as $p):
            // =============================================
            // MAPPING GAMBAR BERDASARKAN JENIS GARAM
            // =============================================
            $jenis = strtolower(trim($p['jenis_garam']));
            $gambar_path = 'icons/garam.jpg'; // default

            if (strpos($jenis, 'krosok') !== false) {
                $gambar_path = 'icons/krosok.jpg';
            } elseif (strpos($jenis, 'halus') !== false) {
                $gambar_path = 'icons/halus.jpg';
            } elseif (strpos($jenis, 'kasar') !== false) {
                $gambar_path = 'icons/garam.jpg'; // GARAM KASAR PAKAI GARAM.JPG
            }

            // Cek jika file tidak ada, pakai default
            if (!file_exists($gambar_path)) {
                $gambar_path = 'icons/garam.jpg';
            }
        ?>
            <div class="produk-item">
                <img src="<?= $gambar_path ?>" alt="<?= $p['jenis_garam'] ?>">

                <div>
                    <h4>
                        <?= htmlspecialchars($p['jenis_garam']) ?>
                        <?php
                        if ($p['jenis_garam'] == 'Garam Halus') {
                            echo '💰 Rp 5.000/kg';
                        } elseif ($p['jenis_garam'] == 'Garam Kasar') {
                            echo '💰 Rp 7.000/kg';
                        } elseif ($p['jenis_garam'] == 'Garam Krosok') {
                            echo '💰 Rp 6.000/kg';
                        }
                        ?>
                    </h4>
                    <p><?= htmlspecialchars($p['deskripsi']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- STOK TERSEDIA -->
    <div class="card">
        <h3>📦 Stok Tersedia</h3>

        <?php if (count($stokTersedia) > 0): ?>
            <div class="table-responsive">
                <table class="table-stok">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Jenis Garam</th>
                            <th>Petani</th>
                            <th>Jumlah (kg)</th>
                            <th>Tanggal Panen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stokTersedia as $st):
                            // Mapping gambar untuk stok
                            $jenis_stok = strtolower(trim($st['jenis_garam']));
                            $gambar_stok = 'icons/garam.jpg'; // default

                            if (strpos($jenis_stok, 'krosok') !== false) {
                                $gambar_stok = 'icons/krosok.jpg';
                            } elseif (strpos($jenis_stok, 'halus') !== false) {
                                $gambar_stok = 'icons/halus.jpg';
                            } elseif (strpos($jenis_stok, 'kasar') !== false) {
                                $gambar_stok = 'icons/garam.jpg';
                            }

                            if (!file_exists($gambar_stok)) {
                                $gambar_stok = 'icons/garam.jpg';
                            }
                        ?>
                            <tr>
                                <td>
                                    <img src="<?= $gambar_stok ?>" alt="<?= $st['jenis_garam'] ?>">
                                </td>
                                <td><?= htmlspecialchars($st['jenis_garam']) ?></td>
                                <td><?= htmlspecialchars($st['nama_petani']) ?></td>
                                <td><?= number_format($st['jumlah_kg'], 0, ',', '.') ?> kg</td>
                                <td><?= date('d-m-Y', strtotime($st['tanggal_panen'])) ?></td>
                                <td>
                                    <a href="index.php?menu=checkout&id_stok=<?= $st['id_stok'] ?>" class="btn-pesan">
                                        🛒 Buat Pesanan
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="color: #b7c3e0; text-align: center;">📭 Tidak ada stok tersedia saat ini.</p>
        <?php endif; ?>
    </div>

</body>

</html>