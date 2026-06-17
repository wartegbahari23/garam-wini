<?php
require_once 'Koneksi/db.php';

$id_petani = $_SESSION['user_id'];

/* =========================================================
   AMBIL PESANAN YANG SUDAH SELESAI
   (status = selesai)
========================================================= */

$stmtPesanan = $conn->prepare("
    SELECT
        ps.*,
        p.jenis_garam,
        m.nama_perusahaan,
        s.harga_per_kg,
        u.rating,
        u.komentar,
        u.created_at as tgl_ulasan
    FROM pesanan ps
    JOIN stok s ON ps.id_stok = s.id_stok
    JOIN produk p ON s.id_produk = p.id_produk
    JOIN mitra m ON ps.id_mitra = m.id_mitra
    LEFT JOIN ulasan u ON ps.id_pesanan = u.id_pesanan
    WHERE s.id_petani = ?
    AND ps.status = 'selesai'
    ORDER BY ps.tanggal_pesan DESC
");

$stmtPesanan->bind_param("i", $id_petani);
$stmtPesanan->execute();
$pesanan = $stmtPesanan->get_result()->fetch_all(MYSQLI_ASSOC);

// Hitung total keseluruhan
$total_keseluruhan = 0;
foreach ($pesanan as $p) {
    $total_keseluruhan += $p['jumlah_kg'] * $p['harga_per_kg'];
}
?>

<style>
    * {
        box-sizing: border-box;
    }

    .riwayat-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header dengan tombol kembali dan export PDF */
    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .page-title {
        color: #4f7cff;
        font-weight: bold;
        margin: 0;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    .badge-selesai {
        background: #28a745;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        margin-left: 10px;
    }

    .btn-group-header {
        display: flex;
        gap: 12px;
    }

    .btn-back {
        background: linear-gradient(135deg, #6c757d, #5a6268);
        color: white;
        padding: 10px 20px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-export {
        background: #dc3545;
        color: white;
        padding: 10px 20px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-back:hover,
    .btn-export:hover {
        transform: translateY(-2px);
    }

    .btn-export:hover {
        background: #c82333;
    }

    .btn-back:hover {
        background: #5a6268;
    }

    /* CARD BIRU TEMA */
    .card-dark {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 25px;
        padding: 25px;
        margin-bottom: 25px;
        color: white;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        transition: transform 0.2s;
    }

    .card-dark:hover {
        transform: translateY(-3px);
    }

    .pesanan-mitra {
        font-size: 20px;
        font-weight: bold;
        color: white;
    }

    .pesanan-sub {
        color: #b7c3e0;
        font-size: 12px;
    }

    .info-item {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 18px;
        padding: 12px 15px;
        margin-bottom: 10px;
        color: white;
    }

    .info-item b {
        color: #b8c7e6;
        display: block;
        margin-bottom: 5px;
        font-size: 12px;
    }

    .status-selesai-badge {
        background: #28a745;
        color: white;
        padding: 6px 18px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 12px;
        display: inline-block;
    }

    .ulasan-card {
        background: rgba(33, 208, 122, 0.1);
        border: 1px solid rgba(33, 208, 122, 0.3);
        border-radius: 18px;
        padding: 15px;
        margin-top: 15px;
    }

    .rating-stars {
        font-size: 18px;
        letter-spacing: 2px;
    }

    .total-keseluruhan {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border: 1px solid #4f7cff;
        border-radius: 20px;
        padding: 15px 20px;
        text-align: right;
        margin-top: 20px;
    }

    .total-keseluruhan span {
        color: #21d07a;
        font-size: 24px;
        font-weight: bold;
    }

    .alert-custom {
        background: rgba(70, 120, 255, 0.15);
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 18px;
        color: #b7c3e0;
        padding: 20px;
        text-align: center;
    }

    hr {
        border-color: rgba(70, 120, 255, 0.2);
    }

    @media (max-width: 768px) {
        .pesanan-mitra {
            font-size: 16px;
        }

        .card-dark {
            padding: 15px;
        }

        .header-section {
            flex-direction: column;
            text-align: center;
        }

        .btn-group-header {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="riwayat-container">

    <!-- Header dengan tombol kembali dan export PDF -->
    <div class="header-section">
        <div>
            <h2 class="page-title">
                📜 Riwayat Pesanan Selesai
                <span class="badge-selesai"><?= count($pesanan) ?> Pesanan</span>
            </h2>
        </div>
        <div class="btn-group-header">
            <a href="?menu=pesanan_masuk" class="btn-back">
                ← Kembali ke Pesanan Masuk
            </a>
            <a href="export_riwayat_pdf.php" target="_blank" class="btn-export">
                📄 Export PDF
            </a>
        </div>
    </div>

    <?php if (empty($pesanan)): ?>
        <div class="card-dark">
            <div class="alert-custom">
                <i class="fas fa-history fa-2x mb-2 d-block"></i>
                Belum ada riwayat pesanan selesai
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($pesanan as $p): ?>
            <?php $total_harga = $p['jumlah_kg'] * $p['harga_per_kg']; ?>

            <div class="card-dark">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
                    <div>
                        <div class="pesanan-mitra">🏢 <?= htmlspecialchars($p['nama_perusahaan']) ?></div>
                        <div class="pesanan-sub">No Pesanan : #<?= $p['id_pesanan'] ?></div>
                        <div class="pesanan-sub">Selesai pada: <?= date('d M Y H:i', strtotime($p['tanggal_pesan'])) ?></div>
                    </div>
                    <span class="status-selesai-badge">✓ SELESAI</span>
                </div>

                <!-- Detail Info -->
                <div class="row">
                    <div class="col-md-3 col-6 mb-2">
                        <div class="info-item"><b>🧂 Jenis Garam</b><?= htmlspecialchars($p['jenis_garam']) ?></div>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <div class="info-item"><b>⚖ Jumlah</b><?= number_format($p['jumlah_kg'], 0, ',', '.') ?> Kg</div>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <div class="info-item"><b>👤 Pemesan</b><?= htmlspecialchars($p['nama_pemesan']) ?></div>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <div class="info-item"><b>💳 Metode</b><?= htmlspecialchars($p['metode_pembayaran'] ?? 'COD') ?></div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <div class="info-item"><b>💰 Harga / Kg</b>Rp <?= number_format($p['harga_per_kg'], 0, ',', '.') ?></div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <div class="info-item">
                            <b>💵 Total Harga</b>
                            <span style="color: #21d07a; font-size: 18px; font-weight: bold;">
                                Rp <?= number_format($total_harga, 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-12 mb-2">
                        <div class="info-item">
                            <b>📍 Alamat Pengiriman</b><?= htmlspecialchars($p['alamat_pemesan']) ?>
                        </div>
                    </div>
                </div>

                <!-- Tampilkan Ulasan jika ada -->
                <?php if (!empty($p['rating'])): ?>
                    <div class="ulasan-card">
                        <div class="rating-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?= $i <= $p['rating'] ? '⭐' : '☆' ?>
                            <?php endfor; ?>
                            <span style="color: #4f7cff;"> (<?= $p['rating'] ?>/5)</span>
                        </div>
                        <p class="mt-2 mb-1"><strong>Komentar:</strong> "<?= htmlspecialchars($p['komentar']) ?>"</p>
                        <small style="color: #8fa3d1;">Diulas pada: <?= date('d M Y H:i', strtotime($p['tgl_ulasan'])) ?></small>
                    </div>
                <?php else: ?>
                    <div class="ulasan-card" style="background: rgba(79, 124, 255, 0.1); border-color: rgba(79, 124, 255, 0.3);">
                        <p class="mb-0">⭐ Belum ada ulasan dari mitra</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <!-- Total Keseluruhan -->
        <div class="total-keseluruhan">
            <strong>💰 TOTAL KESELURUHAN PESANAN SELESAI:</strong>
            <span>Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?></span>
        </div>
    <?php endif; ?>
</div>