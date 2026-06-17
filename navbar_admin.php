<?php
if (!isset($_SESSION['admin_logged_in']) || !isset($_SESSION['admin_id'])) {
    return;
}
$unread_admin = 0;
?>

<style>
    * {
        font-style: italic;
    }

    /* NAVBAR STICKY - PASTIKAN INI */
    .navbar-modern {
        background: linear-gradient(135deg, #0a0e1a 0%, #1a2a4a 50%, #0f1a30 100%) !important;
        padding: 0;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        position: sticky !important;
        top: 0 !important;
        z-index: 1000 !important;
        border-bottom: 1px solid rgba(79, 124, 255, 0.15);
        width: 100% !important;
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
        font-style: italic;
    }

    .navbar-brand span {
        color: #ffc107 !important;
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
        color: #b7c3e0 !important;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
        border-bottom: 3px solid transparent;
        font-style: italic;
        pointer-events: auto !important;
        cursor: pointer !important;
        z-index: 999 !important;
        position: relative !important;
    }

    .navbar-menu li a:hover {
        color: #ffc107 !important;
        border-bottom-color: #ffc107;
    }

    .navbar-menu li a.active {
        color: #ffc107 !important;
        border-bottom-color: #ffc107;
    }

    .navbar-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .user-info {
        background: rgba(255, 193, 7, 0.15);
        padding: 8px 15px;
        border-radius: 25px;
        color: #ffc107 !important;
        font-size: 14px;
        text-decoration: none;
        transition: 0.3s;
        border: 1px solid rgba(255, 193, 7, 0.15);
        pointer-events: auto !important;
        cursor: pointer !important;
    }

    .user-info:hover {
        background: rgba(255, 193, 7, 0.3);
        transform: translateY(-2px);
        color: #ffc107 !important;
    }

    .logout-btn {
        background: rgba(220, 53, 69, 0.15);
        color: #ff6b6b !important;
        padding: 8px 18px;
        border-radius: 25px;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
        border: 1px solid rgba(220, 53, 69, 0.15);
        font-style: italic;
        pointer-events: auto !important;
        cursor: pointer !important;
    }

    .logout-btn:hover {
        background: #dc3545;
        color: white !important;
    }

    /* ============================================================
       PERBAIKAN UNTUK SEMUA TOMBOL - PASTIKAN BISA DIKLIK
       ============================================================ */
    .action-buttons a,
    .action-buttons button,
    .btn-action,
    .btn-add,
    button[data-bs-toggle="modal"],
    a[data-bs-toggle="modal"],
    .btn-view,
    .btn-edit,
    .btn-delete,
    .btn-reset,
    .btn-verif,
    .btn-unverif {
        pointer-events: auto !important;
        cursor: pointer !important;
        z-index: 9999 !important;
        position: relative !important;
    }

    /* ============================================================
       BACKGROUND BIRU GELAP UNTUK SEMUA HALAMAN ADMIN
       ============================================================ */
    body {
        background: linear-gradient(135deg, #0a0e1a 0%, #1a2a4a 50%, #0f1a30 100%) !important;
        font-family: 'Segoe UI', sans-serif;
        min-height: 100vh;
        margin: 0;
        padding-top: 0 !important;
        color: white !important;
    }

    .container {
        max-width: 1200px;
        margin: 30px auto;
        padding: 0 20px;
    }

    .card-admin {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95)) !important;
        border: 1px solid rgba(70, 120, 255, 0.3) !important;
        border-radius: 25px;
        padding: 25px;
        color: white !important;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        margin-bottom: 25px;
    }

    .card-admin h3,
    .card-admin h4,
    .card-admin p,
    .card-admin label,
    .card-admin td,
    .card-admin th {
        color: white !important;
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
            font-size: 13px;
        }

        .container {
            padding: 0 15px;
        }

        .card-admin {
            padding: 15px;
        }

        .navbar-right {
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 8px;
        }
    }
</style>

<nav class="navbar-modern">
    <div class="navbar-container">
        <a href="admin_dashboard.php" class="navbar-brand">
            🌊 <span>Admin</span> Garam
        </a>
        <ul class="navbar-menu">
            <li><a href="admin_dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : '' ?>">📊 Dashboard</a></li>
            <li><a href="admin_petani.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_petani.php' ? 'active' : '' ?>">👨‍🌾 Petani</a></li>
            <li><a href="admin_mitra.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_mitra.php' ? 'active' : '' ?>">🏢 Mitra</a></li>
            <li><a href="admin_produk.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_produk.php' ? 'active' : '' ?>">🧂 Produk</a></li>
            <li><a href="admin_pesanan.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_pesanan.php' ? 'active' : '' ?>">📦 Pesanan</a></li>
        </ul>
        <div class="navbar-right">
            <a href="admin_dashboard.php" class="user-info">
                <i class="fas fa-user-shield"></i> <?= $_SESSION['admin_nama'] ?? 'Admin' ?>
            </a>
            <a href="logout_admin.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>