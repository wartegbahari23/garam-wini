<?php
ob_start();

/* ================================================================
   index.php  –  Sistem Garam Desa Wini
   ================================================================ */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ================================================================
   WAJIB LOGIN
   ================================================================ */

if (!isset($_SESSION['user_type'])) {
    header('Location: login.php');
    exit;
}

$user_type = $_SESSION['user_type'];
$nama      = $_SESSION['nama'];
$user_id   = $_SESSION['user_id'];

/* ================================================================
   AUTH ROLE
   ================================================================ */

require_once $user_type === 'petani' ? 'auth_petani.php' : 'auth_mitra.php';

/* ================================================================
   DATABASE
   ================================================================ */

require_once 'Koneksi/db.php';

/* ================================================================
   HITUNG NOTIFIKASI
   ================================================================ */

$unread = 0;
$row = $conn->query("SELECT COUNT(*) AS c FROM notifikasi WHERE role='$user_type' AND id_user='$user_id' AND status_baca=0")->fetch_assoc();
$unread = $row ? (int)$row['c'] : 0;

/* ================================================================
   MENU
   ================================================================ */

$menu = $_GET['menu'] ?? ($user_type === 'mitra' ? 'produk' : 'dashboard');

/* ================================================================
   WHITELIST MENU
   ================================================================ */

$allow = [
    'petani' => ['dashboard', 'pesanan_masuk', 'stok', 'profil', 'notifikasi'],
    'mitra' => ['produk', 'checkout', 'pemesanan', 'detail_pesanan', 'notifikasi', 'profil']
];

if (!in_array($menu, $allow[$user_type])) {
    $menu = $allow[$user_type][0];
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sistem Garam Desa Wini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        * {
            font-style: italic;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #2C5F8A 0%, #3A7BD5 50%, #4A90C4 100%) !important;
            min-height: 100vh;
            margin: 0;
        }

        /* ========== NAVBAR MODERN ========== */
        .navbar-modern {
            background: linear-gradient(135deg, #1a2a4a, #0f1a30);
            padding: 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .navbar-brand {
            padding: 18px 0;
            font-size: 22px;
            font-weight: bold;
            color: white !important;
            text-decoration: none;
        }

        .navbar-brand span {
            color: #4f7cff;
        }

        .navbar-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .navbar-menu li {
            position: relative;
        }

        .navbar-menu li a {
            display: inline-block;
            padding: 20px 24px;
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
            border-bottom: 3px solid transparent;
        }

        .navbar-menu li a:hover {
            color: #4f7cff;
            border-bottom-color: #4f7cff;
        }

        .navbar-menu li a.active {
            color: #4f7cff;
            border-bottom-color: #4f7cff;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            background: rgba(79, 124, 255, 0.2);
            padding: 8px 15px;
            border-radius: 25px;
            color: white;
            font-size: 14px;
            text-decoration: none;
            transition: 0.3s;
            cursor: pointer;
        }

        .user-info:hover {
            background: rgba(79, 124, 255, 0.4);
            transform: translateY(-2px);
        }

        .logout-btn {
            background: rgba(220, 53, 69, 0.2);
            color: #ff6b6b !important;
            padding: 8px 18px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #dc3545;
            color: white !important;
        }

        .badge-notif {
            background: #dc3545;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 50%;
            position: absolute;
            top: 12px;
            right: 15px;
        }

        /* CARD GLOBAL */
        .card,
        .card-box,
        .card-profil {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .card-stok {
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95)) !important;
            backdrop-filter: none !important;
            border: 1px solid rgba(70, 120, 255, 0.3) !important;
            border-radius: 25px;
            padding: 25px;
            margin-bottom: 25px;
            color: white;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        }

        @media (max-width: 768px) {
            .navbar-container {
                flex-direction: column;
                padding: 10px;
            }

            .navbar-menu {
                flex-wrap: wrap;
                justify-content: center;
            }

            .navbar-menu li a {
                padding: 10px 15px;
            }
        }
    </style>
</head>

<body data-page="<?= htmlspecialchars($menu) ?>">

    <!-- =========================================================
         NAVBAR MODERN
    ========================================================== -->

    <nav class="navbar-modern">
        <div class="navbar-container">
            <!-- Kiri: Brand / Logo -->
            <?php if ($user_type === 'petani'): ?>
                <a href="index.php" class="navbar-brand">🌊 <span>Petani</span> Garam</a>
            <?php else: ?>
                <a href="index.php?menu=produk" class="navbar-brand">🌊 <span>Mitra</span> Garam</a>
            <?php endif; ?>

            <!-- Tengah: Menu -->
            <ul class="navbar-menu">
                <?php if ($user_type === 'petani'): ?>
                    <li><a href="?menu=dashboard" class="<?= $menu === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a></li>
                    <li><a href="?menu=pesanan_masuk" class="<?= $menu === 'pesanan_masuk' ? 'active' : '' ?>">📋 Pesanan Masuk</a></li>
                    <li><a href="?menu=stok" class="<?= $menu === 'stok' ? 'active' : '' ?>">📦 Kelola Stok</a></li>
                    <li style="position: relative;">
                        <a href="?menu=notifikasi" class="<?= $menu === 'notifikasi' ? 'active' : '' ?>">
                            🔔 Notifikasi
                            <?php
                            $notif = query("SELECT COUNT(*) AS total FROM notifikasi WHERE id_user=? AND role='petani' AND status_baca=0", "i", [$_SESSION['user_id']]);
                            if ($notif[0]['total'] > 0):
                            ?>
                                <span class="badge-notif"><?= $notif[0]['total'] ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php else: ?>
                    <li><a href="?menu=produk" class="<?= $menu === 'produk' ? 'active' : '' ?>">📦 Lihat Produk</a></li>
                    <li><a href="?menu=pemesanan" class="<?= $menu === 'pemesanan' ? 'active' : '' ?>">📋 Pesanan Saya</a></li>
                    <li style="position: relative;">
                        <a href="?menu=notifikasi" class="<?= $menu === 'notifikasi' ? 'active' : '' ?>">
                            🔔 Notifikasi
                            <?php if ($unread > 0): ?>
                                <span class="badge-notif"><?= $unread ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- Kanan: User Info & Logout -->
            <div class="navbar-right">
                <a href="?menu=profil" class="user-info">
                    <i class="fas <?= $user_type === 'petani' ? 'fa-user' : 'fa-building' ?>"></i>
                    <?= htmlspecialchars($nama) ?>
                </a>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <!-- =========================================================
         CONTENT
    ========================================================== -->

    <div class="container my-4">
        <?php
        if ($user_type === 'petani' && $menu === 'dashboard') {
            require 'dashboard_petani.php';
        } else {
            $file = match ([$user_type, $menu]) {
                ['petani', 'dashboard'] => 'dashboard_petani.php',
                ['petani', 'pesanan_masuk'] => 'pesanan_masuk.php',
                ['petani', 'stok'] => 'kelola_stok.php',
                ['petani', 'profil'] => 'profil_petani.php',
                ['petani', 'notifikasi'] => 'notif.php',
                ['mitra', 'produk'] => 'lihat_produk.php',
                ['mitra', 'checkout'] => 'checkout.php',
                ['mitra', 'pemesanan'] => 'pemesanan.php',
                ['mitra', 'detail_pesanan'] => 'detail_pesanan.php',
                ['mitra', 'notifikasi'] => 'notifikasi.php',
                ['mitra', 'profil'] => 'profil_mitra.php',
                default => ''
            };
            $file && file_exists($file) ? require $file : print('<div class="alert alert-danger">Halaman tidak ditemukan.</div>');
        }
        ?>
    </div>

    <!-- =========================================================
         AUTO REFRESH NOTIF
    ========================================================== -->

    <script>
        setInterval(async () => {
            const r = await fetch('api/unread_count.php');
            const data = await r.json();
            const count = data.count;
            const link = document.querySelector('.notif-wrapper');
            if (!link) return;
            let badge = link.querySelector('.badge-notif');
            if (count > 0) {
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'badge-notif';
                    link.appendChild(badge);
                }
                badge.textContent = count;
            } else {
                if (badge) badge.remove();
            }
        }, 30000);
    </script>
</body>

</html>
<?php ob_end_flush(); ?>