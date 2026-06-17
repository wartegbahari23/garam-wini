<?php
require_once 'Koneksi/db.php';

$id_petani = $_SESSION['user_id'];

$jmlNotif = query(
    "SELECT COUNT(*) AS total
     FROM notifikasi
     WHERE id_user=?
     AND role='petani'
     AND status_baca=0",
    "i",
    [$id_petani]
);

$totalNotif = $jmlNotif[0]['total'];

/* =========================================================
   PROFIL PETANI
========================================================= */

$stmt = $conn->prepare("
    SELECT nama, lat, lng
    FROM petani
    WHERE id_petani=?
");

$stmt->bind_param("i", $id_petani);
$stmt->execute();
$profil = $stmt->get_result()->fetch_assoc();

if (!$profil) {
    $profil = [
        'nama' => 'Petani',
        'lat' => -9.178333,
        'lng' => 124.492222
    ];
}

$lat = $profil['lat'];
$lng = $profil['lng'];

/* =========================================================
   GRAFIK PENJUALAN
========================================================= */

$stmtGrafik = $conn->prepare("
    SELECT
        DATE_FORMAT(ps.tanggal_pesan, '%d/%m') AS periode,
        p.jenis_garam,
        SUM(ps.jumlah_kg) AS total_kg
    FROM pesanan ps
    JOIN stok s ON ps.id_stok = s.id_stok
    JOIN produk p ON s.id_produk = p.id_produk
    WHERE s.id_petani = ?
    GROUP BY DATE(ps.tanggal_pesan), p.jenis_garam
    ORDER BY DATE(ps.tanggal_pesan)
");

$stmtGrafik->bind_param("i", $id_petani);
$stmtGrafik->execute();
$query_grafik = $stmtGrafik->get_result();

$labels = [];
$krosok = [];
$halus = [];
$kasar = [];

while ($row = $query_grafik->fetch_assoc()) {
    $hari = $row['periode'];
    if (!in_array($hari, $labels)) {
        $labels[] = $hari;
        $krosok[$hari] = 0;
        $halus[$hari] = 0;
        $kasar[$hari] = 0;
    }
    if ($row['jenis_garam'] == 'Garam Krosok') {
        $krosok[$hari] = (float)$row['total_kg'];
    } elseif ($row['jenis_garam'] == 'Garam Halus') {
        $halus[$hari] = (float)$row['total_kg'];
    } elseif ($row['jenis_garam'] == 'Garam Kasar') {
        $kasar[$hari] = (float)$row['total_kg'];
    }
}

$krosok = array_values($krosok);
$halus = array_values($halus);
$kasar = array_values($kasar);

/* =========================================================
   DATA STOK
========================================================= */

$stmtStok = $conn->prepare("
    SELECT s.*, p.jenis_garam
    FROM stok s
    JOIN produk p ON s.id_produk = p.id_produk
    WHERE s.id_petani=?
");

$stmtStok->bind_param("i", $id_petani);
$stmtStok->execute();
$stok = $stmtStok->get_result()->fetch_all(MYSQLI_ASSOC);

/* =========================================================
   STATISTIK DASHBOARD
========================================================= */

$totalStok = count($stok);
$totalKg = array_sum(array_column($stok, 'jumlah_kg'));

// Hitung total pesanan yang selesai
$stmtTotalPesanan = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM pesanan ps
    JOIN stok s ON ps.id_stok = s.id_stok
    WHERE s.id_petani = ?
");
$stmtTotalPesanan->bind_param("i", $id_petani);
$stmtTotalPesanan->execute();
$totalPesanan = $stmtTotalPesanan->get_result()->fetch_assoc()['total'];

?>

<style>
    * {
        box-sizing: border-box;
    }

    body {
        background: #0a1326;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* CARD BIRU TEMA - SEMUA SAMA */
    .card-dark {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 25px;
        padding: 25px;
        margin-bottom: 25px;
        color: white;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .card-dark:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
    }

    /* Statistik kecil */
    .stat-box {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 25px;
        padding: 20px;
        text-align: center;
        color: white;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        height: 100%;
        transition: transform 0.2s;
    }

    .stat-box:hover {
        transform: translateY(-3px);
    }

    .stat-box h5 {
        font-size: 14px;
        color: #bab7e0;
        margin-bottom: 10px;
    }

    .stat-box h2 {
        font-size: 32px;
        font-weight: bold;
        margin: 0;
        color: #4f7cff;
    }

    /* Tabel Stok - WARNA PUTIH */
    .table-stok {
        width: 100%;
        border-collapse: collapse;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 16px;
        overflow: hidden;
    }

    .table-stok thead tr {
        background: rgba(70, 120, 255, 0.15);
    }

    .table-stok thead th {
        color: #4f7cff !important;
        font-weight: bold;
        padding: 14px 16px;
        font-size: 14px;
        text-align: center;
        border-bottom: 1px solid rgba(70, 120, 255, 0.2);
    }

    .table-stok tbody td {
        color: white !important;
        padding: 12px 16px;
        text-align: center;
        border-bottom: 1px solid rgba(70, 120, 255, 0.1);
    }

    .table-stok tbody tr:hover {
        background: rgba(70, 120, 255, 0.1);
    }

    /* Status badge untuk stok - BERDASARKAN JUMLAH */
    .status-stok-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-stok-tersedia {
        background: #28a745;
        color: white;
    }

    .status-stok-kosong {
        background: #dc3545;
        color: white;
    }

    .chart-container {
        width: 100%;
        height: 250px;
        position: relative;
    }

    hr {
        border-color: rgba(70, 120, 255, 0.2);
    }

    @media (max-width: 768px) {
        .step-icon {
            width: 35px;
            height: 35px;
            font-size: 16px;
        }

        .card-dark,
        .stat-box {
            padding: 15px;
        }
    }
</style>

<div class="container py-4">

    <!-- ==================== STATISTIK ==================== -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="stat-box">
                <h5>📦 Total Stok</h5>
                <h2><?= $totalStok ?></h2>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="stat-box">
                <h5>📋 Total Pesanan</h5>
                <h2><?= $totalPesanan ?></h2>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="stat-box">
                <h5>⚖ Total KG</h5>
                <h2><?= number_format($totalKg, 0, ',', '.') ?> kg</h2>
            </div>
        </div>
    </div>

    <!-- ==================== GRAFIK ==================== -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card-dark">
                <h5 class="mb-3" style="color: #4f7cff;">📊 Statistik Penjualan (Kg)</h5>
                <div class="chart-container">
                    <canvas id="chartPenjualan"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card-dark">
                <h5 class="mb-3" style="color: #4f7cff;">🥧 Distribusi Jenis Garam</h5>
                <div class="chart-container">
                    <canvas id="chartLingkaran"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== DATA STOK ==================== -->
    <div class="card-dark">
        <h5 class="mb-3" style="color: #4f7cff;">📦 Data Stok</h5>
        <div class="table-responsive">
            <table class="table-stok">
                <thead>
                    <tr>
                        <th>Jenis Garam</th>
                        <th>Jumlah (Kg)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($stok)): ?>
                        <tr>
                            <td colspan="3" class="text-center">Belum ada stok</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($stok as $s): ?>
                            <tr>
                                <td><?= htmlspecialchars($s['jenis_garam']) ?></td>
                                <td><?= number_format($s['jumlah_kg'], 0, ',', '.') ?> kg</td>
                                <td>
                                    <?php
                                    // STATUS BERDASARKAN JUMLAH KG
                                    $jumlah_kg = (float)$s['jumlah_kg'];
                                    if ($jumlah_kg > 0) {
                                        $status_text = 'Tersedia';
                                        $status_class = 'status-stok-tersedia';
                                    } else {
                                        $status_text = 'Stok Kosong';
                                        $status_class = 'status-stok-kosong';
                                    }
                                    ?>
                                    <span class="status-stok-badge <?= $status_class ?>">
                                        <?= $status_text ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Grafik Bar
    const ctxBar = document.getElementById('chartPenjualan').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                    label: 'Garam Krosok',
                    data: <?= json_encode($krosok) ?>,
                    backgroundColor: '#4a5acc',
                    borderRadius: 8
                },
                {
                    label: 'Garam Halus',
                    data: <?= json_encode($halus) ?>,
                    backgroundColor: '#36a2eb',
                    borderRadius: 8
                },
                {
                    label: 'Garam Kasar',
                    data: <?= json_encode($kasar) ?>,
                    backgroundColor: '#ff6384',
                    borderRadius: 8
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        color: '#b7c3e0'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Kg',
                        color: '#b7c3e0'
                    },
                    ticks: {
                        color: '#b7c3e0'
                    }
                },
                x: {
                    ticks: {
                        color: '#b7c3e0'
                    }
                }
            }
        }
    });

    // Grafik Pie
    const ctxPie = document.getElementById('chartLingkaran').getContext('2d');
    new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: ['Garam Krosok', 'Garam Halus', 'Garam Kasar'],
            datasets: [{
                data: [<?= array_sum($krosok) ?>, <?= array_sum($halus) ?>, <?= array_sum($kasar) ?>],
                backgroundColor: ['#4a5acc', '#36a2eb', '#ff6384']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#b7c3e0'
                    }
                }
            }
        }
    });
</script>