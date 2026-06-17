<?php
session_start();
error_reporting(0);
ini_set('display_errors', 0);

require_once 'Koneksi/db.php';

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

// CEK ROLE PETANI
if ($_SESSION['user_type'] !== 'petani') {
    echo "<script>alert('Akses ditolak! Halaman ini khusus untuk petani.'); window.location='index.php';</script>";
    exit;
}

$id_petani = $_SESSION['user_id'];
$id_pesanan = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// CEK PARAMETER ID
if ($id_pesanan == 0) {
    echo "<script>alert('ID Pesanan tidak ditemukan! Silakan pilih pesanan dari notifikasi.'); window.location='notifikasi_petani.php';</script>";
    exit;
}

// Ambil detail pesanan
$pesanan = query("
    SELECT 
        p.*,
        pr.jenis_garam,
        pr.gambar,
        m.nama_perusahaan,
        m.nama_pemilik,
        m.no_hp,
        s.harga_per_kg
    FROM pesanan p
    JOIN stok s ON p.id_stok = s.id_stok
    JOIN produk pr ON s.id_produk = pr.id_produk
    JOIN mitra m ON p.id_mitra = m.id_mitra
    WHERE p.id_pesanan = $id_pesanan AND s.id_petani = $id_petani
");

// CEK APAKAH PESANAN DITEMUKAN
if (count($pesanan) == 0) {
    echo "<script>alert('Pesanan tidak ditemukan atau bukan milik Anda!'); window.location='notifikasi_petani.php';</script>";
    exit;
}

$p = $pesanan[0];
$total_harga = $p['jumlah_kg'] * $p['harga_per_kg'];

// PROSES UPDATE STATUS (jika ada form submit)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $status_baru = $_POST['status'];
    $nomor_resi = isset($_POST['nomor_resi']) ? mysqli_real_escape_string($conn, $_POST['nomor_resi']) : '';

    // Validasi status
    $allowed = ['disetujui', 'ditolak', 'diproses', 'dikirim', 'selesai'];
    if (in_array($status_baru, $allowed)) {
        $update_sql = "UPDATE pesanan SET status = '$status_baru'";
        if ($nomor_resi && $status_baru == 'dikirim') {
            $update_sql .= ", nomor_resi = '$nomor_resi', waktu_kirim = NOW()";
        }
        $update_sql .= " WHERE id_pesanan = $id_pesanan";
        mysqli_query($conn, $update_sql);

        // Notifikasi ke mitra
        $notif_mitra = "Status pesanan #$id_pesanan Anda telah diperbarui menjadi " . strtoupper($status_baru);
        mysqli_query($conn, "
            INSERT INTO notifikasi (id_user, role, pesan, jenis, id_referensi, created_at, status_baca)
            VALUES ('{$p['id_mitra']}', 'mitra', '$notif_mitra', 'pesanan_update', '$id_pesanan', NOW(), 0)
        ");

        // Redirect ke detail pesanan yang sama
        echo "<!DOCTYPE html>
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Status pesanan diubah menjadi " . strtoupper($status_baru) . "',
                confirmButtonColor: '#28a745',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 1500,
                showConfirmButton: true
            }).then(() => {
                window.location.href = 'detail_pesanan_petani.php?id=$id_pesanan';
            });
        </script>
        </body>
        </html>";
        exit;
    }
}

// Hitung progress
$progress = 20;
if ($p['status'] == 'disetujui') $progress = 40;
elseif ($p['status'] == 'diproses') $progress = 60;
elseif ($p['status'] == 'dikirim') $progress = 80;
elseif ($p['status'] == 'selesai') $progress = 100;

// Ambil ulasan jika ada
$ulasan = query("SELECT * FROM ulasan WHERE id_pesanan = $id_pesanan");
?>

<style>
    * {
        font-style: italic !important;
    }

    body {
        background: linear-gradient(135deg, #2C5F8A 0%, #3A7BD5 50%, #4A90C4 100%) !important;
        font-family: 'Segoe UI', sans-serif;
        padding: 20px;
        min-height: 100vh;
        margin: 0;
    }

    .detail-container {
        max-width: 1000px;
        margin: auto;
    }

    .detail-card {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 25px;
        padding: 30px;
        color: white;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        transition: transform 0.2s;
    }

    .detail-card:hover {
        transform: translateY(-5px);
    }

    .detail-title {
        text-align: center;
        margin-bottom: 25px;
        color: #4f7cff;
        font-weight: bold;
        border-bottom: 2px solid rgba(70, 120, 255, 0.3);
        padding-bottom: 15px;
    }

    .btn-notif-wrapper {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 20px;
    }

    .btn-notif {
        background: linear-gradient(135deg, #4f7cff, #2E6BC5);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 12px;
        cursor: pointer;
        font-weight: bold;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .btn-notif:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        background: linear-gradient(135deg, #2E6BC5, #1a4a8f);
    }

    .info-group {
        margin-bottom: 20px;
    }

    .info-group h4 {
        color: #4f7cff;
        font-size: 16px;
        border-bottom: 2px solid rgba(70, 120, 255, 0.3);
        padding-bottom: 8px;
        margin-bottom: 12px;
    }

    .info-row {
        display: flex;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }

    .info-label {
        width: 140px;
        color: #b7c3e0;
    }

    .info-value {
        flex: 1;
        color: white;
        font-weight: bold;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 15px;
        border-radius: 20px;
        font-weight: bold;
        font-size: 13px;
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

    .btn-group {
        display: flex;
        gap: 15px;
        margin-top: 25px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .btn-primary,
    .btn-danger,
    .btn-warning,
    .btn-success {
        padding: 10px 20px;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        font-weight: bold;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-primary {
        background: #4f7cff;
        color: white;
    }

    .btn-primary:hover {
        background: #2E6BC5;
        transform: translateY(-2px);
    }

    .btn-danger {
        background: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background: #c82333;
        transform: translateY(-2px);
    }

    .btn-warning {
        background: #ffc107;
        color: #333;
    }

    .btn-warning:hover {
        background: #e0a800;
        transform: translateY(-2px);
    }

    .btn-success {
        background: #28a745;
        color: white;
    }

    .btn-success:hover {
        background: #218838;
        transform: translateY(-2px);
    }

    .total-harga {
        color: #21d07a;
        font-size: 20px;
    }

    .ulasan-card {
        background: rgba(33, 208, 122, 0.1);
        border: 1px solid rgba(33, 208, 122, 0.3);
        border-radius: 15px;
        padding: 15px;
        margin-top: 15px;
    }

    .rating-stars {
        font-size: 20px;
        letter-spacing: 2px;
    }

    hr {
        border-color: rgba(70, 120, 255, 0.2);
        margin: 20px 0;
    }

    @media (max-width: 768px) {
        .detail-card {
            padding: 20px;
        }

        .info-row {
            flex-direction: column;
        }

        .info-label {
            width: 100%;
            margin-bottom: 5px;
        }

        .btn-group {
            flex-direction: column;
        }

        .btn-group a,
        .btn-group button {
            width: 100%;
        }

        .btn-notif-wrapper {
            margin-bottom: 15px;
        }

        .btn-notif {
            padding: 8px 15px;
            font-size: 12px;
        }
    }
</style>

<div class="detail-container">
    <div class="detail-card">

        <div class="btn-notif-wrapper">
            <a href="index.php?menu=notifikasi" class="btn-notif">
                🔔 Kembali ke Notifikasi
            </a>
        </div>
        <h2 class="detail-title">📦 Detail Pesanan #<?= $p['id_pesanan'] ?></h2>

        <!-- Progress Steps -->
        <div class="progress-steps">
            <div class="step <?= $progress >= 20 ? 'active' : '' ?>">
                <div class="step-icon">⌛</div> Menunggu
            </div>
            <div class="step <?= $progress >= 40 ? 'active' : '' ?>">
                <div class="step-icon">✔</div> Disetujui
            </div>
            <div class="step <?= $progress >= 60 ? 'active' : '' ?>">
                <div class="step-icon">⚙</div> Diproses
            </div>
            <div class="step <?= $progress >= 80 ? 'active' : '' ?>">
                <div class="step-icon">🚚</div> Dikirim
            </div>
            <div class="step <?= $progress >= 100 ? 'active' : '' ?>">
                <div class="step-icon">✓</div> Selesai
            </div>
        </div>
        <div class="progress-dark">
            <div class="progress-dark-bar" style="width: <?= $progress ?>%"></div>
        </div>

        <hr>

        <div class="info-group">
            <h4>📝 Biodata Pemesan (Mitra)</h4>
            <div class="info-row">
                <div class="info-label">Nama Pemilik</div>
                <div class="info-value"><?= htmlspecialchars($p['nama_pemilik'] ?? $p['nama_perusahaan']) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">No HP</div>
                <div class="info-value"><?= htmlspecialchars($p['no_hp']) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Alamat Kirim</div>
                <div class="info-value"><?= htmlspecialchars($p['alamat_pemesan']) ?></div>
            </div>
        </div>

        <div class="info-group">
            <h4>🧂 Detail Pesanan</h4>
            <div class="info-row">
                <div class="info-label">Jenis Garam</div>
                <div class="info-value"><?= htmlspecialchars($p['jenis_garam']) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Jumlah</div>
                <div class="info-value"><?= number_format($p['jumlah_kg'], 2, ',', '.') ?> Kg</div>
            </div>
            <div class="info-row">
                <div class="info-label">Harga per Kg</div>
                <div class="info-value">Rp <?= number_format($p['harga_per_kg'], 0, ',', '.') ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Total Harga</div>
                <div class="info-value total-harga">Rp <?= number_format($total_harga, 0, ',', '.') ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Metode</div>
                <div class="info-value"><?= htmlspecialchars($p['metode_pembayaran'] ?? 'COD') ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Status Pembayaran</div>
                <div class="info-value">
                    <span style="color: <?= $p['status_pembayaran'] == 'lunas' ? '#21d07a' : '#ffc107' ?>">
                        <?= strtoupper(str_replace('_', ' ', $p['status_pembayaran'] ?? 'BELUM BAYAR')) ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="info-group">
            <h4>📊 Status</h4>
            <div class="info-row">
                <div class="info-label">Status Pesanan</div>
                <div class="info-value">
                    <span class="status-badge status-<?= $p['status'] ?>">
                        <?= strtoupper($p['status']) ?>
                    </span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal Pesan</div>
                <div class="info-value"><?= date('d M Y H:i', strtotime($p['tanggal_pesan'])) ?></div>
            </div>
        </div>

        <?php if (!empty($p['catatan'])): ?>
            <div class="info-group">
                <h4>📝 Catatan</h4>
                <div class="info-row">
                    <div class="info-value"><?= htmlspecialchars($p['catatan']) ?></div>
                </div>
            </div>
        <?php endif; ?>

        <!-- TAMPILAN ULASAN DARI MITRA (jika ada) -->
        <?php if (count($ulasan) > 0): $u = $ulasan[0]; ?>
            <div class="ulasan-card">
                <h4 style="color: #21d07a; margin: 0 0 10px 0;">⭐ Ulasan dari Mitra</h4>
                <div class="rating-stars">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <?= $i <= $u['rating'] ? '⭐' : '☆' ?>
                    <?php endfor; ?>
                    <span style="color: #4f7cff;"> (<?= $u['rating'] ?>/5)</span>
                </div>
                <p style="margin-top: 10px;"><strong>Komentar:</strong> "<?= htmlspecialchars($u['komentar']) ?>"</p>
                <small style="color: #8fa3d1;">Diulas pada: <?= date('d M Y H:i', strtotime($u['created_at'])) ?></small>
            </div>
        <?php endif; ?>

        <!-- FORM UPDATE STATUS (hanya jika belum selesai) -->
        <?php if ($p['status'] != 'selesai' && $p['status'] != 'ditolak'): ?>
            <div class="info-group">
                <h4>⚙ Update Status Pesanan</h4>
                <form method="POST" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                    <select name="status" required style="padding: 10px; border-radius: 8px; background: #20345f; color: white; border: 1px solid #4f7cff;">
                        <option value="">-- Pilih Status --</option>
                        <?php if ($p['status'] == 'menunggu'): ?>
                            <option value="disetujui">✅ Setujui Pesanan</option>
                            <option value="ditolak">❌ Tolak Pesanan</option>
                        <?php elseif ($p['status'] == 'disetujui'): ?>
                            <option value="diproses">⚙ Proses Pesanan</option>
                        <?php elseif ($p['status'] == 'diproses'): ?>
                            <option value="dikirim">🚚 Kirim Pesanan</option>
                        <?php elseif ($p['status'] == 'dikirim'): ?>
                            <option value="selesai">✅ Tandai Selesai</option>
                        <?php endif; ?>
                    </select>
                    <input type="text" name="nomor_resi" placeholder="Nomor Resi (jika dikirim)" style="padding: 10px; border-radius: 8px; background: #20345f; color: white; border: 1px solid #4f7cff;">
                    <button type="submit" name="update_status" class="btn-success">Update Status</button>
                </form>
            </div>
        <?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>