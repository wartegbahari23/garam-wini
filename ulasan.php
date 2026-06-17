<?php
include 'Koneksi/db.php';

$id_mitra = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_pesanan = intval($_POST['id_pesanan']);
    $rating     = intval($_POST['rating']);
    $komentar   = mysqli_real_escape_string(
        $conn,
        $_POST['komentar']
    );

    $cek = mysqli_query($conn, "
        SELECT *
        FROM ulasan
        WHERE id_pesanan='$id_pesanan'
    ");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('Pesanan ini sudah pernah diberi ulasan');
            location='index.php?menu=ulasan';
        </script>";
        exit;
    }

    // Ambil id_petani dan data pesanan untuk notifikasi
    $queryPetani = mysqli_query($conn, "
        SELECT s.id_petani, p.jenis_garam, pt.nama AS nama_petani
        FROM pesanan ps
        JOIN stok s ON ps.id_stok = s.id_stok
        JOIN produk p ON s.id_produk = p.id_produk
        JOIN petani pt ON s.id_petani = pt.id_petani
        WHERE ps.id_pesanan = '$id_pesanan'
    ");
    $dataPetani = mysqli_fetch_assoc($queryPetani);
    $id_petani = $dataPetani['id_petani'];
    $jenis_garam = $dataPetani['jenis_garam'];

    mysqli_query($conn, "
        INSERT INTO ulasan
        (id_pesanan, rating, komentar)
        VALUES
        (
            '$id_pesanan',
            '$rating',
            '$komentar'
        )
    ");

    mysqli_query($conn, "
        UPDATE pesanan
        SET status_ulasan=1
        WHERE id_pesanan='$id_pesanan'
    ");

    // =========================================================
    // NOTIFIKASI KE PETANI
    // =========================================================
    $bintang = "";
    for ($i = 1; $i <= 5; $i++) {
        $bintang .= ($i <= $rating) ? "⭐" : "☆";
    }

    $notif_petani = "⭐ Ulasan baru untuk {$jenis_garam}: {$rating}/5 {$bintang}";

    mysqli_query($conn, "
        INSERT INTO notifikasi
        (id_user, role, pesan, jenis, id_referensi, created_at, status_baca)
        VALUES
        ('$id_petani', 'petani', '$notif_petani', 'ulasan', '$id_pesanan', NOW(), 0)
    ");

    // =========================================================
    // NOTIFIKASI KE MITRA (KONFIRMASI ULASAN TELAH DIKIRIM)
    // =========================================================
    $notif_mitra = "✅ Ulasan Anda untuk {$jenis_garam} (rating {$rating}/5) telah terkirim. Terima kasih!";

    mysqli_query($conn, "
        INSERT INTO notifikasi
        (id_user, role, pesan, jenis, id_referensi, created_at, status_baca)
        VALUES
        ('$id_mitra', 'mitra', '$notif_mitra', 'ulasan_terkirim', '$id_pesanan', NOW(), 0)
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
            window.location.href = 'index.php?menu=ulasan';
        });
    </script>";
    exit;
}

// Ambil pesanan yang sudah selesai dan belum diulas
$data = mysqli_query($conn, "
SELECT
    p.id_pesanan,
    pr.jenis_garam,
    pt.nama AS nama_petani,
    p.tanggal_pesan
FROM pesanan p
JOIN stok s ON p.id_stok = s.id_stok
JOIN produk pr ON s.id_produk = pr.id_produk
JOIN petani pt ON s.id_petani = pt.id_petani
WHERE p.id_mitra = '$id_mitra'
AND p.status = 'selesai'
AND p.status_ulasan = 0
ORDER BY p.tanggal_pesan DESC
");

// Ambil riwayat ulasan
$riwayat = mysqli_query($conn, "
SELECT
    u.*,
    pr.jenis_garam,
    pt.nama AS nama_petani
FROM ulasan u
JOIN pesanan p ON u.id_pesanan = p.id_pesanan
JOIN stok s ON p.id_stok = s.id_stok
JOIN produk pr ON s.id_produk = pr.id_produk
JOIN petani pt ON s.id_petani = pt.id_petani
WHERE p.id_mitra = '$id_mitra'
ORDER BY u.created_at DESC
");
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
    }

    .card-ulasan {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 25px;
        color: white;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        transition: all 0.3s ease;
    }

    .card-ulasan:hover {
        transform: translateY(-3px);
        border-color: rgba(70, 120, 255, 0.5);
    }

    .card-ulasan h3 {
        color: #4f7cff;
        margin-bottom: 15px;
        font-weight: bold;
    }

    .card-ulasan p {
        color: #b7c3e0;
        margin-bottom: 10px;
    }

    .card-ulasan p b {
        color: white;
    }

    label {
        display: block;
        font-weight: bold;
        color: #b7c3e0;
        margin-bottom: 8px;
    }

    textarea {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        border: 1px solid rgba(70, 120, 255, 0.3);
        background: rgba(255, 255, 255, 0.08);
        color: white;
        font-size: 14px;
        resize: vertical;
        box-sizing: border-box;
    }

    textarea:focus {
        outline: none;
        border-color: #4f7cff;
        background: rgba(255, 255, 255, 0.12);
    }

    textarea::placeholder {
        color: #8fa3d1;
    }

    select {
        width: 200px;
        padding: 12px;
        border-radius: 12px;
        border: 1px solid rgba(70, 120, 255, 0.3);
        background: rgba(255, 255, 255, 0.08);
        color: white;
        font-size: 14px;
        cursor: pointer;
    }

    select:focus {
        outline: none;
        border-color: #4f7cff;
    }

    select option {
        background: #0a1326;
        color: white;
    }

    .btn-kirim {
        background: #4f7cff;
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 12px;
        cursor: pointer;
        font-weight: bold;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .btn-kirim:hover {
        background: #2E6BC5;
        transform: translateY(-2px);
    }

    h2 {
        color: white;
        margin-bottom: 20px;
        font-weight: bold;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    .rating-stars {
        font-size: 20px;
        letter-spacing: 2px;
    }

    .small-text {
        color: #8fa3d1;
        font-size: 12px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .card-ulasan {
            padding: 15px;
        }

        select {
            width: 100%;
        }

        .btn-kirim {
            width: 100%;
        }
    }
</style>

<h2>⭐ Beri Ulasan</h2>

<?php if (mysqli_num_rows($data) > 0): ?>

    <?php while ($d = mysqli_fetch_assoc($data)): ?>

        <div class="card-ulasan">

            <h3>🧂 <?= htmlspecialchars($d['jenis_garam']); ?></h3>

            <p><b>👨‍🌾 Petani :</b> <?= htmlspecialchars($d['nama_petani']); ?></p>
            <p><b>📅 Tanggal Pesanan :</b> <?= date('d M Y', strtotime($d['tanggal_pesan'])); ?></p>

            <form method="POST">

                <input type="hidden" name="id_pesanan" value="<?= $d['id_pesanan']; ?>">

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
                <textarea name="komentar" rows="4" required placeholder="Tulis pengalaman Anda..."></textarea>

                <br><br>

                <button type="submit" class="btn-kirim">
                    📤 Kirim Ulasan
                </button>

            </form>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="card-ulasan">

        <h3>📭 Belum Ada Pesanan Yang Bisa Diulas</h3>

        <p>
            Anda dapat memberikan ulasan setelah pesanan
            selesai dan barang telah diterima.
        </p>

    </div>

<?php endif; ?>

<br>

<h2>📝 Riwayat Ulasan Saya</h2>

<?php if (mysqli_num_rows($riwayat) > 0): ?>

    <?php while ($u = mysqli_fetch_assoc($riwayat)): ?>

        <div class="card-ulasan">

            <h3>🧂 <?= htmlspecialchars($u['jenis_garam']); ?></h3>

            <p class="rating-stars">
                <?php
                for ($i = 1; $i <= 5; $i++) {
                    echo ($i <= $u['rating']) ? "⭐" : "☆";
                }
                ?>
                <span style="color:#4f7cff;"> (<?= $u['rating'] ?>/5)</span>
            </p>

            <p><b>💬 Komentar:</b><br><?= htmlspecialchars($u['komentar']); ?></p>

            <p class="small-text">
                📅 Dikirim pada : <?= date('d M Y H:i', strtotime($u['created_at'])); ?>
            </p>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="card-ulasan">

        <h3>📭 Belum Ada Ulasan</h3>
        <p>Anda belum pernah memberikan ulasan.</p>

    </div>

<?php endif; ?>