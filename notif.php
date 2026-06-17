<?php
require_once 'Koneksi/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'petani') {
    echo "<script>alert('Akses ditolak!'); window.location='login.php';</script>";
    exit;
}

$id_petani = $_SESSION['user_id'];

// Ambil notifikasi
$query = mysqli_query($conn, "
    SELECT * FROM notifikasi 
    WHERE id_user = '$id_petani' AND role = 'petani' 
    ORDER BY created_at DESC
");

// Tandai sudah dibaca
mysqli_query($conn, "
    UPDATE notifikasi SET status_baca = 1 
    WHERE id_user = '$id_petani' AND role = 'petani'
");
?>

<style>
    .notif-wrapper {
        max-width: 800px;
        margin: auto;
    }

    .notif-header h3 {
        color: white !important;
        font-weight: bold;
        margin-bottom: 25px;
        font-size: 22px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    .notif-card {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 20px;
        padding: 18px 20px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .notif-card:hover {
        transform: translateX(8px);
        border-color: #4f7cff;
    }

    .notif-card .title {
        font-weight: bold;
        color: white;
        font-size: 15px;
        margin-bottom: 8px;
    }

    .notif-card .date {
        color: #8fa3d1;
        font-size: 12px;
    }

    a {
        text-decoration: none;
    }

    .kosong {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 20px;
        padding: 50px;
        text-align: center;
        color: white;
    }
</style>

<div class="notif-wrapper">
    <div class="notif-header">
        <h3>🔔 Notifikasi Petani</h3>
    </div>

    <?php if (mysqli_num_rows($query) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($query)):
            $id_pesanan = 0;
            if (!empty($row['id_referensi'])) {
                $id_pesanan = $row['id_referensi'];
            } else {
                preg_match('/#(\d+)/', $row['pesan'], $matches);
                $id_pesanan = isset($matches[1]) ? (int)$matches[1] : 0;
            }

            $icon = "📦";
            $pesan_lower = strtolower($row['pesan']);
            if (strpos($pesan_lower, 'ulasan') !== false) $icon = "⭐";
            elseif (strpos($pesan_lower, 'disetujui') !== false) $icon = "✅";
            elseif (strpos($pesan_lower, 'ditolak') !== false) $icon = "❌";
            elseif (strpos($pesan_lower, 'diproses') !== false) $icon = "⚙️";
            elseif (strpos($pesan_lower, 'dikirim') !== false) $icon = "🚚";
            elseif (strpos($pesan_lower, 'selesai') !== false) $icon = "🎉";

            $link = ($id_pesanan > 0) ? "detail_pesanan_petani.php?id=$id_pesanan" : "#";
        ?>
            <a href="<?= $link ?>">
                <div class="notif-card">
                    <div class="title">
                        <span style="margin-right: 8px;"><?= $icon ?></span>
                        <?= htmlspecialchars($row['pesan']) ?>
                    </div>
                    <div class="date">📅 <?= date('d M Y H:i', strtotime($row['created_at'])) ?></div>
                </div>
            </a>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="kosong">
            <p>📭 Belum ada notifikasi</p>
        </div>
    <?php endif; ?>
</div>