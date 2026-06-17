<?php
session_start();
require_once 'Koneksi/db.php';

// PATH YANG BENAR - karena dompdf ada di folder dompdf/
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

if (!isset($_SESSION['admin_logged_in']) || !isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$type = isset($_GET['type']) ? $_GET['type'] : 'petani';

$dompdf = new Dompdf();

if ($type == 'petani') {
    // ==================== DATA PETANI ====================
    $petani = mysqli_query($conn, "SELECT * FROM petani ORDER BY id_petani DESC");

    $html = '<!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; padding: 20px; }
            h2 { text-align: center; color: #2C5F8A; border-bottom: 2px solid #2C5F8A; padding-bottom: 10px; }
            .info { text-align: center; color: #666; margin-bottom: 20px; font-size: 13px; }
            .header-logo { text-align: center; font-size: 18px; font-weight: bold; color: #1a2a4a; margin-bottom: 5px; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 12px; }
            th { background: #2C5F8A; color: white; padding: 8px 10px; text-align: left; }
            td { padding: 8px 10px; border-bottom: 1px solid #ddd; }
            .badge-success { background: #28a745; color: white; padding: 2px 10px; border-radius: 12px; font-size: 10px; display: inline-block; }
            .badge-warning { background: #ffc107; color: #333; padding: 2px 10px; border-radius: 12px; font-size: 10px; display: inline-block; }
            .footer { text-align: center; margin-top: 30px; font-size: 11px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
        </style>
    </head>
    <body>
        <div class="header-logo">🌊 Sistem Garam Desa Wini</div>
        <h2>👨‍🌾 Daftar Petani Terdaftar</h2>
        <div class="info">
            Total Petani: ' . mysqli_num_rows($petani) . ' | Dicetak: ' . date('d-m-Y H:i:s') . '
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Status</th>
                    <th>Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>';

    while ($row = mysqli_fetch_assoc($petani)) {
        $status = $row['is_verified'] == 1 ? '<span class="badge-success">✅ Terverifikasi</span>' : '<span class="badge-warning">⏳ Menunggu</span>';
        $html .= '<tr>
            <td>' . $row['id_petani'] . '</td>
            <td>' . htmlspecialchars($row['nama']) . '</td>
            <td>' . $row['no_hp'] . '</td>
            <td>' . $row['email'] . '</td>
            <td>' . $row['username'] . '</td>
            <td>' . $status . '</td>
            <td>' . date('d-m-Y', strtotime($row['tanggal_daftar'])) . '</td>
        </tr>';
    }

    $html .= '
            </tbody>
        </table>
        <div class="footer">Sistem Garam Desa Wini - Laporan Daftar Petani</div>
    </body>
    </html>';

    $filename = 'daftar_petani_' . date('Y-m-d') . '.pdf';
} else {
    // ==================== DATA MITRA ====================
    $mitra = mysqli_query($conn, "SELECT * FROM mitra ORDER BY id_mitra DESC");

    $html = '<!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; padding: 20px; }
            h2 { text-align: center; color: #2C5F8A; border-bottom: 2px solid #2C5F8A; padding-bottom: 10px; }
            .info { text-align: center; color: #666; margin-bottom: 20px; font-size: 13px; }
            .header-logo { text-align: center; font-size: 18px; font-weight: bold; color: #1a2a4a; margin-bottom: 5px; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 12px; }
            th { background: #2C5F8A; color: white; padding: 8px 10px; text-align: left; }
            td { padding: 8px 10px; border-bottom: 1px solid #ddd; }
            .badge-success { background: #28a745; color: white; padding: 2px 10px; border-radius: 12px; font-size: 10px; display: inline-block; }
            .badge-warning { background: #ffc107; color: #333; padding: 2px 10px; border-radius: 12px; font-size: 10px; display: inline-block; }
            .footer { text-align: center; margin-top: 30px; font-size: 11px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
        </style>
    </head>
    <body>
        <div class="header-logo">🌊 Sistem Garam Desa Wini</div>
        <h2>🏢 Daftar Mitra Terdaftar</h2>
        <div class="info">
            Total Mitra: ' . mysqli_num_rows($mitra) . ' | Dicetak: ' . date('d-m-Y H:i:s') . '
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Perusahaan</th>
                    <th>Pemilik</th>
                    <th>No HP</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Status</th>
                    <th>Tanggal Kerja Sama</th>
                </tr>
            </thead>
            <tbody>';

    while ($row = mysqli_fetch_assoc($mitra)) {
        $status = $row['is_verified'] == 1 ? '<span class="badge-success">✅ Terverifikasi</span>' : '<span class="badge-warning">⏳ Menunggu</span>';
        $html .= '<tr>
            <td>' . $row['id_mitra'] . '</td>
            <td>' . htmlspecialchars($row['nama_perusahaan']) . '</td>
            <td>' . htmlspecialchars($row['nama_pemilik'] ?? '-') . '</td>
            <td>' . $row['no_hp'] . '</td>
            <td>' . $row['email'] . '</td>
            <td>' . $row['username'] . '</td>
            <td>' . $status . '</td>
            <td>' . date('d-m-Y', strtotime($row['tanggal_kerja_sama'])) . '</td>
        </tr>';
    }

    $html .= '
            </tbody>
        </table>
        <div class="footer">Sistem Garam Desa Wini - Laporan Daftar Mitra</div>
    </body>
    </html>';

    $filename = 'daftar_mitra_' . date('Y-m-d') . '.pdf';
}

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream($filename, array('Attachment' => 1));
exit;
