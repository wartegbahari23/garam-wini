<?php
session_start();
include 'Koneksi/db.php';

// Cek apakah user sudah login sebagai petani
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'petani') {
    header("Location: login.php");
    exit();
}

$id_petani = $_SESSION['user_id'];
$id_stok = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_stok == 0) {
    header("Location: index.php?menu=stok");
    exit();
}

// Ambil data stok
$stok_result = query("SELECT * FROM stok WHERE id_stok = $id_stok AND id_petani = $id_petani");
if (count($stok_result) === 0) {
    header("Location: index.php?menu=stok");
    exit();
}
$stok = $stok_result[0];

// Update stok jika form disubmit
$error_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jumlah = (float)$_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    if ($jumlah < 0) {
        $error_message = "Jumlah tidak boleh negatif!";
    } else {
        mysqli_query($conn, "UPDATE stok SET 
                           jumlah_kg = $jumlah,
                           tanggal_panen = '$tanggal'
                           WHERE id_stok = $id_stok");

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
                    text: 'Stok berhasil diperbarui!',
                    confirmButtonColor: '#28a745',
                    background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                    color: 'white',
                    timer: 1500,
                    showConfirmButton: true
                }).then(() => {
                    window.location.href = 'index.php?menu=stok&edit_success=1';
                });
            </script>
        </body>

        </html>
<?php
        exit();
    }
}

// Ambil data produk yang sesuai
$jenis_garam = '-';
$kualitas = '-';

if (isset($stok['id_produk']) && $stok['id_produk'] > 0) {
    $produk_result = query("SELECT * FROM produk WHERE id_produk = {$stok['id_produk']}");
    if (count($produk_result) > 0) {
        $jenis_garam = $produk_result[0]['jenis_garam'];
        $kualitas = isset($produk_result[0]['kualitas']) ? $produk_result[0]['kualitas'] : 'Standar';
    }
}

$tanggal_panen = !empty($stok['tanggal_panen']) ? date('Y-m-d', strtotime($stok['tanggal_panen'])) : date('Y-m-d');
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Stok - Sistem Garam Desa Wini</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            font-style: italic !important;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #2C5F8A 0%, #3A7BD5 50%, #4A90C4 100%) !important;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
            border: 1px solid rgba(70, 120, 255, 0.3);
            border-radius: 25px;
            padding: 30px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
            transition: transform 0.3s ease;
        }

        .container:hover {
            transform: translateY(-5px);
        }

        h2 {
            text-align: center;
            color: #4f7cff;
            margin-bottom: 25px;
            font-weight: bold;
            font-size: 24px;
        }

        label {
            display: block;
            margin-top: 18px;
            color: #b7c3e0;
            font-weight: 600;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"] {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(70, 120, 255, 0.3);
            border-radius: 12px;
            margin-top: 5px;
            background: rgba(255, 255, 255, 0.08);
            color: white;
            font-size: 16px;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus {
            outline: none;
            border-color: #4f7cff;
            background: rgba(255, 255, 255, 0.12);
        }

        input[readonly] {
            background: rgba(255, 255, 255, 0.05);
            color: #8fa3d1;
            cursor: not-allowed;
        }

        button {
            background: #4f7cff;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 12px;
            margin-top: 25px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #2E6BC5;
            transform: translateY(-2px);
        }

        a {
            display: inline-block;
            text-align: center;
            margin-top: 15px;
            color: #4f7cff;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        a:hover {
            color: #7a9cff;
            text-decoration: underline;
        }

        .info-text {
            color: #8fa3d1;
            font-size: 12px;
            margin-top: 5px;
        }

        hr {
            border-color: rgba(70, 120, 255, 0.2);
            margin: 20px 0;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            h2 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>✏️ Edit Stok Garam</h2>

        <?php if ($error_message): ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: '❌ Gagal!',
                    text: '<?= $error_message ?>',
                    confirmButtonColor: '#dc3545',
                    background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                    color: 'white'
                });
            </script>
        <?php endif; ?>

        <form method="POST">
            <label for="jenis">🧂 Jenis Garam:</label>
            <input type="text" id="jenis" value="<?= htmlspecialchars($jenis_garam) ?> (<?= htmlspecialchars($kualitas) ?>)" readonly>

            <label for="jumlah">⚖ Jumlah (kg):</label>
            <input type="number" id="jumlah" name="jumlah" value="<?= number_format($stok['jumlah_kg'], 0, ',', '.') ?>" min="0" step="0.1" required>
            <div class="info-text">* Masukkan jumlah dalam kilogram (kg)</div>

            <label for="tanggal">📅 Tanggal Panen:</label>
            <input type="date" id="tanggal" name="tanggal" value="<?= $tanggal_panen ?>" required>

            <button type="submit">💾 Simpan Perubahan</button>
        </form>

        <hr>

        <div style="text-align: center;">
            <a href="index.php?menu=stok">← Kembali ke Daftar Stok</a>
        </div>
    </div>
</body>

</html>