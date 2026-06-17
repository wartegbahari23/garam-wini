<?php
require_once 'Koneksi/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$id_user  = $_SESSION['user_id'];
$userType = $_SESSION['user_type'];

/* =========================================================
   AMBIL DATA NOTIFIKASI
   ========================================================= */

$query = "
    SELECT *
    FROM notifikasi
    WHERE id_user = ?
    AND role = ?
    ORDER BY created_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("is", $id_user, $userType);
$stmt->execute();
$result = $stmt->get_result();

/* =========================================================
   TANDAI SUDAH DIBACA
   ========================================================= */

$update = "
    UPDATE notifikasi
    SET status_baca = 1
    WHERE id_user = ?
    AND role = ?
";

$stmt2 = $conn->prepare($update);
$stmt2->bind_param("is", $id_user, $userType);
$stmt2->execute();
?>

<style>
    /* TEMA BIRU SEDANG - KONSISTEN DENGAN INDEX */
    * {
        font-style: italic !important;
    }

    body {
        background: linear-gradient(135deg, #2C5F8A 0%, #3A7BD5 50%, #4A90C4 100%) !important;
        font-family: 'Segoe UI', sans-serif;
        padding: 20px;
        min-height: 100vh;
    }

    .notif-container {
        max-width: 800px;
        margin: auto;
    }

    .notif-title {
        font-size: 28px;
        color: #4f7cff;
        margin-bottom: 25px;
        font-weight: bold;
        text-align: center;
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
        cursor: pointer;
    }

    .notif-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        border-color: rgba(70, 120, 255, 0.6);
    }

    .notif-card.unread {
        border-left: 4px solid #4f7cff;
    }

    .notif-icon {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        background: rgba(70, 120, 255, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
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
        font-size: 15px;
    }

    .notif-content small {
        color: #8fa3d1;
        font-size: 11px;
    }

    .notif-badge {
        background: #4f7cff;
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: bold;
    }

    .notif-empty {
        text-align: center;
        padding: 50px;
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border-radius: 20px;
        color: #b7c3e0;
    }

    /* Modal Detail */
    .modal-notif {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(5px);
    }

    .modal-notif-content {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.98), rgba(15, 35, 80, 0.98));
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 25px;
        margin: 10% auto;
        padding: 25px;
        width: 90%;
        max-width: 500px;
        color: white;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid rgba(70, 120, 255, 0.3);
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .modal-header h4 {
        color: #4f7cff;
        margin: 0;
    }

    .close-modal {
        color: #8fa3d1;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.2s;
    }

    .close-modal:hover {
        color: #4f7cff;
    }

    .modal-body {
        line-height: 1.6;
    }

    .modal-pesan {
        font-size: 16px;
        margin-bottom: 15px;
    }

    .modal-waktu {
        color: #8fa3d1;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .detail-btn {
        background: #4f7cff;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 12px;
        cursor: pointer;
        font-weight: bold;
        font-size: 14px;
        transition: all 0.3s ease;
        display: inline-block;
        text-decoration: none;
        text-align: center;
        width: 100%;
    }

    .detail-btn:hover {
        background: #2E6BC5;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .notif-card {
            padding: 12px;
        }

        .notif-icon {
            width: 40px;
            height: 40px;
            font-size: 18px;
        }

        .notif-content h6 {
            font-size: 13px;
        }

        .modal-notif-content {
            margin: 30% auto;
            width: 95%;
            padding: 15px;
        }
    }
</style>

<div class="notif-container">
    <h2 class="notif-title">🔔 Notifikasi</h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($notif = $result->fetch_assoc()): ?>
            <?php
            // Tentukan icon berdasarkan jenis/pesan
            $icon = "🔔";
            $pesan_lower = strtolower($notif['pesan']);

            if (str_contains($pesan_lower, 'ulasan')) {
                $icon = "⭐";
            } elseif (str_contains($pesan_lower, 'pesanan baru') || str_contains($pesan_lower, 'dibuat')) {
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

            $is_unread = ($notif['status_baca'] == 0);
            $jenis = $notif['jenis'] ?? 'umum';
            $ref_id = $notif['id_referensi'] ?? 0;
            ?>

            <div class="notif-card <?= $is_unread ? 'unread' : '' ?>"
                data-jenis="<?= htmlspecialchars($jenis) ?>"
                data-ref="<?= $ref_id ?>"
                data-pesan="<?= htmlspecialchars($notif['pesan']) ?>"
                data-waktu="<?= date('d M Y H:i', strtotime($notif['created_at'])) ?>"
                data-id-pesanan="<?= $ref_id ?>">

                <div class="notif-icon"><?= $icon ?></div>
                <div class="notif-content">
                    <h6><?= htmlspecialchars($notif['pesan']) ?></h6>
                    <small>📅 <?= date('d M Y H:i', strtotime($notif['created_at'])) ?></small>
                </div>
                <?php if ($is_unread): ?>
                    <span class="notif-badge">BARU</span>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="notif-empty">
            📭 Belum ada notifikasi
        </div>
    <?php endif; ?>
</div>

<!-- Modal Detail Notifikasi -->
<div id="modalNotif" class="modal-notif">
    <div class="modal-notif-content">
        <div class="modal-header">
            <h4>📋 Detail Notifikasi</h4>
            <span class="close-modal">&times;</span>
        </div>
        <div class="modal-body">
            <div class="modal-pesan" id="modalPesan"></div>
            <div class="modal-waktu" id="modalWaktu"></div>
            <div id="modalAction"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Modal elements
    const modal = document.getElementById('modalNotif');
    const closeModal = document.querySelector('.close-modal');
    const modalPesan = document.getElementById('modalPesan');
    const modalWaktu = document.getElementById('modalWaktu');
    const modalAction = document.getElementById('modalAction');

    // Data notifikasi yang akan diproses
    let currentNotif = {};

    // Add click event to all notif cards
    document.querySelectorAll('.notif-card').forEach(card => {
        card.addEventListener('click', function(e) {
            // Prevent if clicking on badge
            if (e.target.classList.contains('notif-badge')) return;

            const jenis = this.dataset.jenis;
            const refId = this.dataset.ref;
            const pesan = this.dataset.pesan;
            const waktu = this.dataset.waktu;
            const idPesanan = this.dataset.idPesanan;

            currentNotif = {
                jenis,
                refId,
                pesan,
                waktu,
                idPesanan
            };

            // Tampilkan di modal
            modalPesan.innerHTML = pesan;
            modalWaktu.innerHTML = '📅 ' + waktu;

            // Tentukan tombol aksi berdasarkan jenis notifikasi
            let actionHtml = '';

            if (jenis === 'pesanan_dibuat' || jenis === 'pesanan_disetujui' || jenis === 'pesanan_diproses' || jenis === 'pesanan_dikirim' || jenis === 'pesanan_selesai') {
                if (refId > 0) {
                    actionHtml = `<a href="index.php?menu=detail_pesanan&id=${refId}" class="detail-btn">📦 Lihat Detail Pesanan</a>`;
                } else {
                    actionHtml = `<a href="index.php?menu=pemesanan" class="detail-btn">📋 Lihat Semua Pesanan</a>`;
                }
            } else if (jenis === 'ulasan_terkirim') {
                actionHtml = `<a href="index.php?menu=ulasan" class="detail-btn">⭐ Lihat Ulasan Saya</a>`;
            } else if (jenis === 'pesanan_ditolak') {
                actionHtml = `<a href="index.php?menu=produk" class="detail-btn">🛒 Pesan Lagi</a>`;
            } else {
                // Cek dari isi pesan
                const pesanLower = pesan.toLowerCase();
                if (pesanLower.includes('pesanan')) {
                    actionHtml = `<a href="index.php?menu=pemesanan" class="detail-btn">📋 Lihat Pesanan Saya</a>`;
                } else if (pesanLower.includes('ulasan')) {
                    actionHtml = `<a href="index.php?menu=ulasan" class="detail-btn">⭐ Lihat Ulasan Saya</a>`;
                } else {
                    actionHtml = `<a href="index.php?menu=produk" class="detail-btn">🛒 Lihat Produk</a>`;
                }
            }

            modalAction.innerHTML = actionHtml;
            modal.style.display = 'block';
        });
    });

    // Close modal when clicking X
    closeModal.onclick = function() {
        modal.style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }

    // Close modal with ESC key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && modal.style.display === 'block') {
            modal.style.display = 'none';
        }
    });
</script>