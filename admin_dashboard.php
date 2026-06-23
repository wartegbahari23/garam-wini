<?php
session_start();
require_once 'Koneksi/db.php';

if (!isset($_SESSION['admin_logged_in']) || !isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

// Ambil data statistik
$total_petani = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM petani"))['total'];
$total_mitra = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mitra"))['total'];
$total_pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan"))['total'];
$total_stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah_kg) as total FROM stok"))['total'] ?? 0;
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(p.jumlah_kg * s.harga_per_kg) as total FROM pesanan p JOIN stok s ON p.id_stok = s.id_stok WHERE p.status='selesai'"))['total'] ?? 0;

// ==================== GRAFIK PETANI PER HARI (7 HARI TERAKHIR) ====================
$petani_harian = [];
for ($i = 6; $i >= 0; $i--) {
    $tanggal = date('Y-m-d', strtotime("-$i days"));
    $label = date('d/m', strtotime($tanggal));
    $query = mysqli_query($conn, "SELECT COUNT(*) as total FROM petani WHERE DATE(tanggal_daftar) = '$tanggal'");
    $jumlah = mysqli_fetch_assoc($query)['total'];
    $petani_harian['labels'][] = $label;
    $petani_harian['data'][] = $jumlah;
}

// ==================== GRAFIK MITRA PER HARI (7 HARI TERAKHIR) ====================
$mitra_harian = [];
for ($i = 6; $i >= 0; $i--) {
    $tanggal = date('Y-m-d', strtotime("-$i days"));
    $label = date('d/m', strtotime($tanggal));
    $query = mysqli_query($conn, "SELECT COUNT(*) as total FROM mitra WHERE DATE(tanggal_kerja_sama) = '$tanggal'");
    $jumlah = mysqli_fetch_assoc($query)['total'];
    $mitra_harian['labels'][] = $label;
    $mitra_harian['data'][] = $jumlah;
}

// ==================== PENDAPATAN PER HARI (7 HARI TERAKHIR) ====================
$pendapatan_harian = [];
for ($i = 6; $i >= 0; $i--) {
    $tanggal = date('Y-m-d', strtotime("-$i days"));
    $label = date('d/m', strtotime($tanggal));
    $query = mysqli_query($conn, "SELECT SUM(p.jumlah_kg * s.harga_per_kg) as total 
        FROM pesanan p 
        JOIN stok s ON p.id_stok = s.id_stok 
        WHERE p.status='selesai' AND DATE(p.tanggal_pesan) = '$tanggal'");
    $jumlah = mysqli_fetch_assoc($query)['total'] ?? 0;
    $pendapatan_harian['labels'][] = $label;
    $pendapatan_harian['data'][] = $jumlah;
}

// ==================== PESANAN PER HARI (7 HARI TERAKHIR) ====================
$pesanan_harian = [];
for ($i = 6; $i >= 0; $i--) {
    $tanggal = date('Y-m-d', strtotime("-$i days"));
    $label = date('d/m', strtotime($tanggal));
    $query = mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan WHERE DATE(tanggal_pesan) = '$tanggal'");
    $jumlah = mysqli_fetch_assoc($query)['total'] ?? 0;
    $pesanan_harian['labels'][] = $label;
    $pesanan_harian['data'][] = $jumlah;
}

include 'navbar_admin.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Admin - Sistem Garam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #0a0e1a 0%, #1a2a4a 50%, #0f1a30 100%) !important;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
            color: white !important;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95)) !important;
            border: 1px solid rgba(70, 120, 255, 0.3) !important;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            color: white !important;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            border-color: #ffc107 !important;
        }

        .stat-number {
            font-size: 42px;
            font-weight: bold;
            color: #ffc107 !important;
        }

        .stat-card .stat-label {
            color: #b7c3e0 !important;
            font-size: 14px;
        }

        .chart-container {
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95)) !important;
            border: 1px solid rgba(70, 120, 255, 0.3) !important;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
            height: 380px;
        }

        .chart-title {
            color: #ffc107 !important;
            margin-bottom: 20px;
            font-size: 16px;
            border-left: 3px solid #ffc107;
            padding-left: 12px;
        }

        canvas {
            max-height: 280px;
            width: 100% !important;
        }

        .btn-outline-primary {
            color: #4f7cff !important;
            border-color: #4f7cff !important;
        }

        .btn-outline-primary:hover {
            background: #4f7cff !important;
            color: white !important;
        }

        .badge-primary {
            background: #4f7cff !important;
            color: white !important;
        }

        .badge-warning {
            background: #ffc107 !important;
            color: #333 !important;
        }

        @media (max-width: 768px) {
            .stat-number {
                font-size: 28px;
            }

            .chart-container {
                height: 320px;
                padding: 15px;
            }

            canvas {
                max-height: 230px;
            }
        }
    </style>
</head>

<body>

    <div class="container mt-4">
        <!-- Welcome Section -->
        <div class="stat-card mb-4" style="background: linear-gradient(135deg, #2E6BC5, #4f7cff) !important; border: none !important;">
            <h2 style="color: white !important;"><i class="fas fa-chart-line"></i> Selamat Datang, <?= $_SESSION['admin_nama'] ?? 'Administrator' ?>!</h2>
            <p style="color: rgba(255,255,255,0.8) !important;">Kelola sistem Garam Desa Wini dengan mudah melalui dashboard ini.</p>
        </div>

        <!-- Statistik Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <i class="fas fa-user-friends fa-3x mb-3"></i>
                    <div class="stat-number"><?= $total_petani ?></div>
                    <div class="stat-label">👨‍🌾 Total Petani</div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <i class="fas fa-building fa-3x mb-3"></i>
                    <div class="stat-number"><?= $total_mitra ?></div>
                    <div class="stat-label">🏢 Total Mitra</div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                    <div class="stat-number"><?= $total_pesanan ?></div>
                    <div class="stat-label">📦 Total Pesanan</div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <i class="fas fa-weight-hanging fa-3x mb-3"></i>
                    <div class="stat-number"><?= number_format($total_stok, 0, ',', '.') ?> kg</div>
                    <div class="stat-label">⚖️ Total Stok</div>
                </div>
            </div>
        </div>

        <!-- Ringkasan Keuangan -->
        <div class="row mb-4">
            <div class="col-md-6 mb-4">
                <div class="stat-card">
                    <i class="fas fa-money-bill-wave fa-3x mb-3"></i>
                    <div class="stat-number" style="color: #ffc107 !important;">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></div>
                    <div class="stat-label">💰 Total Pendapatan</div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="stat-card">
                    <i class="fas fa-chart-line fa-3x mb-3"></i>
                    <div class="stat-number"><?= $total_pesanan ?></div>
                    <div class="stat-label">📊 Total Transaksi</div>
                </div>
            </div>
        </div>

        <!-- GRAFIK 1: PERBANDINGAN PETANI vs MITRA (DIAGRAM LINGKARAN) -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="chart-container">
                    <h5 class="chart-title"><i class="fas fa-chart-pie"></i> Perbandingan Petani & Mitra</h5>
                    <canvas id="pieChart"></canvas>
                    <div class="text-center mt-2">
                        <span class="badge badge-primary">👨‍🌾 Petani: <?= $total_petani ?> (<?= $total_petani + $total_mitra > 0 ? round(($total_petani / ($total_petani + $total_mitra)) * 100) : 0 ?>%)</span>
                        <span class="badge badge-warning ms-2">🏢 Mitra: <?= $total_mitra ?> (<?= $total_petani + $total_mitra > 0 ? round(($total_mitra / ($total_petani + $total_mitra)) * 100) : 0 ?>%)</span>
                    </div>
                </div>
            </div>

            <!-- GRAFIK 2: PENDAPATAN PER HARI -->
            <div class="col-md-6 mb-4">
                <div class="chart-container">
                    <h5 class="chart-title"><i class="fas fa-chart-line"></i> Pendapatan per Hari (7 Hari Terakhir)</h5>
                    <canvas id="pendapatanChart"></canvas>
                </div>
            </div>
        </div>

        <!-- GRAFIK 3: GRAFIK PETANI PER HARI -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="chart-container">
                    <h5 class="chart-title"><i class="fas fa-chart-bar"></i> Grafik Petani per Hari (7 Hari Terakhir)</h5>
                    <canvas id="petaniChart"></canvas>
                </div>
            </div>

            <!-- GRAFIK 4: GRAFIK MITRA PER HARI -->
            <div class="col-md-6 mb-4">
                <div class="chart-container">
                    <h5 class="chart-title"><i class="fas fa-chart-bar"></i> Grafik Mitra per Hari (7 Hari Terakhir)</h5>
                    <canvas id="mitraChart"></canvas>
                </div>
            </div>
        </div>

        <!-- GRAFIK 5: PESANAN PER HARI -->
        <div class="row">
            <div class="col-md-12 mb-4">
                <div class="chart-container">
                    <h5 class="chart-title"><i class="fas fa-chart-line"></i> Grafik Pesanan per Hari (7 Hari Terakhir)</h5>
                    <canvas id="pesananChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        // 1. DIAGRAM LINGKARAN (Perbandingan Petani & Mitra)
        const ctxPie = document.getElementById('pieChart').getContext('2d');
        new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: ['👨‍🌾 Petani', '🏢 Mitra'],
                datasets: [{
                    data: [<?= $total_petani ?>, <?= $total_mitra ?>],
                    backgroundColor: ['#4f7cff', '#ffc107'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: 'white',
                            font: {
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.raw + ' (' + ((context.raw / (<?= $total_petani + $total_mitra ?>)) * 100).toFixed(1) + '%)';
                            }
                        }
                    }
                }
            }
        });

        // 2. GRAFIK PETANI PER HARI (BAR)
        const ctxPetani = document.getElementById('petaniChart').getContext('2d');
        new Chart(ctxPetani, {
            type: 'bar',
            data: {
                labels: <?= json_encode($petani_harian['labels']) ?>,
                datasets: [{
                    label: 'Jumlah Petani Baru',
                    data: <?= json_encode($petani_harian['data']) ?>,
                    backgroundColor: '#4f7cff',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        labels: {
                            color: 'white',
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: 'white',
                            stepSize: 1
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            color: 'white',
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // 3. GRAFIK MITRA PER HARI (BAR)
        const ctxMitra = document.getElementById('mitraChart').getContext('2d');
        new Chart(ctxMitra, {
            type: 'bar',
            data: {
                labels: <?= json_encode($mitra_harian['labels']) ?>,
                datasets: [{
                    label: 'Jumlah Mitra Baru',
                    data: <?= json_encode($mitra_harian['data']) ?>,
                    backgroundColor: '#ffc107',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        labels: {
                            color: 'white',
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: 'white',
                            stepSize: 1
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            color: 'white',
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // 4. GRAFIK PENDAPATAN PER HARI (LINE)
        const ctxPendapatan = document.getElementById('pendapatanChart').getContext('2d');
        new Chart(ctxPendapatan, {
            type: 'line',
            data: {
                labels: <?= json_encode($pendapatan_harian['labels']) ?>,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: <?= json_encode($pendapatan_harian['data']) ?>,
                    borderColor: '#21d07a',
                    backgroundColor: 'rgba(33, 208, 122, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#21d07a',
                    pointBorderColor: '#fff',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        labels: {
                            color: 'white',
                            font: {
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.raw.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: 'white',
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            color: 'white',
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // 5. GRAFIK PESANAN PER HARI (LINE)
        const ctxPesanan = document.getElementById('pesananChart').getContext('2d');
        new Chart(ctxPesanan, {
            type: 'line',
            data: {
                labels: <?= json_encode($pesanan_harian['labels']) ?>,
                datasets: [{
                    label: 'Jumlah Pesanan',
                    data: <?= json_encode($pesanan_harian['data']) ?>,
                    borderColor: '#17a2b8',
                    backgroundColor: 'rgba(23, 162, 184, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#17a2b8',
                    pointBorderColor: '#fff',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        labels: {
                            color: 'white',
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: 'white',
                            stepSize: 1
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            color: 'white',
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>