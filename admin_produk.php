<?php
session_start();
require_once 'Koneksi/db.php';

if (!isset($_SESSION['admin_logged_in']) || !isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

// Ambil semua produk dengan data petani
$query = "SELECT p.*, 
          COUNT(DISTINCT stok.id_petani) AS jumlah_petani,
          SUM(stok.jumlah_kg) AS total_stok,
          MIN(stok.harga_per_kg) AS harga_termurah,
          MAX(stok.harga_per_kg) AS harga_termahal
          FROM produk p
          LEFT JOIN stok ON p.id_produk = stok.id_produk
          GROUP BY p.id_produk
          ORDER BY p.id_produk DESC";

$produk = mysqli_query($conn, $query);
include 'navbar_admin.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            font-style: italic;
        }

        body {
            background: linear-gradient(135deg, #0a0e1a 0%, #1a2a4a 50%, #0f1a30 100%);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header */
        .page-header {
            background: linear-gradient(135deg, rgba(79, 124, 255, 0.15), rgba(79, 124, 255, 0.05));
            border: 1px solid rgba(79, 124, 255, 0.2);
            border-radius: 20px;
            padding: 25px 30px;
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
        }

        .page-header h1 {
            color: #4f7cff;
            font-weight: bold;
            font-size: 28px;
            margin: 0;
        }

        .page-header h1 i {
            color: #ffc107;
            margin-right: 12px;
        }

        .page-header p {
            color: #8fa3d1;
            margin: 5px 0 0 0;
            font-size: 14px;
        }

        .stats-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(79, 124, 255, 0.15);
            border: 1px solid rgba(79, 124, 255, 0.2);
            border-radius: 12px;
            padding: 8px 18px;
            color: #b7c3e0;
            font-size: 14px;
        }

        .stats-badge i {
            color: #ffc107;
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 25px;
        }

        .product-card {
            background: linear-gradient(145deg, rgba(15, 30, 60, 0.95), rgba(10, 20, 45, 0.95));
            border: 1px solid rgba(79, 124, 255, 0.15);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            backdrop-filter: blur(10px);
            position: relative;
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #4f7cff, #ffc107, #4f7cff);
            background-size: 200% 100%;
            animation: gradientMove 3s ease infinite;
        }

        @keyframes gradientMove {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        .product-card:hover {
            transform: translateY(-8px);
            border-color: rgba(79, 124, 255, 0.4);
            box-shadow: 0 20px 60px rgba(79, 124, 255, 0.15);
        }

        .product-image {
            height: 220px;
            background: linear-gradient(135deg, rgba(79, 124, 255, 0.1), rgba(255, 193, 7, 0.05));
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-image .icon-placeholder {
            font-size: 80px;
            color: rgba(79, 124, 255, 0.3);
            opacity: 0.5;
        }

        .product-image .badge-stok-total {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(10px);
            padding: 6px 14px;
            border-radius: 12px;
            color: #ffc107;
            font-size: 13px;
            font-weight: bold;
            border: 1px solid rgba(255, 193, 7, 0.2);
        }

        .product-body {
            padding: 20px 22px;
        }

        .product-body .product-name {
            color: white;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .product-body .product-name i {
            color: #ffc107;
            margin-right: 8px;
        }

        .product-body .product-desc {
            color: #8fa3d1;
            font-size: 13px;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .product-body .price-range {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(79, 124, 255, 0.08);
            border-radius: 12px;
            padding: 10px 15px;
            margin-bottom: 15px;
            border: 1px solid rgba(79, 124, 255, 0.1);
        }

        .price-range .price-item {
            display: flex;
            flex-direction: column;
        }

        .price-range .price-item .label {
            color: #8fa3d1;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .price-range .price-item .value {
            color: white;
            font-size: 16px;
            font-weight: bold;
        }

        .price-range .price-item .value.termurah {
            color: #28a745;
        }

        .price-range .price-item .value.termahal {
            color: #ff6b6b;
        }

        .price-divider {
            color: rgba(255, 255, 255, 0.1);
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid rgba(79, 124, 255, 0.1);
        }

        .product-footer .petani-info {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #8fa3d1;
            font-size: 13px;
        }

        .product-footer .petani-info i {
            color: #4f7cff;
        }

        .btn-detail {
            background: linear-gradient(135deg, #4f7cff, #2E6BC5);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-detail:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79, 124, 255, 0.3);
            color: white;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 20px;
            border: 2px dashed rgba(79, 124, 255, 0.2);
        }

        .empty-state i {
            font-size: 64px;
            color: rgba(79, 124, 255, 0.3);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: white;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #8fa3d1;
        }

        /* Modal Detail */
        .modal-content {
            background: linear-gradient(145deg, rgba(10, 25, 60, 0.98), rgba(5, 15, 35, 0.98));
            border: 1px solid rgba(79, 124, 255, 0.2);
            border-radius: 20px;
            color: white;
        }

        .modal-header {
            border-bottom: 1px solid rgba(79, 124, 255, 0.15);
            padding: 20px 25px;
        }

        .modal-header h5 {
            color: #4f7cff;
            font-weight: bold;
        }

        .modal-header h5 i {
            color: #ffc107;
            margin-right: 10px;
        }

        .modal-body {
            padding: 25px;
        }

        .modal-footer {
            border-top: 1px solid rgba(79, 124, 255, 0.15);
            padding: 15px 25px;
        }

        .detail-section {
            margin-bottom: 20px;
        }

        .detail-section .section-title {
            color: #4f7cff;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .detail-section .section-title i {
            color: #ffc107;
        }

        .detail-box {
            background: rgba(79, 124, 255, 0.05);
            border-radius: 12px;
            padding: 12px 16px;
            border-left: 3px solid #4f7cff;
            color: #b7c3e0;
        }

        .petani-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            margin-top: 10px;
        }

        .petani-item {
            background: rgba(79, 124, 255, 0.05);
            border-radius: 12px;
            padding: 14px 18px;
            border-left: 3px solid #28a745;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            transition: all 0.3s;
        }

        .petani-item:hover {
            background: rgba(79, 124, 255, 0.1);
            transform: translateX(5px);
        }

        .petani-item .petani-name {
            color: white;
            font-weight: 600;
            font-size: 15px;
        }

        .petani-item .petani-name i {
            color: #4f7cff;
            margin-right: 8px;
        }

        .petani-item .petani-detail {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 13px;
            color: #8fa3d1;
        }

        .petani-item .petani-detail span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .petani-item .petani-detail .harga {
            color: #ffc107;
            font-weight: bold;
        }

        .petani-item .petani-detail .jumlah {
            color: #28a745;
            font-weight: bold;
        }

        .badge-status {
            padding: 3px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-tersedia {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .badge-habis {
            background: rgba(108, 117, 125, 0.2);
            color: #6c757d;
            border: 1px solid rgba(108, 117, 125, 0.3);
        }

        .badge-dipesan {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .btn-close-white {
            filter: invert(1);
        }

        @media (max-width: 768px) {
            .product-grid {
                grid-template-columns: 1fr;
            }

            .product-image {
                height: 180px;
            }

            .petani-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h1><i class="fas fa-box"></i> Daftar Produk Garam</h1>
                    <p><i class="fas fa-info-circle"></i> Menampilkan semua jenis garam yang tersedia dari para petani</p>
                </div>
                <div class="d-flex gap-2">
                    <span class="stats-badge">
                        <i class="fas fa-boxes"></i> Total: <?= mysqli_num_rows($produk) ?> Produk
                    </span>
                </div>
            </div>
        </div>

        <?php if (mysqli_num_rows($produk) > 0): ?>
            <div class="product-grid">
                <?php while ($row = mysqli_fetch_assoc($produk)):
                    // =============================================
                    // MAPPING GAMBAR BERDASARKAN JENIS GARAM
                    // =============================================
                    $jenis = strtolower(trim($row['jenis_garam']));
                    $gambar_path = 'Icons/garam.jpg'; // default

                    if (strpos($jenis, 'krosok') !== false) {
                        $gambar_path = 'Icons/krosok.jpg';
                    } elseif (strpos($jenis, 'halus') !== false) {
                        $gambar_path = 'Icons/halus.jpg';
                    } elseif (strpos($jenis, 'kasar') !== false) {
                        $gambar_path = 'Icons/garam.jpg';
                    }

                    // Cek jika file tidak ada, pakai default
                    if (!file_exists($gambar_path)) {
                        $gambar_path = 'Icons/garam.jpg';
                    }
                ?>
                    <div class="product-card">
                        <!-- Gambar Produk -->
                        <div class="product-image">
                            <img src="<?= $gambar_path ?>" alt="<?= htmlspecialchars($row['jenis_garam']) ?>">
                            <span class="badge-stok-total">
                                <i class="fas fa-weight-hanging"></i> <?= number_format($row['total_stok'] ?? 0, 2, ',', '.') ?> kg
                            </span>
                        </div>

                        <!-- Body -->
                        <div class="product-body">
                            <div class="product-name">
                                <i class="fas fa-tag"></i> <?= htmlspecialchars($row['jenis_garam']) ?>
                            </div>
                            <div class="product-desc">
                                <?= substr(htmlspecialchars($row['deskripsi']), 0, 80) ?>...
                            </div>

                            <!-- Harga Range -->
                            <div class="price-range">
                                <div class="price-item">
                                    <span class="label"><i class="fas fa-arrow-down"></i> Termurah</span>
                                    <span class="value termurah">Rp <?= number_format($row['harga_termurah'] ?? 0, 0, ',', '.') ?></span>
                                </div>
                                <span class="price-divider">|</span>
                                <div class="price-item">
                                    <span class="label"><i class="fas fa-arrow-up"></i> Termahal</span>
                                    <span class="value termahal">Rp <?= number_format($row['harga_termahal'] ?? 0, 0, ',', '.') ?></span>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="product-footer">
                                <div class="petani-info">
                                    <i class="fas fa-users"></i>
                                    <?= $row['jumlah_petani'] ?? 0 ?> Petani
                                </div>
                                <button class="btn-detail" data-bs-toggle="modal" data-bs-target="#detailModal<?= $row['id_produk'] ?>">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- ============ MODAL DETAIL ============ -->
                    <div class="modal fade" id="detailModal<?= $row['id_produk'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5><i class="fas fa-info-circle"></i> Detail: <?= htmlspecialchars($row['jenis_garam']) ?></h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <!-- Gambar di Modal -->
                                    <div class="text-center mb-3">
                                        <img src="<?= $gambar_path ?>" alt="<?= htmlspecialchars($row['jenis_garam']) ?>" style="max-height:200px; border-radius:12px; border:1px solid rgba(79,124,255,0.2);">
                                    </div>

                                    <!-- Info Produk -->
                                    <div class="detail-section">
                                        <div class="section-title"><i class="fas fa-align-left"></i> Deskripsi</div>
                                        <div class="detail-box">
                                            <?= nl2br(htmlspecialchars($row['deskripsi'])) ?: '<em style="color:#6c757d;">Belum ada deskripsi</em>' ?>
                                        </div>
                                    </div>

                                    <!-- Info Harga -->
                                    <div class="detail-section">
                                        <div class="section-title"><i class="fas fa-money-bill-wave"></i> Informasi Harga</div>
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <div class="detail-box" style="border-left-color: #28a745;">
                                                    <strong style="color:#28a745;">Termurah</strong><br>
                                                    Rp <?= number_format($row['harga_termurah'] ?? 0, 0, ',', '.') ?> / kg
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="detail-box" style="border-left-color: #ff6b6b;">
                                                    <strong style="color:#ff6b6b;">Termahal</strong><br>
                                                    Rp <?= number_format($row['harga_termahal'] ?? 0, 0, ',', '.') ?> / kg
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Daftar Petani -->
                                    <div class="detail-section">
                                        <div class="section-title"><i class="fas fa-users"></i> Daftar Petani Penyedia</div>
                                        <?php
                                        $detailQuery = "SELECT petani.nama, stok.jumlah_kg, stok.harga_per_kg, stok.status, stok.tanggal_panen
                                                   FROM stok 
                                                   JOIN petani ON stok.id_petani = petani.id_petani
                                                   WHERE stok.id_produk = " . $row['id_produk'] . "
                                                   ORDER BY stok.harga_per_kg ASC";
                                        $detailPetani = mysqli_query($conn, $detailQuery);

                                        if (mysqli_num_rows($detailPetani) > 0): ?>
                                            <div class="petani-list">
                                                <?php while ($petani = mysqli_fetch_assoc($detailPetani)): ?>
                                                    <div class="petani-item">
                                                        <div class="petani-name">
                                                            <i class="fas fa-user-circle"></i> <?= htmlspecialchars($petani['nama']) ?>
                                                        </div>
                                                        <div class="petani-detail">
                                                            <span class="jumlah"><i class="fas fa-weight-hanging"></i> <?= number_format($petani['jumlah_kg'], 2, ',', '.') ?> kg</span>
                                                            <span class="harga"><i class="fas fa-tag"></i> Rp <?= number_format($petani['harga_per_kg'], 0, ',', '.') ?>/kg</span>
                                                            <span><i class="fas fa-calendar-alt"></i> <?= date('d-m-Y', strtotime($petani['tanggal_panen'])) ?></span>
                                                            <span class="badge-status <?= $petani['status'] == 'tersedia' ? 'badge-tersedia' : ($petani['status'] == 'dipesan' ? 'badge-dipesan' : 'badge-habis') ?>">
                                                                <?= ucfirst($petani['status']) ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                <?php endwhile; ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="detail-box" style="border-left-color: #dc3545; color:#ff6b6b;">
                                                <i class="fas fa-exclamation-circle"></i> Belum ada petani yang menyediakan produk ini
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        <i class="fas fa-times"></i> Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h3>Belum Ada Produk</h3>
                <p>Belum ada produk garam yang tersedia. Produk akan muncul setelah petani menambahkan stok.</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>