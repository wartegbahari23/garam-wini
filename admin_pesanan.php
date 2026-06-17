<?php
session_start();
require_once 'Koneksi/db.php';

if (!isset($_SESSION['admin_logged_in']) || !isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$status_filter = $_GET['status'] ?? 'semua';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$where = "";
if ($status_filter != 'semua') {
    $where .= " AND p.status='$status_filter'";
}
if (!empty($search)) {
    $where .= " AND (p.nama_pemesan LIKE '%$search%' OR m.nama_perusahaan LIKE '%$search%' OR pt.nama LIKE '%$search%' OR pr.jenis_garam LIKE '%$search%')";
}

$pesanan = mysqli_query($conn, "SELECT p.*, pt.nama as petani, m.nama_perusahaan as mitra, pr.jenis_garam, s.harga_per_kg 
    FROM pesanan p 
    JOIN stok s ON p.id_stok = s.id_stok 
    JOIN petani pt ON s.id_petani = pt.id_petani 
    JOIN mitra m ON p.id_mitra = m.id_mitra 
    JOIN produk pr ON s.id_produk = pr.id_produk 
    WHERE 1=1 $where 
    ORDER BY p.tanggal_pesan DESC");

include 'navbar_admin.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Monitoring Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        * {
            font-style: italic;
        }

        body {
            background: linear-gradient(135deg, #0a0e1a 0%, #1a2a4a 50%, #0f1a30 100%);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .card-admin {
            background: linear-gradient(145deg, rgba(15, 30, 60, 0.95), rgba(10, 20, 45, 0.95));
            border: 1px solid rgba(79, 124, 255, 0.15);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        }

        .card-admin h3 {
            color: #4f7cff;
            font-weight: bold;
            font-size: 24px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(79, 124, 255, 0.15);
        }

        .card-admin h3 i {
            color: #ffc107;
            margin-right: 10px;
        }

        /* Filter Buttons */
        .filter-group {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 15px 0 20px 0;
        }

        .filter-btn {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s;
            border: 1px solid rgba(79, 124, 255, 0.2);
            background: rgba(255, 255, 255, 0.05);
            color: #8fa3d1;
        }

        .filter-btn:hover {
            background: rgba(79, 124, 255, 0.15);
            color: white;
            transform: translateY(-2px);
        }

        .filter-btn.active {
            background: #4f7cff;
            color: white;
            border-color: #4f7cff;
        }

        /* Search Box */
        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-box input {
            flex: 1;
            padding: 10px 16px;
            border-radius: 12px;
            border: 1px solid rgba(79, 124, 255, 0.2);
            background: rgba(255, 255, 255, 0.05);
            color: white;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        .search-box input:focus {
            border-color: #4f7cff;
            background: rgba(255, 255, 255, 0.08);
        }

        .search-box input::placeholder {
            color: #5a6f8a;
        }

        .search-box button {
            padding: 10px 24px;
            border-radius: 12px;
            border: none;
            background: #4f7cff;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .search-box button:hover {
            background: #2E6BC5;
        }

        .search-box .btn-reset {
            padding: 10px 20px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
            color: #8fa3d1;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
        }

        .search-box .btn-reset:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        /* Table */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead th {
            color: #ffc107;
            padding: 14px 12px;
            text-align: left;
            border-bottom: 2px solid rgba(79, 124, 255, 0.2);
            font-weight: 600;
            font-size: 13px;
            white-space: nowrap;
        }

        table tbody td {
            padding: 12px;
            color: #e0e6ed;
            border-bottom: 1px solid rgba(79, 124, 255, 0.08);
            font-size: 13px;
            vertical-align: middle;
        }

        table tbody tr:hover td {
            background: rgba(79, 124, 255, 0.05);
        }

        /* Badge Status */
        .badge-status {
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-menunggu {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .badge-disetujui {
            background: rgba(13, 202, 240, 0.2);
            color: #0dcaf0;
            border: 1px solid rgba(13, 202, 240, 0.3);
        }

        .badge-diproses {
            background: rgba(79, 124, 255, 0.2);
            color: #4f7cff;
            border: 1px solid rgba(79, 124, 255, 0.3);
        }

        .badge-dikirim {
            background: rgba(79, 124, 255, 0.2);
            color: #4f7cff;
            border: 1px solid rgba(79, 124, 255, 0.3);
        }

        .badge-selesai {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .badge-ditolak {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #8fa3d1;
        }

        .empty-state i {
            font-size: 48px;
            color: rgba(79, 124, 255, 0.3);
            margin-bottom: 15px;
            display: block;
        }

        .total-pesanan {
            color: #8fa3d1;
            font-size: 14px;
        }

        .total-pesanan span {
            color: #ffc107;
            font-weight: bold;
        }

        .text-muted-admin {
            color: #5a6f8a;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .card-admin {
                padding: 15px;
            }

            table thead th,
            table tbody td {
                padding: 8px 6px;
                font-size: 11px;
            }

            .filter-group {
                gap: 5px;
            }

            .filter-btn {
                padding: 4px 10px;
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card-admin">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h3><i class="fas fa-eye"></i> Monitoring Pesanan</h3>
                <span class="total-pesanan">
                    <i class="fas fa-box"></i> Total: <span><?= mysqli_num_rows($pesanan) ?></span> Pesanan
                </span>
            </div>

            <!-- Info -->
            <div style="background: rgba(79,124,255,0.05); border-radius: 10px; padding: 10px 15px; margin-bottom: 15px; border-left: 3px solid #4f7cff;">
                <span style="color: #8fa3d1; font-size: 13px;">
                    <i class="fas fa-info-circle"></i> Mode <strong style="color: #4f7cff;">Read-Only</strong> - Admin hanya dapat memantau status pesanan
                </span>
            </div>

            <!-- Filter -->
            <div class="filter-group">
                <a href="?status=semua" class="filter-btn <?= $status_filter == 'semua' ? 'active' : '' ?>">📋 Semua</a>
                <a href="?status=menunggu" class="filter-btn <?= $status_filter == 'menunggu' ? 'active' : '' ?>">⏳ Menunggu</a>
                <a href="?status=disetujui" class="filter-btn <?= $status_filter == 'disetujui' ? 'active' : '' ?>">✅ Disetujui</a>
                <a href="?status=diproses" class="filter-btn <?= $status_filter == 'diproses' ? 'active' : '' ?>">⚙️ Diproses</a>
                <a href="?status=dikirim" class="filter-btn <?= $status_filter == 'dikirim' ? 'active' : '' ?>">📦 Dikirim</a>
                <a href="?status=selesai" class="filter-btn <?= $status_filter == 'selesai' ? 'active' : '' ?>">✅ Selesai</a>
            </div>

            <!-- Search -->
            <form method="GET" class="search-box">
                <input type="hidden" name="status" value="<?= $status_filter ?>">
                <input type="text" name="search" placeholder="🔍 Cari pemesan, petani, mitra, atau jenis garam..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit"><i class="fas fa-search"></i> Cari</button>
                <?php if (!empty($search)): ?>
                    <a href="?status=<?= $status_filter ?>" class="btn-reset"><i class="fas fa-times"></i> Reset</a>
                <?php endif; ?>
            </form>

            <!-- Table -->
            <?php if (mysqli_num_rows($pesanan) > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tgl Pesan</th>
                                <th>Pemesan</th>
                                <th>Petani</th>
                                <th>Mitra</th>
                                <th>Jenis Garam</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($pesanan)):
                                $total = $row['jumlah_kg'] * $row['harga_per_kg'];
                            ?>
                                <tr>
                                    <td><strong>#<?= $row['id_pesanan'] ?></strong></td>
                                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal_pesan'])) ?></td>
                                    <td><?= htmlspecialchars($row['nama_pemesan']) ?></td>
                                    <td><?= htmlspecialchars($row['petani']) ?></td>
                                    <td><?= htmlspecialchars($row['mitra']) ?></td>
                                    <td><?= htmlspecialchars($row['jenis_garam']) ?></td>
                                    <td><?= number_format($row['jumlah_kg'], 0, ',', '.') ?> kg</td>
                                    <td><strong style="color: #ffc107;">Rp <?= number_format($total, 0, ',', '.') ?></strong></td>
                                    <td>
                                        <span class="badge-status badge-<?= $row['status'] ?>">
                                            <?php
                                            $icon = '';
                                            if ($row['status'] == 'menunggu') $icon = '⏳';
                                            elseif ($row['status'] == 'disetujui') $icon = '✅';
                                            elseif ($row['status'] == 'diproses') $icon = '⚙️';
                                            elseif ($row['status'] == 'dikirim') $icon = '📦';
                                            elseif ($row['status'] == 'selesai') $icon = '🎉';
                                            echo $icon . ' ' . strtoupper($row['status']);
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-status" style="
                                        <?php
                                        if ($row['status_pembayaran'] == 'lunas') {
                                            echo 'background: rgba(40,167,69,0.2); color:#28a745; border:1px solid rgba(40,167,69,0.3);';
                                        } elseif ($row['status_pembayaran'] == 'menunggu_verifikasi') {
                                            echo 'background: rgba(255,193,7,0.2); color:#ffc107; border:1px solid rgba(255,193,7,0.3);';
                                        } else {
                                            echo 'background: rgba(220,53,69,0.2); color:#dc3545; border:1px solid rgba(220,53,69,0.3);';
                                        }
                                        ?>
                                    ">
                                            <?= strtoupper($row['status_pembayaran']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h4 style="color: white;">Tidak ada pesanan</h4>
                    <p>Belum ada pesanan yang masuk atau tidak ada yang sesuai filter.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>