<?php
require_once 'Koneksi/db.php';

$id_petani = $_SESSION['user_id'];

/* =========================================================
   AMBIL PESANAN YANG BELUM SELESAI (AKTIF)
   ======================================================== */

$stmtAktif = $conn->prepare("
    SELECT
        ps.*,
        p.jenis_garam,
        m.nama_perusahaan,
        s.harga_per_kg
    FROM pesanan ps
    JOIN stok s ON ps.id_stok = s.id_stok
    JOIN produk p ON s.id_produk = p.id_produk
    JOIN mitra m ON ps.id_mitra = m.id_mitra
    WHERE s.id_petani = ?
    AND ps.status != 'selesai'
    ORDER BY FIELD(ps.status, 'menunggu', 'disetujui', 'diproses', 'dikirim'), ps.tanggal_pesan DESC
");

$stmtAktif->bind_param("i", $id_petani);
$stmtAktif->execute();
$pesanan_aktif = $stmtAktif->get_result()->fetch_all(MYSQLI_ASSOC);

/* =========================================================
   AMBIL PESANAN YANG SUDAH SELESAI (RIWAYAT)
   ======================================================== */

$stmtRiwayat = $conn->prepare("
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

$stmtRiwayat->bind_param("i", $id_petani);
$stmtRiwayat->execute();
$pesanan_riwayat = $stmtRiwayat->get_result()->fetch_all(MYSQLI_ASSOC);

// Hitung total keseluruhan riwayat
$total_keseluruhan = 0;
foreach ($pesanan_riwayat as $p) {
    $total_keseluruhan += $p['jumlah_kg'] * $p['harga_per_kg'];
}

// Hitung jumlah pesanan aktif
$jumlah_aktif = count($pesanan_aktif);
$jumlah_riwayat = count($pesanan_riwayat);
?>

<style>
    * {
        box-sizing: border-box;
    }

    .pesanan-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header dengan judul dan tombol export PDF untuk riwayat */
    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .page-title {
        color: white !important;
        font-weight: bold;
        margin: 0;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    .badge-aktif {
        background: #ffc107;
        color: #333;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        margin-left: 10px;
    }

    .btn-export-riwayat {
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

    .btn-export-riwayat:hover {
        background: #c82333;
        transform: translateY(-2px);
    }

    /* Section Title */
    .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 30px 0 20px 0;
        padding-bottom: 10px;
        border-bottom: 2px solid rgba(70, 120, 255, 0.3);
    }

    .section-title h3 {
        color: white !important;
        margin: 0;
        font-weight: bold;
    }

    .section-badge {
        background: rgba(70, 120, 255, 0.2);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        color: #b7c3e0;
    }

    /* CARD BIRU TEMA */
    .card-dark {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 25px;
        padding: 25px;
        margin-bottom: 20px;
        color: white;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .card-dark:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
    }

    /* Progress Steps */
    .progress-steps {
        display: flex;
        justify-content: space-between;
        margin: 20px 0 15px;
        flex-wrap: wrap;
    }

    .step {
        flex: 1;
        text-align: center;
        color: #8fa3d1;
        font-size: 11px;
    }

    .step.active {
        color: #4f7cff;
        font-weight: bold;
    }

    .step-icon {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        margin: 0 auto 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #20345f;
        font-size: 16px;
        color: #8fa3d1;
    }

    .step.active .step-icon {
        background: #4f7cff;
        color: white;
    }

    .progress-dark {
        height: 6px;
        background: #24324d;
        border-radius: 50px;
        overflow: hidden;
        margin: 10px 0 20px;
    }

    .progress-dark-bar {
        height: 100%;
        background: #4f7cff;
        border-radius: 50px;
    }

    .status-chip {
        background: #4f7cff;
        color: white;
        padding: 6px 18px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 12px;
        display: inline-block;
        letter-spacing: 0.5px;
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

    .btn-custom {
        padding: 8px 20px;
        font-size: 13px;
        border-radius: 12px;
        font-weight: 600;
        margin-right: 8px;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-custom:hover {
        transform: translateY(-2px);
    }

    .btn-success-custom {
        background: #28a745;
        color: white;
        border: none;
    }

    .btn-danger-custom {
        background: #dc3545;
        color: white;
        border: none;
    }

    .btn-primary-custom {
        background: #4f7cff;
        color: white;
        border: none;
    }

    .btn-info-custom {
        background: #17a2b8;
        color: white;
        border: none;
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

    .total-keseluruhan strong {
        color: white !important;
    }

    .total-keseluruhan span {
        color: #21d07a;
        font-size: 22px;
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
        margin: 20px 0;
    }

    @media (max-width: 768px) {
        .progress-steps {
            gap: 10px;
        }

        .step-icon {
            width: 30px;
            height: 30px;
            font-size: 12px;
        }

        .pesanan-mitra {
            font-size: 16px;
        }

        .card-dark {
            padding: 15px;
        }

        .btn-custom {
            margin-bottom: 8px;
        }

        .header-section {
            flex-direction: column;
            text-align: center;
        }

        .section-title {
            flex-wrap: wrap;
        }
    }
</style>

<div class="pesanan-container">

    <!-- HEADER UTAMA -->
    <div class="header-section">
        <h2 class="page-title">
            📦 Manajemen Pesanan
        </h2>
        <a href="export_riwayat_pdf.php" target="_blank" class="btn-export-riwayat" id="exportRiwayatBtn">
            📄 Export PDF Riwayat
        </a>
    </div>

    <!-- ==================== SECTION 1: PESANAN AKTIF (BELUM SELESAI) ==================== -->
    <div class="section-title">
        <h3>📋 Pesanan Aktif</h3>
        <span class="section-badge"><?= $jumlah_aktif ?> pesanan belum selesai</span>
    </div>

    <?php if (empty($pesanan_aktif)): ?>
        <div class="card-dark">
            <div class="alert-custom">
                <i class="fas fa-check-circle fa-2x mb-2 d-block"></i>
                Tidak ada pesanan aktif<br>
                <small>Semua pesanan sudah selesai</small>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($pesanan_aktif as $p): ?>
            <?php
            $progress = 20;
            if ($p['status'] == 'disetujui') $progress = 40;
            elseif ($p['status'] == 'diproses') $progress = 60;
            elseif ($p['status'] == 'dikirim') $progress = 80;
            ?>

            <div class="card-dark">
                <div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
                    <div>
                        <div class="pesanan-mitra">🏢 <?= htmlspecialchars($p['nama_perusahaan']) ?></div>
                        <div class="pesanan-sub">No Pesanan : #<?= $p['id_pesanan'] ?></div>
                        <div class="pesanan-sub"><?= date('d M Y H:i', strtotime($p['tanggal_pesan'])) ?></div>
                    </div>
                    <span class="status-chip mt-2 mt-sm-0"><?= strtoupper($p['status']) ?></span>
                </div>

                <div class="progress-steps">
                    <div class="step <?= $progress >= 20 ? 'active' : '' ?>">
                        <div class="step-icon">⌛</div>
                        Menunggu
                    </div>
                    <div class="step <?= $progress >= 40 ? 'active' : '' ?>">
                        <div class="step-icon">✔</div>
                        Disetujui
                    </div>
                    <div class="step <?= $progress >= 60 ? 'active' : '' ?>">
                        <div class="step-icon">⚙</div>
                        Diproses
                    </div>
                    <div class="step <?= $progress >= 80 ? 'active' : '' ?>">
                        <div class="step-icon">🚚</div>
                        Dikirim
                    </div>
                    <div class="step">
                        <div class="step-icon">✓</div>
                        Selesai
                    </div>
                </div>
                <div class="progress-dark mb-4">
                    <div class="progress-dark-bar" style="width:<?= $progress ?>%"></div>
                </div>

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
                                Rp <?= number_format($p['jumlah_kg'] * $p['harga_per_kg'], 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-12 mb-2">
                        <div class="info-item">
                            <b>📍 Alamat Pengiriman</b><?= htmlspecialchars($p['alamat_pemesan']) ?>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <?php if ($p['status'] == 'menunggu'): ?>
                        <a href="update_status.php?id=<?= $p['id_pesanan'] ?>&status=disetujui" class="btn-custom btn-success-custom">✓ Setujui</a>
                        <a href="update_status.php?id=<?= $p['id_pesanan'] ?>&status=ditolak" class="btn-custom btn-danger-custom">✕ Tolak</a>
                    <?php elseif ($p['status'] == 'disetujui'): ?>
                        <a href="update_status.php?id=<?= $p['id_pesanan'] ?>&status=diproses" class="btn-custom btn-primary-custom">⚙ Proses Pesanan</a>
                    <?php elseif ($p['status'] == 'diproses'): ?>
                        <a href="update_status.php?id=<?= $p['id_pesanan'] ?>&status=dikirim" class="btn-custom btn-info-custom">🚚 Kirim Pesanan</a>
                    <?php elseif ($p['status'] == 'dikirim'): ?>
                        <a href="update_status.php?id=<?= $p['id_pesanan'] ?>&status=selesai" class="btn-custom btn-success-custom">✓ Tandai Selesai</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- ==================== SECTION 2: RIWAYAT PESANAN SELESAI ==================== -->
    <div class="section-title" style="margin-top: 40px;">
        <h3>📜 Riwayat Pesanan Selesai</h3>
        <span class="section-badge"><?= $jumlah_riwayat ?> pesanan selesai</span>
    </div>

    <?php if (empty($pesanan_riwayat)): ?>
        <div class="card-dark">
            <div class="alert-custom">
                <i class="fas fa-history fa-2x mb-2 d-block"></i>
                Belum ada riwayat pesanan selesai
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($pesanan_riwayat as $p): ?>
            <?php $total_harga = $p['jumlah_kg'] * $p['harga_per_kg']; ?>

            <div class="card-dark">
                <div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
                    <div>
                        <div class="pesanan-mitra">🏢 <?= htmlspecialchars($p['nama_perusahaan']) ?></div>
                        <div class="pesanan-sub">No Pesanan : #<?= $p['id_pesanan'] ?></div>
                        <div class="pesanan-sub">Selesai pada: <?= date('d M Y H:i', strtotime($p['tanggal_pesan'])) ?></div>
                    </div>
                    <span class="status-selesai-badge">✓ SELESAI</span>
                </div>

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

<script>
    // Optional: Scroll ke riwayat jika ada parameter
    if (window.location.hash === '#riwayat') {
        document.querySelector('.section-title:last-child')?.scrollIntoView({
            behavior: 'smooth'
        });
    }
</script>