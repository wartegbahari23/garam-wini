<?php
session_start();  // ← INI YANG PENTING! HARUS DI AWAL
require_once 'Koneksi/db.php';

// Cek apakah file dompdf ada
if (!file_exists('dompdf/autoload.inc.php')) {
    die("Error: Folder dompdf tidak ditemukan. Pastikan dompdf sudah diinstall di folder yang benar.");
}

// Load Dompdf
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Cek login
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'petani') {
    header("Location: login.php");
    exit;
}

$id_petani = $_SESSION['user_id'];
$nama_petani = $_SESSION['nama'];

// Ambil data pesanan selesai
$query = $conn->prepare("
    SELECT
        ps.*,
        p.jenis_garam,
        m.nama_perusahaan,
        s.harga_per_kg,
        u.rating,
        u.komentar
    FROM pesanan ps
    JOIN stok s ON ps.id_stok = s.id_stok
    JOIN produk p ON s.id_produk = p.id_produk
    JOIN mitra m ON ps.id_mitra = m.id_mitra
    LEFT JOIN ulasan u ON ps.id_pesanan = u.id_pesanan
    WHERE s.id_petani = ?
    AND ps.status = 'selesai'
    ORDER BY ps.tanggal_pesan DESC
");

$query->bind_param("i", $id_petani);
$query->execute();
$pesanan = $query->get_result()->fetch_all(MYSQLI_ASSOC);

$tanggal_cetak = date('d-m-Y H:i:s');
$total_keseluruhan = 0;

$options = new Options();
$options->set('defaultFont', 'Arial');
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan Selesai</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #2C5F8A; text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #666; margin-bottom: 20px; font-size: 12px; }
        .info-user { margin-bottom: 20px; padding: 10px; background: #f5f5f5; border-radius: 5px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 11px; }
        th { background-color: #2C5F8A; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #999; }
        .text-right { text-align: right; }
        .total-row { background-color: #e9ecef; font-weight: bold; }
        .rating { color: #ffc107; }
    </style>
</head>
<body>
    <h2>RIWAYAT PESANAN SELESAI</h2>
    <div class="subtitle">Sistem Garam Desa Wini</div>
    
    <div class="info-user">
        <strong>Petani:</strong> ' . htmlspecialchars($nama_petani) . '<br>
        <strong>Tanggal Cetak:</strong> ' . $tanggal_cetak . '<br>
        <strong>Total Pesanan Selesai:</strong> ' . count($pesanan) . ' pesanan
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pesanan</th>
                <th>Tgl Selesai</th>
                <th>Mitra</th>
                <th>Jenis Garam</th>
                <th>Jumlah (Kg)</th>
                <th>Harga/Kg</th>
                <th>Total</th>
                <th>Rating</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
foreach ($pesanan as $p) {
    $total = $p['jumlah_kg'] * $p['harga_per_kg'];
    $total_keseluruhan += $total;

    $rating_star = '';
    if (!empty($p['rating'])) {
        for ($i = 1; $i <= 5; $i++) {
            $rating_star .= ($i <= $p['rating']) ? '★' : '☆';
        }
        $rating_star .= " ({$p['rating']}/5)";
    } else {
        $rating_star = 'Belum diulas';
    }

    $html .= '
            <tr>
                <td class="text-right">' . $no++ . '</td>
                <td>#' . $p['id_pesanan'] . '</td>
                <td>' . date('d-m-Y', strtotime($p['tanggal_pesan'])) . '</td>
                <td>' . htmlspecialchars($p['nama_perusahaan']) . '</td>
                <td>' . htmlspecialchars($p['jenis_garam']) . '</td>
                <td class="text-right">' . number_format($p['jumlah_kg'], 2, ',', '.') . '</td>
                <td class="text-right">Rp ' . number_format($p['harga_per_kg'], 0, ',', '.') . '</td>
                <td class="text-right">Rp ' . number_format($total, 0, ',', '.') . '</td>
                <td class="rating">' . $rating_star . '</td>
            </tr>';
}

$html .= '
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="7" class="text-right">TOTAL KESELURUHAN:</td>
                <td class="text-right">Rp ' . number_format($total_keseluruhan, 0, ',', '.') . '</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Dicetak melalui Sistem Garam Desa Wini | ' . date('Y') . '
    </div>
</body>
</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("riwayat_pesanan_selesai_" . date('Y-m-d') . ".pdf", array("Attachment" => false));
