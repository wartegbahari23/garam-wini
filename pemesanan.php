<?php
require_once 'Koneksi/db.php';

$id_mitra = $_SESSION['user_id'];

// Update status pesanan menjadi selesai (dikonfirmasi mitra)
if (isset($_POST['selesai'])) {
    $id_pesanan = intval($_POST['id_pesanan']);
    execQ("UPDATE pesanan SET status='selesai' WHERE id_pesanan=?", "i", [$id_pesanan]);

    // Notifikasi ke petani bahwa pesanan sudah dikonfirmasi selesai oleh mitra
    $dataPetani = query("SELECT s.id_petani FROM pesanan p JOIN stok s ON p.id_stok = s.id_stok WHERE p.id_pesanan=?", "i", [$id_pesanan]);
    $id_petani = $dataPetani[0]['id_petani'];
    execQ("INSERT INTO notifikasi (id_user, role, pesan, jenis, id_referensi, created_at, status_baca) VALUES (?, 'petani', ?, 'pengiriman', ?, NOW(), 0)", "isi", [$id_petani, "✅ Pesanan #{$id_pesanan} telah dikonfirmasi selesai oleh mitra", $id_pesanan]);

    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            title: 'Pesanan Selesai!',
            text: 'Silakan berikan ulasan untuk petani',
            icon: 'success',
            confirmButtonColor: '#4f7cff',
            background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
            color: 'white'
        }).then(() => {
            window.location='index.php?menu=pemesanan';
        });
    </script>";
    exit;
}

// Kirim ulasan
if (isset($_POST['kirim_ulasan'])) {
    $id_pesanan = intval($_POST['id_pesanan']);
    $rating = intval($_POST['rating']);
    $komentar = trim($_POST['komentar']);

    execQ("INSERT INTO ulasan (id_pesanan, rating, komentar) VALUES (?,?,?)", "iis", [$id_pesanan, $rating, $komentar]);
    execQ("UPDATE pesanan SET status_ulasan=1 WHERE id_pesanan=?", "i", [$id_pesanan]);

    // Notifikasi ke petani
    $dataPetani = query("SELECT s.id_petani FROM pesanan p JOIN stok s ON p.id_stok=s.id_stok WHERE p.id_pesanan=?", "i", [$id_pesanan]);
    $id_petani = $dataPetani[0]['id_petani'];
    execQ("INSERT INTO notifikasi (id_user, role, pesan, jenis, id_referensi, created_at, status_baca) VALUES (?, 'petani', ?, 'ulasan', ?, NOW(), 0)", "isi", [$id_petani, "⭐ Ulasan baru: {$rating}/5 untuk pesanan #{$id_pesanan}", $id_pesanan]);

    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Ulasan Terkirim!',
            text: 'Terima kasih atas ulasannya',
            confirmButtonColor: '#4f7cff',
            background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
            color: 'white'
        }).then(() => {
            window.location='index.php?menu=pemesanan';
        });
    </script>";
    exit;
}

// Ambil pesanan AKTIF (belum selesai) - status menunggu, disetujui, diproses, dikirim
$pesanan_aktif = query("
    SELECT 
        ps.*,
        p.jenis_garam,
        p.gambar,
        s.harga_per_kg,
        pt.nama AS nama_petani
    FROM pesanan ps
    JOIN stok s ON ps.id_stok = s.id_stok
    JOIN produk p ON s.id_produk = p.id_produk
    JOIN petani pt ON s.id_petani = pt.id_petani
    WHERE ps.id_mitra = ? AND ps.status != 'selesai'
    ORDER BY ps.tanggal_pesan DESC
", "i", [$id_mitra]);

// ========== PERBAIKAN: Ambil SEMUA pesanan selesai (tanpa filter status_ulasan) ==========
$riwayat_pesanan = query("
    SELECT 
        ps.*,
        p.jenis_garam,
        p.gambar,
        s.harga_per_kg,
        pt.nama AS nama_petani,
        u.rating,
        u.komentar,
        u.created_at AS tgl_ulasan
    FROM pesanan ps
    JOIN stok s ON ps.id_stok = s.id_stok
    JOIN produk p ON s.id_produk = p.id_produk
    JOIN petani pt ON s.id_petani = pt.id_petani
    LEFT JOIN ulasan u ON ps.id_pesanan = u.id_pesanan
    WHERE ps.id_mitra = ? AND ps.status = 'selesai'
    ORDER BY ps.tanggal_pesan DESC
", "i", [$id_mitra]);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Pesanan Saya - Mitra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            font-style: italic;
        }

        body {
            background: linear-gradient(135deg, #0a0f1a 0%, #1a2332 100%);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        .container {
            margin-top: 30px;
        }

        .section-title {
            color: white;
            margin-bottom: 20px;
            font-size: 22px;
            border-left: 4px solid #4f7cff;
            padding-left: 15px;
        }

        .card-pesanan {
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
            border: 1px solid rgba(70, 120, 255, 0.3);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            transition: 0.3s;
            color: white;
        }

        .card-pesanan:hover {
            transform: translateY(-5px);
            border-color: #4f7cff;
        }

        .card-pesanan p {
            color: white;
            margin-bottom: 8px;
        }

        .card-pesanan p strong {
            color: #b7c3e0;
        }

        .card-pesanan h4 {
            color: #4f7cff;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-menunggu {
            background: #ffc107;
            color: #333;
        }

        .status-disetujui {
            background: #17a2b8;
            color: white;
        }

        .status-diproses {
            background: #6f42c1;
            color: white;
        }

        .status-dikirim {
            background: #4f7cff;
            color: white;
        }

        .status-selesai {
            background: #28a745;
            color: white;
        }

        .btn-selesai {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-selesai:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-disabled {
            background: #6c757d;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 12px;
            font-weight: bold;
            cursor: not-allowed;
        }

        .ulasan-box {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 15px;
            margin-top: 15px;
        }

        .ulasan-box h5 {
            color: #4f7cff;
        }

        .rating-stars {
            font-size: 18px;
            letter-spacing: 2px;
        }

        /* Tombol Riwayat */
        .btn-riwayat {
            background: linear-gradient(135deg, #1a2a4a, #0f1a30);
            border: 1px solid rgba(70, 120, 255, 0.3);
            color: white;
            padding: 12px 25px;
            border-radius: 12px;
            width: 100%;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            margin-bottom: 20px;
            margin-top: 30px;
        }

        .btn-riwayat:hover {
            background: linear-gradient(135deg, #1e3055, #142040);
            border-color: #4f7cff;
        }

        .btn-riwayat i {
            margin-right: 10px;
            transition: 0.3s;
        }

        .btn-riwayat.active i {
            transform: rotate(180deg);
        }

        .riwayat-container {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .riwayat-container.show {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .riwayat-card {
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
            border: 1px solid rgba(70, 120, 255, 0.3);
            border-radius: 20px;
            padding: 15px;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .riwayat-card:hover {
            transform: translateY(-3px);
            border-color: #4f7cff;
        }

        .riwayat-card h5 {
            color: #4f7cff;
            margin: 0;
        }

        .riwayat-card small {
            color: #b7c3e0;
        }

        .riwayat-card .rating-stars {
            font-size: 18px;
            letter-spacing: 2px;
        }

        .badge-ulasan {
            background: #28a745;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .badge-belum-ulas {
            background: #ffc107;
            color: #333;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .kosong {
            text-align: center;
            padding: 40px;
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
            border-radius: 20px;
            color: #b7c3e0;
        }

        hr {
            border-color: rgba(70, 120, 255, 0.2);
            margin: 20px 0;
        }

        .info-pengiriman {
            background: rgba(79, 124, 255, 0.1);
            border-radius: 10px;
            padding: 8px 12px;
            margin-top: 10px;
            font-size: 13px;
            color: #4f7cff;
        }

        .form-ulasan-riwayat {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            padding: 12px;
            margin-top: 12px;
        }

        .form-ulasan-riwayat select,
        .form-ulasan-riwayat input {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(70, 120, 255, 0.3);
            color: white;
            border-radius: 8px;
            padding: 8px;
        }

        @media (max-width: 768px) {
            .card-pesanan {
                padding: 15px;
            }

            .status-badge {
                font-size: 10px;
            }

            .riwayat-card {
                padding: 12px;
            }
        }
    </style>
</head>

<body>
    <div class="container mt-4">

        <!-- ========== PESANAN AKTIF ========== -->
        <h2 class="section-title">📋 Pesanan Aktif</h2>

        <?php if (count($pesanan_aktif) > 0): ?>
            <?php foreach ($pesanan_aktif as $p): ?>
                <div class="card-pesanan">
                    <div class="row">
                        <div class="col-md-2">
                            <img src="Icons/<?= $p['gambar'] ?>" style="width: 100%; border-radius: 12px;" alt="Gambar">
                        </div>
                        <div class="col-md-10">
                            <div class="d-flex justify-content-between align-items-start flex-wrap">
                                <div>
                                    <h4>#<?= $p['id_pesanan'] ?> - <?= htmlspecialchars($p['jenis_garam']) ?></h4>
                                    <p><strong>👨‍🌾 Petani:</strong> <?= htmlspecialchars($p['nama_petani']) ?></p>
                                    <p><strong>⚖ Jumlah:</strong> <?= number_format($p['jumlah_kg'], 0, ',', '.') ?> kg</p>
                                    <p><strong>💰 Total:</strong> Rp <?= number_format($p['jumlah_kg'] * $p['harga_per_kg'], 0, ',', '.') ?></p>
                                    <p><strong>📅 Tanggal Pesan:</strong> <?= date('d M Y H:i', strtotime($p['tanggal_pesan'])) ?></p>
                                    <p><strong>Status:</strong> <span class="status-badge status-<?= $p['status'] ?>"><?= strtoupper($p['status']) ?></span></p>
                                </div>
                            </div>

                            <?php if ($p['status'] == 'dikirim'): ?>
                                <form method="POST" class="mt-3">
                                    <input type="hidden" name="id_pesanan" value="<?= $p['id_pesanan'] ?>">
                                    <button type="submit" name="selesai" class="btn-selesai" onclick="return confirm('Apakah pesanan sudah sampai dengan baik?')">
                                        ✅ Konfirmasi Pesanan Selesai
                                    </button>
                                </form>
                                <div class="info-pengiriman">
                                    <i class="fas fa-truck"></i> Pesanan sedang dalam perjalanan. Klik tombol di atas setelah barang diterima.
                                </div>
                            <?php elseif ($p['status'] != 'selesai' && $p['status'] != 'dikirim'): ?>
                                <div class="info-pengiriman mt-3">
                                    <i class="fas fa-clock"></i> Pesanan masih diproses oleh petani. Tunggu hingga status berubah menjadi "Dikirim".
                                </div>
                            <?php endif; ?>

                            <?php if ($p['status'] == 'selesai' && $p['status_ulasan'] == 0): ?>
                                <div class="ulasan-box">
                                    <h5>⭐ Beri Ulasan</h5>
                                    <form method="POST">
                                        <input type="hidden" name="id_pesanan" value="<?= $p['id_pesanan'] ?>">
                                        <select name="rating" class="form-select" style="width: 200px; margin-bottom: 10px; background: rgba(255,255,255,0.08); color: white;" required>
                                            <option value="">-- Pilih Rating --</option>
                                            <option value="5">⭐⭐⭐⭐⭐ (Sangat Baik)</option>
                                            <option value="4">⭐⭐⭐⭐ (Baik)</option>
                                            <option value="3">⭐⭐⭐ (Cukup)</option>
                                            <option value="2">⭐⭐ (Kurang)</option>
                                            <option value="1">⭐ (Sangat Kurang)</option>
                                        </select>
                                        <textarea name="komentar" class="form-control" rows="3" placeholder="Tulis ulasan Anda..." style="background: rgba(255,255,255,0.08); color: white;" required></textarea>
                                        <button type="submit" name="kirim_ulasan" class="btn-selesai mt-2">📤 Kirim Ulasan</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="kosong">
                <i class="fas fa-inbox fa-3x mb-3" style="color: #4f7cff;"></i>
                <h5>Tidak ada pesanan aktif</h5>
                <p>Semua pesanan sudah selesai atau belum ada pesanan</p>
            </div>
        <?php endif; ?>

        <!-- ========== TOMBOL RIWAYAT PESANAN (DROP DOWN) ========== -->
        <div class="btn-riwayat" onclick="toggleRiwayat()">
            <i class="fas fa-chevron-down" id="iconRiwayat"></i>
            📜 Riwayat Pesanan Selesai
        </div>

        <div id="riwayatContainer" class="riwayat-container">
            <?php if (count($riwayat_pesanan) > 0): ?>
                <?php foreach ($riwayat_pesanan as $r): ?>
                    <div class="riwayat-card">
                        <div class="row">
                            <div class="col-md-2">
                                <img src="Icons/<?= $r['gambar'] ?>" style="width: 80px; border-radius: 10px;" alt="Gambar">
                            </div>
                            <div class="col-md-10">
                                <div class="d-flex justify-content-between align-items-start flex-wrap">
                                    <div>
                                        <h5>#<?= $r['id_pesanan'] ?> - <?= htmlspecialchars($r['jenis_garam']) ?></h5>
                                        <small>Petani: <?= htmlspecialchars($r['nama_petani']) ?></small>
                                    </div>
                                    <?php if (!empty($r['rating'])): ?>
                                        <span class="badge-ulasan">✅ Sudah Diulas</span>
                                    <?php else: ?>
                                        <span class="badge-belum-ulas">⏳ Belum Diulas</span>
                                    <?php endif; ?>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-4">
                                        <small><strong>Jumlah:</strong> <?= number_format($r['jumlah_kg'], 0, ',', '.') ?> kg</small>
                                    </div>
                                    <div class="col-md-4">
                                        <small><strong>Total:</strong> Rp <?= number_format($r['jumlah_kg'] * $r['harga_per_kg'], 0, ',', '.') ?></small>
                                    </div>
                                    <div class="col-md-4">
                                        <small><strong>Tanggal Pesan:</strong> <?= date('d M Y', strtotime($r['tanggal_pesan'])) ?></small>
                                    </div>
                                </div>

                                <?php if (!empty($r['rating'])): ?>
                                    <div class="mt-2">
                                        <div class="rating-stars">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <?= $i <= $r['rating'] ? '⭐' : '☆' ?>
                                            <?php endfor; ?>
                                            <span style="color: #4f7cff; font-size: 12px;"> (<?= $r['rating'] ?>/5)</span>
                                        </div>
                                        <small>"<?= htmlspecialchars($r['komentar']) ?>"</small>
                                        <br>
                                        <small>Diulas pada: <?= date('d M Y', strtotime($r['tgl_ulasan'])) ?></small>
                                    </div>
                                <?php else: ?>
                                    <div class="form-ulasan-riwayat">
                                        <form method="POST" class="row g-2 align-items-end">
                                            <input type="hidden" name="id_pesanan" value="<?= $r['id_pesanan'] ?>">
                                            <div class="col-md-4">
                                                <select name="rating" class="form-select" required>
                                                    <option value="">⭐ Rating</option>
                                                    <option value="5">⭐⭐⭐⭐⭐ (Sangat Baik)</option>
                                                    <option value="4">⭐⭐⭐⭐ (Baik)</option>
                                                    <option value="3">⭐⭐⭐ (Cukup)</option>
                                                    <option value="2">⭐⭐ (Kurang)</option>
                                                    <option value="1">⭐ (Sangat Kurang)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <input type="text" name="komentar" class="form-control" placeholder="Tulis ulasan Anda...">
                                            </div>
                                            <div class="col-md-3">
                                                <button type="submit" name="kirim_ulasan" class="btn-selesai" style="width: 100%;">📤 Kirim</button>
                                            </div>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="kosong">
                    <i class="fas fa-history fa-3x mb-3" style="color: #4f7cff;"></i>
                    <h5>Belum ada riwayat pesanan</h5>
                    <p>Pesanan yang sudah selesai akan muncul di sini</p>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <script>
        function toggleRiwayat() {
            const container = document.getElementById('riwayatContainer');
            const icon = document.getElementById('iconRiwayat');

            container.classList.toggle('show');
            icon.classList.toggle('fa-chevron-down');
            icon.classList.toggle('fa-chevron-up');
        }
    </script>
</body>

</html>