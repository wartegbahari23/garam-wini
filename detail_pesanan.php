<?php
require_once 'Koneksi/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_mitra = $_SESSION['user_id'];
$id_pesanan = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_pesanan <= 0) {
    echo "<div class='alert alert-danger'>Pesanan tidak ditemukan.</div>";
    exit;
}

// Ambil data pesanan - dengan filter id_mitra untuk keamanan
$sql = "SELECT 
            ps.*,
            p.jenis_garam,
            p.gambar,
            s.harga_per_kg,
            pt.nama AS nama_petani,
            pt.id_petani
        FROM pesanan ps
        JOIN stok s ON ps.id_stok = s.id_stok
        JOIN produk p ON s.id_produk = p.id_produk
        JOIN petani pt ON s.id_petani = pt.id_petani
        WHERE ps.id_pesanan = $id_pesanan 
        AND ps.id_mitra = $id_mitra";

$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<div class='alert alert-danger'>Pesanan tidak ditemukan atau bukan milik Anda.</div>";
    exit;
}

$p = $data;
$total_harga = $p['jumlah_kg'] * $p['harga_per_kg'];

// Proses submit ulasan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    $id_pesanan_post = intval($_POST['id_pesanan']);
    $rating = intval($_POST['rating']);
    $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);

    // Cek apakah sudah pernah memberi ulasan
    $cek = mysqli_query($conn, "
        SELECT * FROM ulasan WHERE id_pesanan='$id_pesanan_post'
    ");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'Gagal!',
                text: 'Pesanan ini sudah pernah diberi ulasan',
                confirmButtonColor: '#4f7cff',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white'
            });
        </script>";
    } else {
        // Ambil id_petani dan data pesanan untuk notifikasi
        $queryPetani = mysqli_query($conn, "
            SELECT s.id_petani, p.jenis_garam, pt.nama AS nama_petani
            FROM pesanan ps
            JOIN stok s ON ps.id_stok = s.id_stok
            JOIN produk p ON s.id_produk = p.id_produk
            JOIN petani pt ON s.id_petani = pt.id_petani
            WHERE ps.id_pesanan = '$id_pesanan_post'
        ");
        $dataPetani = mysqli_fetch_assoc($queryPetani);
        $id_petani = $dataPetani['id_petani'];
        $jenis_garam = $dataPetani['jenis_garam'];

        // Insert ulasan
        mysqli_query($conn, "
            INSERT INTO ulasan (id_pesanan, rating, komentar, created_at)
            VALUES ('$id_pesanan_post', '$rating', '$komentar', NOW())
        ");

        // Update status ulasan di pesanan
        mysqli_query($conn, "
            UPDATE pesanan SET status_ulasan = 1 WHERE id_pesanan = '$id_pesanan_post'
        ");

        // NOTIFIKASI KE PETANI
        $bintang = "";
        for ($i = 1; $i <= 5; $i++) {
            $bintang .= ($i <= $rating) ? "⭐" : "☆";
        }
        $notif_petani = "⭐ Ulasan baru untuk {$jenis_garam}: {$rating}/5 {$bintang}";

        mysqli_query($conn, "
            INSERT INTO notifikasi (id_user, role, pesan, jenis, id_referensi, created_at, status_baca)
            VALUES ('$id_petani', 'petani', '$notif_petani', 'ulasan', '$id_pesanan_post', NOW(), 0)
        ");

        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Ulasan Berhasil Dikirim!',
                text: 'Terima kasih atas ulasan Anda untuk {$jenis_garam}',
                confirmButtonColor: '#3A7BD5',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 2500,
                timerProgressBar: true,
                showConfirmButton: false
            }).then(() => {
                window.location.href = 'detail_pesanan.php?id={$id_pesanan_post}';
            });
        </script>";
        exit;
    }
}

// Ambil ulasan jika sudah ada
$ulasanResult = mysqli_query($conn, "
    SELECT u.*, pr.jenis_garam, pt.nama AS nama_petani
    FROM ulasan u
    JOIN pesanan p ON u.id_pesanan = p.id_pesanan
    JOIN stok s ON p.id_stok = s.id_stok
    JOIN produk pr ON s.id_produk = pr.id_produk
    JOIN petani pt ON s.id_petani = pt.id_petani
    WHERE u.id_pesanan = $id_pesanan
");

$sudahUlas = mysqli_num_rows($ulasanResult) > 0;
$ulasanData = $sudahUlas ? mysqli_fetch_assoc($ulasanResult) : null;

// Hitung progress berdasarkan status
$progress = 20;
if ($p['status'] == 'disetujui') $progress = 40;
elseif ($p['status'] == 'diproses') $progress = 60;
elseif ($p['status'] == 'dikirim') $progress = 80;
elseif ($p['status'] == 'selesai') $progress = 100;

$isSelesai = ($p['status'] == 'selesai');

// Tentukan status_pesanan untuk badge
$status_pesanan = $p['status'];
if ($status_pesanan == 'menunggu') $status_badge = 'status-menunggu';
elseif ($status_pesanan == 'disetujui') $status_badge = 'status-disetujui';
elseif ($status_pesanan == 'ditolak') $status_badge = 'status-ditolak';
elseif ($status_pesanan == 'diproses') $status_badge = 'status-diproses';
elseif ($status_pesanan == 'dikirim') $status_badge = 'status-dikirim';
else $status_badge = 'status-selesai';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Detail Pesanan - Mitra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            font-style: italic !important;
        }

        body {
            background: linear-gradient(135deg, #2C5F8A 0%, #3A7BD5 50%, #4A90C4 100%) !important;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
            min-height: 100vh;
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
            margin-bottom: 20px;
        }

        .detail-title {
            text-align: center;
            color: #4f7cff;
            border-bottom: 2px solid rgba(70, 120, 255, 0.3);
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .info-group {
            margin-bottom: 20px;
        }

        .info-group h4 {
            color: #4f7cff;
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
        }

        .status-ditolak {
            background: #dc3545;
        }

        .status-diproses {
            background: #6f42c1;
        }

        .status-dikirim {
            background: #4f7cff;
        }

        .status-selesai {
            background: #28a745;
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

        .total-harga {
            color: #21d07a;
            font-size: 18px;
        }

        .btn-kembali {
            background: #4f7cff;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 12px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }

        .card-ulasan {
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
            border: 1px solid rgba(70, 120, 255, 0.3);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            color: white;
        }

        .rating-stars {
            font-size: 20px;
            letter-spacing: 2px;
        }

        .btn-kirim {
            background: #4f7cff;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
        }

        select,
        textarea {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(70, 120, 255, 0.3);
            border-radius: 12px;
            color: white;
            padding: 12px;
            width: 100%;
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

            .progress-steps {
                gap: 5px;
            }

            .step-icon {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <div class="detail-container">
        <div class="detail-card">
            <h2 class="detail-title">📦 Detail Pesanan #<?= $p['id_pesanan'] ?></h2>

            <div class="progress-steps">
                <div class="step <?= $progress >= 20 ? 'active' : '' ?>">
                    <div class="step-icon">⌛</div>Menunggu
                </div>
                <div class="step <?= $progress >= 40 ? 'active' : '' ?>">
                    <div class="step-icon">✔</div>Disetujui
                </div>
                <div class="step <?= $progress >= 60 ? 'active' : '' ?>">
                    <div class="step-icon">⚙</div>Diproses
                </div>
                <div class="step <?= $progress >= 80 ? 'active' : '' ?>">
                    <div class="step-icon">🚚</div>Dikirim
                </div>
                <div class="step <?= $progress >= 100 ? 'active' : '' ?>">
                    <div class="step-icon">✓</div>Selesai
                </div>
            </div>
            <div class="progress-dark">
                <div class="progress-dark-bar" style="width:<?= $progress ?>%"></div>
            </div>
            <hr>

            <div class="info-group">
                <h4>📝 Biodata Pemesan</h4>
                <div class="info-row">
                    <div class="info-label">Nama Pemesan</div>
                    <div class="info-value"><?= htmlspecialchars($p['nama_pemesan']) ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Alamat</div>
                    <div class="info-value"><?= htmlspecialchars($p['alamat_pemesan']) ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Metode Pembayaran</div>
                    <div class="info-value"><?= htmlspecialchars($p['metode_pembayaran'] ?? 'COD') ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Tanggal Pesan</div>
                    <div class="info-value"><?= date('d M Y H:i', strtotime($p['tanggal_pesan'])) ?></div>
                </div>
            </div>

            <div class="info-group">
                <h4>🧂 Rincian Pesanan</h4>
                <div class="info-row">
                    <div class="info-label">Jenis Garam</div>
                    <div class="info-value"><?= htmlspecialchars($p['jenis_garam']) ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Petani</div>
                    <div class="info-value"><?= htmlspecialchars($p['nama_petani']) ?></div>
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
            </div>

            <div class="info-group">
                <h4>📊 Status</h4>
                <div class="info-row">
                    <div class="info-label">Status Pesanan</div>
                    <div class="info-value"><span class="status-badge <?= $status_badge ?>"><?= strtoupper($status_pesanan) ?></span></div>
                </div>
                <?php if (!empty($p['nomor_resi'])): ?>
                    <div class="info-row">
                        <div class="info-label">Nomor Resi</div>
                        <div class="info-value"><?= htmlspecialchars($p['nomor_resi']) ?></div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($p['catatan'])): ?>
                <div class="info-group">
                    <h4>📝 Catatan</h4>
                    <div class="info-value"><?= htmlspecialchars($p['catatan']) ?></div>
                </div>
            <?php endif; ?>

            <a href="index.php?menu=pemesanan" class="btn-kembali">← Kembali ke Pesanan Saya</a>
        </div>

        <!-- ULASAN SECTION -->
        <?php if ($isSelesai): ?>
            <div class="card-ulasan">
                <h3>⭐ <?= $sudahUlas ? 'Ulasan Anda' : 'Beri Ulasan untuk Pesanan Ini' ?></h3>

                <?php if ($sudahUlas): ?>
                    <div class="rating-stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?= $i <= $ulasanData['rating'] ? '⭐' : '☆' ?>
                        <?php endfor; ?>
                        <span style="color:#4f7cff;"> (<?= $ulasanData['rating'] ?>/5)</span>
                    </div>
                    <p><strong>💬 Komentar:</strong><br>"<?= htmlspecialchars($ulasanData['komentar']) ?>"</p>
                    <small>📅 Diulas pada: <?= date('d M Y H:i', strtotime($ulasanData['created_at'])) ?></small>
                <?php else: ?>
                    <p><b>🧂 Jenis Garam:</b> <?= htmlspecialchars($p['jenis_garam']) ?></p>
                    <p><b>👨‍🌾 Petani:</b> <?= htmlspecialchars($p['nama_petani']) ?></p>
                    <p><b>📅 Tanggal Pesanan:</b> <?= date('d M Y', strtotime($p['tanggal_pesan'])) ?></p>

                    <form method="POST">
                        <input type="hidden" name="id_pesanan" value="<?= $p['id_pesanan'] ?>">
                        <input type="hidden" name="submit_review" value="1">

                        <label>⭐ Rating</label>
                        <select name="rating" required>
                            <option value="">-- Pilih Rating --</option>
                            <option value="5">⭐⭐⭐⭐⭐ (Sangat Baik)</option>
                            <option value="4">⭐⭐⭐⭐ (Baik)</option>
                            <option value="3">⭐⭐⭐ (Cukup)</option>
                            <option value="2">⭐⭐ (Kurang)</option>
                            <option value="1">⭐ (Sangat Kurang)</option>
                        </select>

                        <br><br>

                        <label>💬 Komentar</label>
                        <textarea name="komentar" rows="4" placeholder="Tulis pengalaman Anda..." required></textarea>

                        <br><br>

                        <button type="submit" class="btn-kirim">📤 Kirim Ulasan</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="card-ulasan">
                <h3>⭐ Ulasan Belum Tersedia</h3>
                <p>Anda dapat memberikan ulasan setelah pesanan <strong>SELESAI</strong> dan barang telah diterima.</p>
                <small>Status saat ini: <?= strtoupper($status_pesanan) ?></small>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>