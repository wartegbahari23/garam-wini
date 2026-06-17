<?php
require_once 'Koneksi/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_mitra = $_SESSION['user_id'];

if (!isset($_GET['id_stok'])) {
    header("Location: index.php?menu=produk");
    exit;
}

$id_stok = (int)$_GET['id_stok'];

/* =========================================================
   AMBIL DATA STOK
========================================================= */

$data = query(
    "SELECT
        s.*,
        p.jenis_garam,
        p.gambar,
        pt.nama AS nama_petani
     FROM stok s
     JOIN produk p ON s.id_produk=p.id_produk
     JOIN petani pt ON s.id_petani=pt.id_petani
     WHERE s.id_stok=?",
    "i",
    [$id_stok]
);

if (count($data) == 0) {
    echo "<script>
            alert('Produk tidak ditemukan');
            window.location='index.php?menu=produk';
          </script>";
    exit;
}

$s = $data[0];

/* =========================================================
   PROSES PESANAN
========================================================= */

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $jumlah            = floatval($_POST['jumlah']);
    $nama_pemesan      = trim($_POST['nama_pemesan']);
    $alamat_pemesan    = trim($_POST['alamat_pemesan']);
    $metode            = 'COD'; // DIPAKSA COD
    $catatan           = trim($_POST['catatan']);
    $latitude          = trim($_POST['latitude']);
    $longitude         = trim($_POST['longitude']);

    if (
        empty($nama_pemesan) ||
        empty($alamat_pemesan)
    ) {
        echo "<script>alert('Nama dan Alamat wajib diisi!');</script>";
    } elseif (empty($latitude) || empty($longitude)) {
        echo "<script>alert('Silakan ambil lokasi terlebih dahulu!');</script>";
    } elseif ($jumlah <= 0) {
        echo "<script>alert('Jumlah pesanan tidak valid!');</script>";
    } elseif ($jumlah > $s['jumlah_kg']) {
        echo "<script>alert('Jumlah pesanan melebihi stok!');</script>";
    } else {

        $insert = execQ(
            "INSERT INTO pesanan
    (
        id_mitra,
        id_stok,
        jumlah_kg,
        nama_pemesan,
        alamat_pemesan,
        latitude,
        longitude,
        metode_pembayaran,
        tanggal_pesan,
        status,
        status_pembayaran,
        catatan
    )
    VALUES
    (
        ?,?,?,?,?,?,?,?,?,?,?,?
    )",
            "iidsssssssss",
            [
                $id_mitra,
                $id_stok,
                $jumlah,
                $nama_pemesan,
                $alamat_pemesan,
                $latitude,
                $longitude,
                $metode,
                date('Y-m-d H:i:s'),
                'menunggu',
                'belum_bayar',
                $catatan
            ]
        );

        $id_pesanan = $conn->insert_id;

        if ($insert > 0) {

            // Update stok
            $sisa = $s['jumlah_kg'] - $jumlah;

            if ($sisa <= 0) {
                execQ(
                    "UPDATE stok
                     SET jumlah_kg=0,
                         status='dipesan'
                     WHERE id_stok=?",
                    "i",
                    [$id_stok]
                );
            } else {
                execQ(
                    "UPDATE stok
                     SET jumlah_kg=?
                     WHERE id_stok=?",
                    "di",
                    [$sisa, $id_stok]
                );
            }

            // Ambil id_petani
            $petani = query(
                "SELECT id_petani
                 FROM stok
                 WHERE id_stok=?",
                "i",
                [$id_stok]
            );
            $id_petani = $petani[0]['id_petani'];

            // =========================================================
            // NOTIFIKASI KE PETANI (TANPA NOMOR PESANAN)
            // =========================================================
            execQ(
                "INSERT INTO notifikasi
                (id_user, role, pesan, jenis, id_referensi, created_at, status_baca)
                VALUES
                (?, 'petani', ?, 'pesanan_baru', ?, NOW(), 0)",
                "isi",
                [
                    $id_petani,
                    "🆕 Pesanan baru dari {$nama_pemesan} - {$s['jenis_garam']} {$jumlah} kg (COD)",
                    $id_pesanan
                ]
            );

            // =========================================================
            // NOTIFIKASI KE MITRA (TANPA NOMOR PESANAN)
            // =========================================================
            execQ(
                "INSERT INTO notifikasi
                (id_user, role, pesan, jenis, id_referensi, created_at, status_baca)
                VALUES
                (?, 'mitra', ?, 'pesanan_dibuat', ?, NOW(), 0)",
                "isi",
                [
                    $id_mitra,
                    "✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.",
                    $id_pesanan
                ]
            );

            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
            Swal.fire({
                icon: 'success',
                title: 'Pesanan Berhasil!',
                text: 'Pesanan garam Anda berhasil dibuat dengan metode COD.',
                confirmButtonColor: '#3A7BD5',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 2500,
                timerProgressBar: true,
                showConfirmButton: false
            }).then(() => {
                window.location='index.php?menu=pemesanan';
            });
            </script>
            ";
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Checkout Garam - COD</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <style>
        * {
            font-style: italic !important;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #052844 0%, #3A7BD5 50%, #250258 100%) !important;
            padding: 20px;
            min-height: 100vh;
        }

        h2 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .produk-card {
            background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
            border: 1px solid rgba(70, 120, 255, 0.3);
            border-radius: 25px;
            padding: 25px;
            display: flex;
            gap: 25px;
            max-width: 1300px;
            margin: auto;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(5px);
        }

        .produk-gambar img {
            width: 220px;
            height: 220px;
            object-fit: cover;
            background: rgba(255, 255, 255, 0.9);
            padding: 10px;
            border-radius: 16px;
            border: 1px solid rgba(70, 120, 255, 0.3);
        }

        .produk-info {
            width: 100%;
        }

        .produk-info h2 {
            color: #4f7cff;
            text-align: left;
            margin-top: 0;
            text-shadow: none;
        }

        .produk-info p {
            color: #b7c3e0;
            margin: 8px 0;
        }

        .produk-info p b {
            color: white;
        }

        .form-pesanan {
            display: flex;
            gap: 20px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .form-kolom {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
            min-width: 180px;
        }

        .form-kolom label {
            font-weight: bold;
            color: #b7c3e0;
            font-size: 13px;
        }

        .form-kolom input,
        .form-kolom select,
        .form-kolom textarea {
            padding: 10px;
            border-radius: 12px;
            border: 1px solid rgba(70, 120, 255, 0.3);
            background: rgba(255, 255, 255, 0.08);
            color: white;
            font-size: 14px;
        }

        .form-kolom input:focus,
        .form-kolom select:focus,
        .form-kolom textarea:focus {
            outline: none;
            border-color: #4f7cff;
            background: rgba(255, 255, 255, 0.12);
        }

        .form-kolom input::placeholder,
        .form-kolom textarea::placeholder {
            color: #8fa3d1;
        }

        .form-kolom input[readonly] {
            background: rgba(255, 255, 255, 0.05);
            color: #4f7cff;
            cursor: default;
        }

        select option {
            background: #0a1326;
            color: white;
        }

        .map {
            width: 100%;
            height: 150px;
            border-radius: 12px;
            border: 1px solid rgba(70, 120, 255, 0.3);
        }

        .btn-ambil-lokasi {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-ambil-lokasi:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-pesan {
            background: #4f7cff;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            margin-top: 20px;
        }

        .btn-pesan:hover {
            background: #2E6BC5;
            transform: translateY(-2px);
        }

        .info-cod {
            background: rgba(79, 124, 255, 0.15);
            border: 1px solid rgba(79, 124, 255, 0.3);
            border-radius: 12px;
            padding: 10px;
            margin-top: 15px;
            text-align: center;
            color: #4f7cff;
            font-size: 13px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .produk-card {
                flex-direction: column;
                padding: 15px;
            }

            .produk-gambar img {
                width: 100%;
                height: auto;
            }

            .form-pesanan {
                flex-direction: column;
            }

            .form-kolom {
                min-width: 100%;
            }
        }
    </style>
</head>

<body>

    <h2>📋 Checkout Pesanan Garam (COD)</h2>

    <div class="produk-card">

        <div class="produk-gambar">
            <img src="icons/<?= $s['gambar'] ?>" alt="<?= $s['jenis_garam'] ?>">
        </div>

        <div class="produk-info">

            <h2>🧂 <?= $s['jenis_garam'] ?></h2>

            <p><b>👨‍🌾 Petani :</b> <?= $s['nama_petani'] ?></p>
            <p><b>📦 Stok :</b> <?= number_format($s['jumlah_kg'], 0, ',', '.') ?> kg</p>
            <p><b>💰 Harga :</b> Rp <?= number_format($s['harga_per_kg'], 0, ',', '.') ?> / kg</p>

            <form method="POST" class="form-pesanan" onsubmit="return validasiLokasi()">

                <div class="form-kolom">
                    <label>👤 Nama Pemesan</label>
                    <input type="text" name="nama_pemesan" required placeholder="Masukkan nama lengkap">

                    <label>📍 Alamat</label>
                    <textarea name="alamat_pemesan" id="alamat" required placeholder="Alamat lengkap" rows="3"></textarea>
                </div>

                <div class="form-kolom">
                    <label>&nbsp;</label>
                    <button type="button" class="btn-ambil-lokasi" onclick="ambilLokasi()">
                        📍 Ambil Lokasi Saya
                    </button>
                    <div id="map" class="map"></div>
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">
                    <small style="color:#8fa3d1;">*Klik tombol di atas untuk mengambil lokasi Anda</small>
                </div>

                <div class="form-kolom">
                    <label>💳 Metode Pembayaran</label>
                    <input type="text" name="metode_pembayaran" value="COD (Cash on Delivery)" readonly>

                    <label>⚖ Jumlah (kg)</label>
                    <input type="number" name="jumlah" step="any" required placeholder="Masukkan jumlah kg">
                </div>

                <div class="form-kolom">
                    <label>📝 Catatan</label>
                    <textarea name="catatan" rows="3" placeholder="Catatan untuk petani (opsional)"></textarea>

                    <button type="submit" class="btn-pesan">
                        🛒 Buat Pesanan (COD)
                    </button>
                </div>

            </form>

            <div class="info-cod">
                💡 Pembayaran dilakukan secara TUNAI saat barang diterima (Cash on Delivery)
            </div>

        </div>

    </div>

    <script>
        // Inisialisasi map
        let map = L.map('map').setView([-9.19, 124.49], 13);
        let marker = null;

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        function ambilLokasi() {
            navigator.geolocation.getCurrentPosition(
                function(pos) {
                    let lat = pos.coords.latitude;
                    let lng = pos.coords.longitude;

                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lng;

                    map.setView([lat, lng], 15);

                    if (marker) {
                        marker.setLatLng([lat, lng]);
                    } else {
                        marker = L.marker([lat, lng]).addTo(map);
                    }

                    fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                        .then(r => r.json())
                        .then(data => {
                            document.getElementById('alamat').value = data.display_name || "Lokasi ditemukan";
                        })
                        .catch(() => {
                            document.getElementById('alamat').value = `Lat: ${lat}, Lng: ${lng}`;
                        });
                },
                function(error) {
                    alert("Gagal mengambil lokasi: " + error.message);
                }
            );
        }

        function validasiLokasi() {
            let lat = document.getElementById('latitude').value;
            let lng = document.getElementById('longitude').value;

            if (lat == '' || lng == '') {
                alert('Silakan ambil lokasi terlebih dahulu!');
                return false;
            }
            return true;
        }
    </script>

</body>

</html>