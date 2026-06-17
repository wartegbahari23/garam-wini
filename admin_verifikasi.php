<?php
session_start();
require_once 'Koneksi/db.php';

if (!isset($_SESSION['admin_logged_in']) || !isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

// Proses Verifikasi Petani
if (isset($_GET['verif_petani'])) {
    $id = $_GET['verif_petani'];
    mysqli_query($conn, "UPDATE petani SET is_verified=1, verified_at=NOW() WHERE id_petani=$id");
    echo "<script>alert('✅ Petani berhasil diverifikasi!'); window.location='admin_verifikasi.php';</script>";
}

// Proses Tolak Petani
if (isset($_POST['tolak_petani'])) {
    $id = $_POST['id'];
    $alasan = $_POST['alasan'];
    mysqli_query($conn, "UPDATE petani SET is_verified=2, alasan_penolakan='$alasan' WHERE id_petani=$id");
    echo "<script>alert('❌ Petani ditolak!'); window.location='admin_verifikasi.php';</script>";
}

// Proses Verifikasi Mitra
if (isset($_GET['verif_mitra'])) {
    $id = $_GET['verif_mitra'];
    mysqli_query($conn, "UPDATE mitra SET is_verified=1, verified_at=NOW() WHERE id_mitra=$id");
    echo "<script>alert('✅ Mitra berhasil diverifikasi!'); window.location='admin_verifikasi.php';</script>";
}

// Proses Tolak Mitra
if (isset($_POST['tolak_mitra'])) {
    $id = $_POST['id'];
    $alasan = $_POST['alasan'];
    mysqli_query($conn, "UPDATE mitra SET is_verified=2, alasan_penolakan='$alasan' WHERE id_mitra=$id");
    echo "<script>alert('❌ Mitra ditolak!'); window.location='admin_verifikasi.php';</script>";
}

// Ambil petani belum diverifikasi
$petani_belum = mysqli_query($conn, "SELECT * FROM petani WHERE is_verified=0 ORDER BY tanggal_daftar DESC");
// Ambil mitra belum diverifikasi
$mitra_belum = mysqli_query($conn, "SELECT * FROM mitra WHERE is_verified=0 ORDER BY tanggal_kerja_sama DESC");

// Ambil petani ditolak
$petani_ditolak = mysqli_query($conn, "SELECT * FROM petani WHERE is_verified=2 ORDER BY tanggal_daftar DESC");
// Ambil mitra ditolak
$mitra_ditolak = mysqli_query($conn, "SELECT * FROM mitra WHERE is_verified=2 ORDER BY tanggal_kerja_sama DESC");

include 'navbar_admin.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Verifikasi Akun - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .card-verif {
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
            border: 1px solid rgba(70, 120, 255, 0.3);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
            color: white;
        }

        .status-warning {
            background: #ffc107;
            color: #333;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .status-danger {
            background: #dc3545;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .btn-verif {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 10px;
        }

        .btn-tolak {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 10px;
        }

        .detail-item {
            padding: 5px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body>

    <div class="container mt-4">
        <h2 class="text-warning mb-4"><i class="fas fa-check-circle"></i> Verifikasi Akun</h2>

        <!-- PETANI BELUM DIVERIFIKASI -->
        <div class="card-verif">
            <h4><i class="fas fa-user-friends"></i> Petani Menunggu Verifikasi</h4>
            <?php if (mysqli_num_rows($petani_belum) > 0): ?>
                <div class="table-responsive">
                    <table class="table text-white">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>No HP</th>
                                <th>Email</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($petani_belum)): ?>
                                <tr>
                                    <td><?= $row['id_petani'] ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= $row['username'] ?></td>
                                    <td><?= $row['no_hp'] ?></td>
                                    <td><?= $row['email'] ?></td>
                                    <td><?= date('d-m-Y', strtotime($row['tanggal_daftar'])) ?></td>
                                    <td>
                                        <button class="btn-verif btn-sm" onclick="verifikasi('petani', <?= $row['id_petani'] ?>, '<?= addslashes($row['nama']) ?>')"><i class="fas fa-check"></i> Verifikasi</button>
                                        <button class="btn-tolak btn-sm" data-bs-toggle="modal" data-bs-target="#tolakPetaniModal<?= $row['id_petani'] ?>"><i class="fas fa-times"></i> Tolak</button>
                                    </td>
                                </tr>

                                <!-- Modal Tolak Petani -->
                                <div class="modal fade" id="tolakPetaniModal<?= $row['id_petani'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5>Tolak Petani</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST">
                                                <div class="modal-body">
                                                    <input type="hidden" name="id" value="<?= $row['id_petani'] ?>">
                                                    <p>Yakin menolak petani <strong><?= htmlspecialchars($row['nama']) ?></strong>?</p>
                                                    <label>Alasan Penolakan:</label>
                                                    <textarea name="alasan" class="form-control" required placeholder="Masukkan alasan penolakan..."></textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" name="tolak_petani" class="btn btn-danger">Tolak</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-success">✅ Semua petani sudah diverifikasi</p>
            <?php endif; ?>
        </div>

        <!-- MITRA BELUM DIVERIFIKASI -->
        <div class="card-verif">
            <h4><i class="fas fa-building"></i> Mitra Menunggu Verifikasi</h4>
            <?php if (mysqli_num_rows($mitra_belum) > 0): ?>
                <div class="table-responsive">
                    <table class="table text-white">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Perusahaan</th>
                                <th>Pemilik</th>
                                <th>Username</th>
                                <th>No HP</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($mitra_belum)): ?>
                                <tr>
                                    <td><?= $row['id_mitra'] ?></td>
                                    <td><?= htmlspecialchars($row['nama_perusahaan']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_pemilik']) ?></td>
                                    <td><?= $row['username'] ?></td>
                                    <td><?= $row['no_hp'] ?></td>
                                    <td><?= date('d-m-Y', strtotime($row['tanggal_kerja_sama'])) ?></td>
                                    <td>
                                        <button class="btn-verif btn-sm" onclick="verifikasi('mitra', <?= $row['id_mitra'] ?>, '<?= addslashes($row['nama_perusahaan']) ?>')"><i class="fas fa-check"></i> Verifikasi</button>
                                        <button class="btn-tolak btn-sm" data-bs-toggle="modal" data-bs-target="#tolakMitraModal<?= $row['id_mitra'] ?>"><i class="fas fa-times"></i> Tolak</button>
                                    </td>
                                </tr>

                                <!-- Modal Tolak Mitra -->
                                <div class="modal fade" id="tolakMitraModal<?= $row['id_mitra'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5>Tolak Mitra</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST">
                                                <div class="modal-body">
                                                    <input type="hidden" name="id" value="<?= $row['id_mitra'] ?>">
                                                    <p>Yakin menolak mitra <strong><?= htmlspecialchars($row['nama_perusahaan']) ?></strong>?</p>
                                                    <label>Alasan Penolakan:</label>
                                                    <textarea name="alasan" class="form-control" required placeholder="Masukkan alasan penolakan..."></textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" name="tolak_mitra" class="btn btn-danger">Tolak</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-success">✅ Semua mitra sudah diverifikasi</p>
            <?php endif; ?>
        </div>

        <!-- PETANI DITOLAK -->
        <?php if (mysqli_num_rows($petani_ditolak) > 0): ?>
            <div class="card-verif">
                <h4><i class="fas fa-times-circle text-danger"></i> Petani Ditolak</h4>
                <div class="table-responsive">
                    <table class="table text-white">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Alasan Penolakan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($petani_ditolak)): ?>
                                <tr>
                                    <td><?= $row['id_petani'] ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= $row['username'] ?></td>
                                    <td><?= htmlspecialchars($row['alasan_penolakan']) ?></td>
                                    <td><a href="?verif_petani=<?= $row['id_petani'] ?>" class="btn-verif btn-sm" onclick="return confirm('Verifikasi ulang petani ini?')"><i class="fas fa-undo"></i> Verifikasi Ulang</a></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- MITRA DITOLAK -->
        <?php if (mysqli_num_rows($mitra_ditolak) > 0): ?>
            <div class="card-verif">
                <h4><i class="fas fa-times-circle text-danger"></i> Mitra Ditolak</h4>
                <div class="table-responsive">
                    <table class="table text-white">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Perusahaan</th>
                                <th>Username</th>
                                <th>Alasan Penolakan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($mitra_ditolak)): ?>
                                <tr>
                                    <td><?= $row['id_mitra'] ?></td>
                                    <td><?= htmlspecialchars($row['nama_perusahaan']) ?></td>
                                    <td><?= $row['username'] ?></td>
                                    <td><?= htmlspecialchars($row['alasan_penolakan']) ?></td>
                                    <td><a href="?verif_mitra=<?= $row['id_mitra'] ?>" class="btn-verif btn-sm" onclick="return confirm('Verifikasi ulang mitra ini?')"><i class="fas fa-undo"></i> Verifikasi Ulang</a></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function verifikasi(role, id, nama) {
            if (confirm(`Verifikasi ${role} "${nama}"?`)) {
                window.location.href = `?verif_${role}=${id}`;
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>