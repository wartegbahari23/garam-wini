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
    mysqli_query($conn, "UPDATE mitra SET is_verified=1 WHERE id_mitra=$id");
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
                text: 'Mitra berhasil diverifikasi!',
                confirmButtonColor: '#28a745',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 1500,
                showConfirmButton: true
            }).then(() => {
                window.location.href = 'admin_mitra.php';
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
    mysqli_query($conn, "UPDATE mitra SET is_verified=0 WHERE id_mitra=$id");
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
                text: 'Verifikasi mitra telah dibatalkan.',
                confirmButtonColor: '#ffc107',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 1500,
                showConfirmButton: true
            }).then(() => {
                window.location.href = 'admin_mitra.php';
            });
        </script>
    </body>

    </html>
<?php
    exit;
}

// ==================== PROSES TAMBAH MITRA ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $nama_perusahaan = $_POST['nama_perusahaan'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama_pemilik = $_POST['nama_pemilik'];

    $sql = "INSERT INTO mitra (nama_perusahaan, alamat, no_hp, email, username, password, nama_pemilik, is_verified, tanggal_kerja_sama) 
            VALUES ('$nama_perusahaan', '$alamat', '$no_hp', '$email', '$username', '$password', '$nama_pemilik', 1, CURDATE())";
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
                text: 'Mitra berhasil ditambahkan!',
                confirmButtonColor: '#28a745',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 1500,
                showConfirmButton: true
            }).then(() => {
                window.location.href = 'admin_mitra.php';
            });
        </script>
    </body>

    </html>
<?php
    exit;
}

// ==================== PROSES EDIT MITRA ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_perusahaan = $_POST['nama_perusahaan'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $nama_pemilik = $_POST['nama_pemilik'];

    $sql = "UPDATE mitra SET nama_perusahaan='$nama_perusahaan', alamat='$alamat', no_hp='$no_hp', email='$email', username='$username', 
            nama_pemilik='$nama_pemilik' WHERE id_mitra=$id";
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
                text: 'Data mitra berhasil diupdate!',
                confirmButtonColor: '#28a745',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 1500,
                showConfirmButton: true
            }).then(() => {
                window.location.href = 'admin_mitra.php';
            });
        </script>
    </body>

    </html>
<?php
    exit;
}

// ==================== PROSES RESET PASSWORD ====================
if (isset($_GET['reset'])) {
    $id = $_GET['reset'];
    $new_password = password_hash('mitra123', PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE mitra SET password='$new_password' WHERE id_mitra=$id");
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
                html: 'Password baru: <strong style="color:#ffc107;">mitra123</strong>',
                confirmButtonColor: '#4f7cff',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 1500,
                showConfirmButton: true
            }).then(() => {
                window.location.href = 'admin_mitra.php';
            });
        </script>
    </body>

    </html>
    <?php
    exit;
}

// ==================== PROSES HAPUS MITRA ====================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $cek_pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan WHERE id_mitra=$id"))['total'];
    if ($cek_pesanan > 0) {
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
                    text: 'Mitra ini masih memiliki <?= $cek_pesanan ?> pesanan! Hapus pesanan terlebih dahulu.',
                    confirmButtonColor: '#dc3545',
                    background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                    color: 'white'
                }).then(() => {
                    window.location.href = 'admin_mitra.php';
                });
            </script>
        </body>

        </html>
    <?php
        exit;
    } else {
        mysqli_query($conn, "DELETE FROM mitra WHERE id_mitra=$id");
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
                    text: 'Mitra berhasil dihapus!',
                    confirmButtonColor: '#28a745',
                    background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                    color: 'white',
                    timer: 1500,
                    showConfirmButton: true
                }).then(() => {
                    window.location.href = 'admin_mitra.php';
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
    $mitra = mysqli_query($conn, "SELECT * FROM mitra WHERE nama_perusahaan LIKE '%$search%' OR username LIKE '%$search%' OR email LIKE '%$search%' OR nama_pemilik LIKE '%$search%' ORDER BY id_mitra DESC");
} else {
    $mitra = mysqli_query($conn, "SELECT * FROM mitra ORDER BY id_mitra DESC");
}

// ==================== DETAIL MITRA ====================
if (isset($_GET['detail'])) {
    $id = $_GET['detail'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mitra WHERE id_mitra=$id"));
    if (!$row) {
        header("Location: admin_mitra.php");
        exit;
    }
    include 'navbar_admin.php';
    ?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>Detail Mitra</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <style>
            body {
                background: linear-gradient(135deg, #0a0e1a 0%, #1a2a4a 50%, #0f1a30 100%) !important;
                color: white !important;
                font-family: 'Segoe UI', sans-serif;
                padding: 20px;
            }

            .card-detail {
                background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95)) !important;
                border: 1px solid rgba(70, 120, 255, 0.3) !important;
                border-radius: 20px;
                padding: 30px;
                max-width: 800px;
                margin: 30px auto;
            }

            .text-warning {
                color: #ffc107 !important;
            }

            .btn-back {
                background: #6c757d;
                color: white;
                padding: 10px 25px;
                border-radius: 10px;
                text-decoration: none;
            }

            .btn-back:hover {
                background: #5a6268;
                color: white;
            }
        </style>
    </head>

    <body>
        <div class="card-detail">
            <h3><i class="fas fa-building"></i> Detail Mitra</h3>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <div><strong class="text-warning">ID Mitra:</strong> <?= $row['id_mitra'] ?></div>
                    <div><strong class="text-warning">Perusahaan:</strong> <?= htmlspecialchars($row['nama_perusahaan']) ?></div>
                    <div><strong class="text-warning">Pemilik:</strong> <?= htmlspecialchars($row['nama_pemilik'] ?? '-') ?></div>
                    <div><strong class="text-warning">Username:</strong> <?= $row['username'] ?></div>
                    <div><strong class="text-warning">No HP:</strong> <?= $row['no_hp'] ?></div>
                    <div><strong class="text-warning">Email:</strong> <?= $row['email'] ?></div>
                </div>
                <div class="col-md-6">
                    <div><strong class="text-warning">Alamat:</strong> <?= nl2br(htmlspecialchars($row['alamat'])) ?></div>
                    <div><strong class="text-warning">Tanggal Kerja Sama:</strong> <?= date('d-m-Y', strtotime($row['tanggal_kerja_sama'])) ?></div>
                    <div><strong class="text-warning">Status:</strong> <?= $row['is_verified'] == 1 ? '✅ Terverifikasi' : '⏳ Menunggu' ?></div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="admin_mitra.php" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </div>
    </body>

    </html>
<?php
    exit;
}

// ==================== EDIT MITRA ====================
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mitra WHERE id_mitra=$id"));
    if (!$row) {
        header("Location: admin_mitra.php");
        exit;
    }
    include 'navbar_admin.php';
?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>Edit Mitra</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <style>
            body {
                background: linear-gradient(135deg, #0a0e1a 0%, #1a2a4a 50%, #0f1a30 100%) !important;
                color: white !important;
                font-family: 'Segoe UI', sans-serif;
                padding: 20px;
            }

            .card-edit {
                background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95)) !important;
                border: 1px solid rgba(70, 120, 255, 0.3) !important;
                border-radius: 20px;
                padding: 30px;
                max-width: 800px;
                margin: 30px auto;
            }

            .text-warning {
                color: #ffc107 !important;
            }

            .form-control {
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(70, 120, 255, 0.3);
                color: white;
                border-radius: 10px;
            }

            .form-control:focus {
                background: rgba(255, 255, 255, 0.2);
                border-color: #ffc107;
                color: white;
            }

            .btn-back {
                background: #6c757d;
                color: white;
                padding: 10px 25px;
                border-radius: 10px;
                text-decoration: none;
                border: none;
            }

            .btn-back:hover {
                background: #5a6268;
                color: white;
            }

            .btn-simpan {
                background: #ffc107;
                color: #333;
                padding: 10px 25px;
                border-radius: 10px;
                border: none;
                font-weight: bold;
            }

            .btn-simpan:hover {
                background: #e0a800;
                color: #333;
            }
        </style>
    </head>

    <body>
        <div class="card-edit">
            <h3><i class="fas fa-edit"></i> Edit Mitra</h3>
            <hr>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $row['id_mitra'] ?>">
                <div class="mb-3"><label>Nama Perusahaan</label><input type="text" name="nama_perusahaan" class="form-control" value="<?= htmlspecialchars($row['nama_perusahaan']) ?>" required></div>
                <div class="mb-3"><label>Nama Pemilik</label><input type="text" name="nama_pemilik" class="form-control" value="<?= htmlspecialchars($row['nama_pemilik']) ?>"></div>
                <div class="mb-3"><label>Alamat</label><textarea name="alamat" class="form-control"><?= $row['alamat'] ?></textarea></div>
                <div class="mb-3"><label>No HP</label><input type="text" name="no_hp" class="form-control" value="<?= $row['no_hp'] ?>" required></div>
                <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="<?= $row['email'] ?>" required></div>
                <div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" value="<?= $row['username'] ?>" required></div>
                <div class="text-center mt-4">
                    <a href="admin_mitra.php" class="btn-back"><i class="fas fa-arrow-left"></i> Batal</a>
                    <button type="submit" name="update" class="btn-simpan"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </body>

    </html>
<?php
    exit;
}

include 'navbar_admin.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Kelola Mitra - Admin</title>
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
            color: white !important;
            transition: 0.3s;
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
            border-bottom: 1px solid rgba(70, 120, 255, 0.3);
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

        .action-buttons {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .action-buttons a {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 12px;
            text-decoration: none;
            margin: 2px;
            cursor: pointer !important;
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

        .btn-close-white {
            filter: invert(1);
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
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= mysqli_num_rows($mitra) ?></div>
                <div class="stat-label">Total Mitra</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mitra WHERE is_verified=0"))['total'] ?? 0 ?></div>
                <div class="stat-label">Menunggu Verifikasi</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan"))['total'] ?? 0 ?></div>
                <div class="stat-label">Total Pesanan</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">Rp <?= number_format(mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(p.jumlah_kg * s.harga_per_kg) as total FROM pesanan p JOIN stok s ON p.id_stok = s.id_stok WHERE p.status='selesai'"))['total'] ?? 0, 0, ',', '.') ?></div>
                <div class="stat-label">Total Belanja Mitra</div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-building"></i> Daftar Mitra</h3>
                <div class="d-flex gap-2">
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="search" class="search-input" placeholder="🔍 Cari perusahaan, pemilik, email..." value="<?= htmlspecialchars($search) ?>">
                        <button type="submit" class="btn-add" style="background: #4f7cff;"><i class="fas fa-search"></i></button>
                        <?php if ($search): ?>
                            <a href="admin_mitra.php" class="btn-add" style="background: #6c757d;"><i class="fas fa-times"></i></a>
                        <?php endif; ?>
                    </form>
                    <a href="export_admin_pdf.php?type=mitra" class="btn-export" target="_blank">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                    <a href="#tambahModal" class="btn-add" data-bs-toggle="modal"><i class="fas fa-plus"></i> Tambah Mitra</a>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Perusahaan</th>
                            <th>Pemilik</th>
                            <th>No HP</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th>Status Verifikasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($mitra) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($mitra)): ?>
                                <tr>
                                    <td><?= $row['id_mitra'] ?></td>
                                    <td><strong><?= htmlspecialchars($row['nama_perusahaan']) ?></strong><br><small style="color:#8fa3d1;">@<?= $row['username'] ?></small></td>
                                    <td><?= htmlspecialchars($row['nama_pemilik'] ?? '-') ?></td>
                                    <td><?= $row['no_hp'] ?></td>
                                    <td><?= $row['email'] ?></td>
                                    <td><?= $row['username'] ?></td>
                                    <td>
                                        <?php if ($row['is_verified'] == 1): ?>
                                            <span class="badge-verified"><i class="fas fa-check-circle"></i> Terverifikasi</span>
                                        <?php else: ?>
                                            <span class="badge-pending"><i class="fas fa-clock"></i> Menunggu</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="admin_mitra.php?detail=<?= $row['id_mitra'] ?>" class="btn-view"><i class="fas fa-eye"></i></a>
                                            <a href="admin_mitra.php?edit=<?= $row['id_mitra'] ?>" class="btn-edit"><i class="fas fa-edit"></i></a>

                                            <?php if ($row['is_verified'] == 0): ?>
                                                <a href="admin_mitra.php?verif=<?= $row['id_mitra'] ?>" class="btn-verif"><i class="fas fa-check"></i> Verif</a>
                                            <?php else: ?>
                                                <a href="admin_mitra.php?unverif=<?= $row['id_mitra'] ?>" class="btn-unverif"><i class="fas fa-undo"></i> Batal</a>
                                            <?php endif; ?>

                                            <a href="admin_mitra.php?reset=<?= $row['id_mitra'] ?>" class="btn-reset"><i class="fas fa-key"></i></a>
                                            <a href="admin_mitra.php?hapus=<?= $row['id_mitra'] ?>" class="btn-delete"><i class="fas fa-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center" style="color: #8fa3d1;">Belum ada data mitra</td>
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
                    <h5><i class="fas fa-plus-circle"></i> Tambah Mitra Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Nama Perusahaan</label><input type="text" name="nama_perusahaan" class="form-control" required></div>
                            <div class="col-md-6 mb-3"><label>Nama Pemilik</label><input type="text" name="nama_pemilik" class="form-control"></div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>