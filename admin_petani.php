<?php
session_start();
require_once 'Koneksi/db.php';

if (!isset($_SESSION['admin_logged_in']) || !isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

// ==================== PROSES VERIFIKASI ====================
if (isset($_GET['verif'])) {
    $id = $_GET['verif'];
    mysqli_query($conn, "UPDATE petani SET is_verified=1 WHERE id_petani=$id");
?>
    <!DOCTYPE html>
    <html>

    <head>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>

    <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: '✅ Berhasil!',
                text: 'Petani berhasil diverifikasi!',
                confirmButtonColor: '#28a745',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 2000,
                showConfirmButton: true
            }).then(() => {
                window.location.href = 'admin_petani.php';
            });
        </script>
    </body>

    </html>
<?php
    exit;
}

// ==================== PROSES BATAL VERIFIKASI ====================
if (isset($_GET['unverif'])) {
    $id = $_GET['unverif'];
    mysqli_query($conn, "UPDATE petani SET is_verified=0 WHERE id_petani=$id");
?>
    <!DOCTYPE html>
    <html>

    <head>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>

    <body>
        <script>
            Swal.fire({
                icon: 'warning',
                title: '⚠️ Dibatalkan!',
                text: 'Verifikasi petani telah dibatalkan.',
                confirmButtonColor: '#ffc107',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 2000,
                showConfirmButton: true
            }).then(() => {
                window.location.href = 'admin_petani.php';
            });
        </script>
    </body>

    </html>
<?php
    exit;
}

// ==================== PROSES TAMBAH PETANI ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO petani (nama, alamat, no_hp, email, username, password, is_verified, tanggal_daftar) 
            VALUES ('$nama', '$alamat', '$no_hp', '$email', '$username', '$password', 1, CURDATE())";
    mysqli_query($conn, $sql);
?>
    <!DOCTYPE html>
    <html>

    <head>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>

    <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: '✅ Berhasil!',
                text: 'Petani berhasil ditambahkan!',
                confirmButtonColor: '#28a745',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 2000,
                showConfirmButton: true
            }).then(() => {
                window.location.href = 'admin_petani.php';
            });
        </script>
    </body>

    </html>
<?php
    exit;
}

// ==================== PROSES EDIT PETANI ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $username = $_POST['username'];

    $sql = "UPDATE petani SET nama='$nama', alamat='$alamat', no_hp='$no_hp', email='$email', username='$username' 
            WHERE id_petani = $id";
    mysqli_query($conn, $sql);
?>
    <!DOCTYPE html>
    <html>

    <head>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>

    <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: '✅ Berhasil!',
                text: 'Data petani berhasil diupdate!',
                confirmButtonColor: '#28a745',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 2000,
                showConfirmButton: true
            }).then(() => {
                window.location.href = 'admin_petani.php';
            });
        </script>
    </body>

    </html>
<?php
    exit;
}

// ==================== PROSES RESET PASSWORD ====================
if (isset($_GET['reset_password'])) {
    $id = $_GET['reset_password'];
    $new_password = password_hash('petani123', PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE petani SET password='$new_password' WHERE id_petani=$id");
?>
    <!DOCTYPE html>
    <html>

    <head>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>

    <body>
        <script>
            Swal.fire({
                icon: 'info',
                title: '🔑 Reset Password!',
                html: 'Password baru: <strong style="color:#ffc107;">petani123</strong>',
                confirmButtonColor: '#4f7cff',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 2500,
                showConfirmButton: true
            }).then(() => {
                window.location.href = 'admin_petani.php';
            });
        </script>
    </body>

    </html>
    <?php
    exit;
}

// ==================== PROSES HAPUS PETANI ====================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $cek_stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM stok WHERE id_petani=$id"))['total'];
    if ($cek_stok > 0) {
    ?>
        <!DOCTYPE html>
        <html>

        <head>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>

        <body>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: '❌ Gagal!',
                    text: 'Petani masih memiliki <?= $cek_stok ?> stok! Hapus stok terlebih dahulu.',
                    confirmButtonColor: '#dc3545',
                    background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                    color: 'white'
                }).then(() => {
                    window.location.href = 'admin_petani.php';
                });
            </script>
        </body>

        </html>
    <?php
        exit;
    } else {
        mysqli_query($conn, "DELETE FROM petani WHERE id_petani=$id");
    ?>
        <!DOCTYPE html>
        <html>

        <head>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>

        <body>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: '🗑️ Terhapus!',
                    text: 'Petani berhasil dihapus!',
                    confirmButtonColor: '#28a745',
                    background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                    color: 'white',
                    timer: 2000,
                    showConfirmButton: true
                }).then(() => {
                    window.location.href = 'admin_petani.php';
                });
            </script>
        </body>

        </html>
<?php
        exit;
    }
}

// ==================== SEARCH ====================
$search = isset($_GET['search']) ? $_GET['search'] : '';
if ($search) {
    $petani = mysqli_query($conn, "SELECT * FROM petani WHERE nama LIKE '%$search%' OR username LIKE '%$search%' OR email LIKE '%$search%' ORDER BY id_petani DESC");
} else {
    $petani = mysqli_query($conn, "SELECT * FROM petani ORDER BY id_petani DESC");
}

include 'navbar_admin.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Kelola Petani - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            font-style: italic;
        }

        body {
            background: linear-gradient(135deg, #0a0e1a 0%, #1a2a4a 50%, #0f1a30 100%) !important;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            padding: 20px;
            color: white !important;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95)) !important;
            border: 1px solid rgba(70, 120, 255, 0.3) !important;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            color: white !important;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: #ffc107 !important;
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #ffc107 !important;
        }

        .stat-label {
            color: #b7c3e0 !important;
            font-size: 14px;
        }

        .table-container {
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95)) !important;
            border: 1px solid rgba(70, 120, 255, 0.3) !important;
            border-radius: 20px;
            padding: 20px;
            color: white !important;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .table-header h3 {
            color: #ffc107 !important;
            margin: 0;
        }

        .search-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(70, 120, 255, 0.3);
            border-radius: 25px;
            padding: 8px 18px;
            color: white !important;
            width: 250px;
        }

        .search-input::placeholder {
            color: #8fa3d1;
        }

        .search-input:focus {
            outline: none;
            border-color: #ffc107;
        }

        .btn-add {
            background: linear-gradient(135deg, #28a745, #218838);
            border: none;
            padding: 8px 20px;
            border-radius: 25px;
            color: white !important;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            color: white !important;
        }

        .btn-export {
            background: #dc3545;
            border: none;
            padding: 8px 20px;
            border-radius: 25px;
            color: white !important;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-export:hover {
            background: #c82333;
            transform: translateY(-2px);
            color: white !important;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            color: #ffc107 !important;
            padding: 12px;
            border-bottom: 2px solid rgba(70, 120, 255, 0.3);
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid rgba(70, 120, 255, 0.15);
            color: #e0e6ed !important;
        }

        tr:hover {
            background: rgba(70, 120, 255, 0.1);
        }

        .badge-verified {
            background: #28a745;
            color: white !important;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            display: inline-block;
        }

        .badge-pending {
            background: #ffc107;
            color: #333 !important;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            display: inline-block;
        }

        .badge-rejected {
            background: #dc3545;
            color: white !important;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            display: inline-block;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .action-buttons button {
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
            margin: 2px;
            cursor: pointer !important;
            border: none;
            transition: 0.2s;
            pointer-events: auto !important;
        }

        .action-buttons button:hover {
            transform: translateY(-2px);
        }

        .btn-view {
            background: #17a2b8;
            color: white !important;
        }

        .btn-edit {
            background: #ffc107;
            color: #333 !important;
        }

        .btn-delete {
            background: #dc3545;
            color: white !important;
        }

        .btn-reset {
            background: #6c757d;
            color: white !important;
        }

        .btn-verif {
            background: #28a745;
            color: white !important;
        }

        .btn-unverif {
            background: #ffc107;
            color: #333 !important;
        }

        .modal-content {
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.98), rgba(15, 35, 80, 0.98)) !important;
            color: white !important;
            border: 1px solid #ffc107 !important;
            border-radius: 20px;
        }

        .modal-header h5 {
            color: #ffc107 !important;
        }

        .modal-body label {
            color: #b7c3e0 !important;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(70, 120, 255, 0.3);
            color: white !important;
            border-radius: 10px;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #ffc107;
            color: white !important;
        }

        .text-warning {
            color: #ffc107 !important;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white !important;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white !important;
        }

        .btn-warning {
            color: #333 !important;
        }

        .btn-success {
            color: white !important;
        }

        .btn-close-white {
            filter: invert(1);
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .table-header {
                flex-direction: column;
            }

            .search-input {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="container mt-4">
        <!-- STATISTIK -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= mysqli_num_rows($petani) ?></div>
                <div class="stat-label">Total Petani</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM petani WHERE is_verified=0"))['total'] ?? 0 ?></div>
                <div class="stat-label">Menunggu Verifikasi</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM stok"))['total'] ?? 0 ?></div>
                <div class="stat-label">Total Stok</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= number_format(mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah_kg) as total FROM stok"))['total'] ?? 0, 0, ',', '.') ?> kg</div>
                <div class="stat-label">Total KG</div>
            </div>
        </div>

        <!-- TABEL PETANI -->
        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-user-friends"></i> Daftar Petani</h3>
                <div class="d-flex gap-2">
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="search" class="search-input" placeholder="🔍 Cari nama, username, email..." value="<?= htmlspecialchars($search) ?>">
                        <button type="submit" class="btn-add" style="background: #4f7cff;"><i class="fas fa-search"></i></button>
                        <?php if ($search): ?>
                            <a href="admin_petani.php" class="btn-add" style="background: #6c757d; text-decoration: none;"><i class="fas fa-times"></i></a>
                        <?php endif; ?>
                    </form>
                    <a href="export_admin_pdf.php?type=petani" class="btn-export" target="_blank">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                    <button class="btn-add" data-bs-toggle="modal" data-bs-target="#tambahModal"><i class="fas fa-plus"></i> Tambah Petani</button>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>No HP</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th>Status Verifikasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($petani) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($petani)): ?>
                                <tr>
                                    <td><?= $row['id_petani'] ?></td>
                                    <td><strong><?= htmlspecialchars($row['nama']) ?></strong><br><small style="color:#8fa3d1;">@<?= $row['username'] ?></small></td>
                                    <td><?= $row['no_hp'] ?></td>
                                    <td><?= $row['email'] ?></td>
                                    <td><?= $row['username'] ?></td>
                                    <td>
                                        <?php if ($row['is_verified'] == 1): ?>
                                            <span class="badge-verified"><i class="fas fa-check-circle"></i> Terverifikasi</span>
                                        <?php elseif ($row['is_verified'] == 0): ?>
                                            <span class="badge-pending"><i class="fas fa-clock"></i> Menunggu</span>
                                        <?php else: ?>
                                            <span class="badge-rejected"><i class="fas fa-times-circle"></i> Ditolak</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-view" data-bs-toggle="modal" data-bs-target="#detailModal<?= $row['id_petani'] ?>"><i class="fas fa-eye"></i></button>
                                            <button class="btn-edit" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id_petani'] ?>"><i class="fas fa-edit"></i></button>
                                            <?php if ($row['is_verified'] == 0): ?>
                                                <button class="btn-verif" onclick="confirmVerif(<?= $row['id_petani'] ?>, '<?= addslashes($row['nama']) ?>')"><i class="fas fa-check"></i> Verif</button>
                                            <?php elseif ($row['is_verified'] == 1): ?>
                                                <button class="btn-unverif" onclick="confirmUnverif(<?= $row['id_petani'] ?>, '<?= addslashes($row['nama']) ?>')"><i class="fas fa-undo"></i> Batal</button>
                                            <?php endif; ?>
                                            <button class="btn-reset" onclick="confirmReset(<?= $row['id_petani'] ?>, '<?= addslashes($row['nama']) ?>')"><i class="fas fa-key"></i></button>
                                            <button class="btn-delete" onclick="confirmDelete(<?= $row['id_petani'] ?>, '<?= addslashes($row['nama']) ?>')"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- MODAL DETAIL -->
                                <div class="modal fade" id="detailModal<?= $row['id_petani'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5><i class="fas fa-user-circle"></i> Detail Petani</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <?php
                                                $id_det = $row['id_petani'];
                                                $stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml, SUM(jumlah_kg) as kg FROM stok WHERE id_petani=$id_det"));
                                                $pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml, SUM(p.jumlah_kg * s.harga_per_kg) as total FROM pesanan p JOIN stok s ON p.id_stok = s.id_stok WHERE s.id_petani=$id_det AND p.status='selesai'"));
                                                ?>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div><strong class="text-warning">ID:</strong> <?= $row['id_petani'] ?></div>
                                                        <div><strong class="text-warning">Nama:</strong> <?= htmlspecialchars($row['nama']) ?></div>
                                                        <div><strong class="text-warning">Username:</strong> <?= $row['username'] ?></div>
                                                        <div><strong class="text-warning">No HP:</strong> <?= $row['no_hp'] ?></div>
                                                        <div><strong class="text-warning">Email:</strong> <?= $row['email'] ?></div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div><strong class="text-warning">Alamat:</strong> <?= nl2br(htmlspecialchars($row['alamat'])) ?></div>
                                                        <div><strong class="text-warning">Tanggal Daftar:</strong> <?= date('d-m-Y', strtotime($row['tanggal_daftar'])) ?></div>
                                                        <div><strong class="text-warning">Status:</strong> <?= $row['is_verified'] == 1 ? 'Terverifikasi' : ($row['is_verified'] == 0 ? 'Menunggu' : 'Ditolak') ?></div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <h6 class="text-warning">📊 Statistik</h6>
                                                <div class="row text-center">
                                                    <div class="col-md-3">
                                                        <div class="stat-card p-2"><strong><?= $stok['jml'] ?? 0 ?></strong><br><small style="color:#b7c3e0;">Stok</small></div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="stat-card p-2"><strong><?= number_format($stok['kg'] ?? 0, 0, ',', '.') ?> kg</strong><br><small style="color:#b7c3e0;">Total KG</small></div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="stat-card p-2"><strong><?= $pesanan['jml'] ?? 0 ?></strong><br><small style="color:#b7c3e0;">Pesanan</small></div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="stat-card p-2"><strong>Rp <?= number_format($pesanan['total'] ?? 0, 0, ',', '.') ?></strong><br><small style="color:#b7c3e0;">Pendapatan</small></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- MODAL EDIT -->
                                <div class="modal fade" id="editModal<?= $row['id_petani'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5><i class="fas fa-edit"></i> Edit Petani</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST">
                                                <div class="modal-body">
                                                    <input type="hidden" name="id" value="<?= $row['id_petani'] ?>">
                                                    <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required></div>
                                                    <div class="mb-3"><label>Alamat</label><textarea name="alamat" class="form-control"><?= $row['alamat'] ?></textarea></div>
                                                    <div class="mb-3"><label>No HP</label><input type="text" name="no_hp" class="form-control" value="<?= $row['no_hp'] ?>" required></div>
                                                    <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="<?= $row['email'] ?>" required></div>
                                                    <div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" value="<?= $row['username'] ?>" required></div>
                                                </div>
                                                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" name="update" class="btn btn-warning">Simpan</button></div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center" style="color: #8fa3d1;">Belum ada data petani</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5><i class="fas fa-plus-circle"></i> Tambah Petani Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
                            <div class="col-md-6 mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
                            <div class="col-md-6 mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                            <div class="col-md-6 mb-3"><label>No HP</label><input type="text" name="no_hp" class="form-control" required></div>
                            <div class="col-md-6 mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                            <div class="col-12 mb-3"><label>Alamat</label><textarea name="alamat" class="form-control"></textarea></div>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" name="tambah" class="btn btn-success">Simpan</button></div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function confirmVerif(id, nama) {
            Swal.fire({
                title: 'Verifikasi Petani',
                html: 'Yakin ingin memverifikasi petani <strong style="color:#ffc107;">' + nama + '</strong>?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '✅ Ya, Verifikasi!',
                cancelButtonText: '❌ Batal',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'admin_petani.php?verif=' + id;
                }
            });
        }

        function confirmUnverif(id, nama) {
            Swal.fire({
                title: 'Batalkan Verifikasi',
                html: 'Yakin ingin membatalkan verifikasi petani <strong style="color:#ffc107;">' + nama + '</strong>?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '⚠️ Ya, Batalkan!',
                cancelButtonText: '❌ Batal',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'admin_petani.php?unverif=' + id;
                }
            });
        }

        function confirmReset(id, nama) {
            Swal.fire({
                title: 'Reset Password',
                html: 'Reset password petani <strong style="color:#ffc107;">' + nama + '</strong> menjadi <strong style="color:#ffc107;">petani123</strong>?',
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#4f7cff',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '🔑 Ya, Reset!',
                cancelButtonText: '❌ Batal',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'admin_petani.php?reset_password=' + id;
                }
            });
        }

        function confirmDelete(id, nama) {
            Swal.fire({
                title: 'Hapus Petani',
                html: 'Yakin ingin menghapus petani <strong style="color:#ffc107;">' + nama + '</strong>?',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '🗑️ Ya, Hapus!',
                cancelButtonText: '❌ Batal',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'admin_petani.php?hapus=' + id;
                }
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>