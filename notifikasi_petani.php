<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once 'Koneksi/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'petani') {
    header("Location: login.php");
    exit;
}

$id_petani = $_SESSION['user_id'];

/* ==========================
   AMBIL NOTIFIKASI PETANI
========================== */

$notifikasi = query(
    "SELECT *
     FROM notifikasi
     WHERE id_user=?
     AND role='petani'
     ORDER BY created_at DESC",
    "i",
    [$id_petani]
);

/* ==========================
   TANDAI SUDAH DIBACA (SEMUA)
========================== */

execQ(
    "UPDATE notifikasi
     SET status_baca=1
     WHERE id_user=?
     AND role='petani'",
    "i",
    [$id_petani]
);
?>

<style>
    /* TEMA BIRU TUA SEPERTI DASHBOARD */
    body {
        background: linear-gradient(135deg, #2C5F8A 0%, #3A7BD5 50%, #4A90C4 100%) !important;
        font-family: 'Segoe UI', sans-serif;
        padding: 20px;
        min-height: 100vh;
    }

    .notif-wrapper {
        max-width: 1000px;
        margin: auto;
    }

    /* HEADER dengan tombol kembali ke dashboard */
    .notif-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .notif-header h3 {
        color: #4f7cff;
        font-weight: bold;
        margin: 0;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    .btn-dashboard {
        background: linear-gradient(135deg, #4f7cff, #2E6BC5);
        color: white;
        padding: 8px 18px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-dashboard:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, #2E6BC5, #1a4a8f);
    }

    .notif-card {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        transition: all 0.3s ease;
        backdrop-filter: blur(5px);
        cursor: pointer;
    }

    .notif-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        border-color: rgba(70, 120, 255, 0.5);
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.98), rgba(15, 35, 80, 0.98));
    }

    .notif-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(70, 120, 255, 0.15);
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 28px;
        color: #4f7cff;
    }

    .notif-content {
        flex: 1;
        margin-left: 15px;
    }

    .notif-content h6 {
        margin: 0;
        font-weight: bold;
        color: white;
        font-size: 16px;
    }

    .notif-content small {
        color: #8fa3d1;
        font-size: 12px;
    }

    .notif-new {
        background: #4f7cff;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        letter-spacing: 0.5px;
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0.6;
        }

        100% {
            opacity: 1;
        }
    }

    .kosong {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 20px;
        padding: 50px;
        text-align: center;
        color: white;
    }

    .kosong h5 {
        color: #b7c3e0;
        margin-bottom: 10px;
    }

    .kosong p {
        color: #8fa3d1;
        font-size: 14px;
    }

    a {
        text-decoration: none;
        color: inherit;
    }

    @media (max-width: 768px) {
        .notif-card {
            padding: 15px;
            flex-wrap: wrap;
        }

        .notif-icon {
            width: 45px;
            height: 45px;
            font-size: 22px;
        }

        .notif-content h6 {
            font-size: 14px;
        }

        .notif-new {
            margin-top: 10px;
            margin-left: 60px;
        }

        .kosong {
            padding: 30px;
        }

        .notif-header {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<div class="notif-wrapper">

    <!-- HEADER DENGAN TOMBOL KEMBALI KE DASHBOARD -->
    <div class="notif-header">
        <h3>🔔 Notifikasi Petani</h3>
        <a href="index.php?menu=dashboard" class="btn-dashboard">
            📊 Dashboard
        </a>
    </div>

    <?php if (count($notifikasi) > 0): ?>
        <?php foreach ($notifikasi as $n): ?>
            <?php
            // Tentukan icon berdasarkan jenis/pesan
            $icon = "🔔";
            $pesan_lower = strtolower($n['pesan']);

            if (str_contains($pesan_lower, 'ulasan')) {
                $icon = "⭐";
            } elseif (str_contains($pesan_lower, 'pesanan baru')) {
                $icon = "🆕";
            } elseif (str_contains($pesan_lower, 'dikirim')) {
                $icon = "🚚";
            } elseif (str_contains($pesan_lower, 'diproses')) {
                $icon = "⚙️";
            } elseif (str_contains($pesan_lower, 'selesai')) {
                $icon = "✅";
            } elseif (str_contains($pesan_lower, 'disetujui')) {
                $icon = "✔️";
            } elseif (str_contains($pesan_lower, 'ditolak')) {
                $icon = "❌";
            } else {
                $icon = "📦";
            }

            // Ambil ID Pesanan dari notifikasi
            $id_pesanan = 0;

            // Cara 1: Dari id_referensi
            if (isset($n['id_referensi']) && $n['id_referensi'] > 0) {
                $id_pesanan = $n['id_referensi'];
            }

            // Cara 2: Ekstrak dari teks pesan (pola "pesanan #123")
            if ($id_pesanan == 0) {
                preg_match('/pesanan\s*#(\d+)/i', $n['pesan'], $matches);
                if (isset($matches[1])) {
                    $id_pesanan = (int)$matches[1];
                }
            }

            // Cara 3: Ekstrak pola "#123" saja
            if ($id_pesanan == 0) {
                preg_match('/#(\d+)/', $n['pesan'], $matches);
                if (isset($matches[1])) {
                    $id_pesanan = (int)$matches[1];
                }
            }

            // Cara 4: Cari dari tabel pesanan berdasarkan stok
            if ($id_pesanan == 0 && isset($n['id_stok']) && $n['id_stok'] > 0) {
                $cari = query("SELECT id_pesanan FROM pesanan WHERE id_stok = ? LIMIT 1", "i", [$n['id_stok']]);
                if (count($cari) > 0) {
                    $id_pesanan = $cari[0]['id_pesanan'];
                }
            }

            // Tentukan link tujuan - LANGSUNG KE DETAIL PESANAN PETANI
            if ($id_pesanan > 0) {
                $target_link = 'detail_pesanan_petani.php?id=' . $id_pesanan;
            } else {
                // TETAP KE NOTIFIKASI, BUKAN DASHBOARD
                $target_link = 'notifikasi_petani.php';
            }

            $is_new = ($n['status_baca'] == 0);
            ?>

            <a href="<?= $target_link ?>">
                <div class="notif-card">
                    <div class="notif-icon"><?= $icon ?></div>
                    <div class="notif-content">
                        <h6><?= htmlspecialchars($n['pesan']) ?></h6>
                        <small>📅 <?= date('d M Y H:i', strtotime($n['created_at'])) ?></small>
                    </div>
                    <?php if ($is_new): ?>
                        <span class="notif-new">BARU</span>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="kosong">
            <h5>📭 Belum ada notifikasi</h5>
            <p>Notifikasi akan muncul ketika ada pesanan atau ulasan baru</p>
        </div>
    <?php endif; ?>
</div>