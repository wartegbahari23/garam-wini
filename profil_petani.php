<?php

include 'Koneksi/db.php';

if (!isset($_SESSION)) {
    session_start();
}

$id_petani = $_SESSION['user_id'] ?? 0;

/* ambil data petani */
$result = mysqli_query(
    $conn,
    "SELECT * FROM petani WHERE id_petani='$id_petani'"
);

/* jika gagal */
if (!$result) {
    die(mysqli_error($conn));
}

$petani = mysqli_fetch_assoc($result);

/* kalau data kosong */
if (!$petani) {

    $petani = [
        'nama' => '',
        'bio' => '',
        'jenis_kelamin' => '',
        'tanggal_lahir' => '',
        'alamat' => '',
        'no_hp' => '',
        'email' => ''
    ];
}

/* simpan */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $lat = $_POST['lat'];
    $lng = $_POST['lng'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];

    mysqli_query($conn, "

UPDATE petani SET

nama='$nama',
bio='$bio',
jenis_kelamin='$jenis_kelamin',
tanggal_lahir='$tanggal_lahir',
alamat='$alamat',
lat='$lat',
lng='$lng',
no_hp='$no_hp',
email='$email'

WHERE id_petani='$id_petani'

");
    $_SESSION['nama'] = $nama;

    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Profil berhasil diperbarui',
                confirmButtonColor: '#3A7BD5',
                background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                color: 'white',
                timer: 2000,
                timerProgressBar: true,
                showConfirmButton: false
            }).then(() => {
                window.location.href = 'index.php?menu=profil';
            });
        </script>
    </body>
    </html>
    ";
    exit;
}

?>

<!-- STYLE TAMBAHAN - TEMA BIRU TUA SEPERTI DASHBOARD -->
<style>
    * {
        font-style: italic !important;
    }

    body {
        background: linear-gradient(135deg, #2C5F8A 0%, #3A7BD5 50%, #4A90C4 100%) !important;
        font-family: 'Segoe UI', sans-serif;
        padding: 20px;
        min-height: 100vh;
    }

    .card-profil {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 25px;
        padding: 30px;
        margin-bottom: 25px;
        color: white;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .card-profil:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
    }

    h3 {
        color: #4f7cff;
        font-size: 1.5em;
        margin-bottom: 20px;
        font-weight: bold;
    }

    label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
        color: #b7c3e0;
    }

    input[type="text"],
    input[type="password"],
    input[type="email"],
    input[type="date"],
    select,
    textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 12px;
        font-size: 1em;
        margin-bottom: 15px;
        background: rgba(255, 255, 255, 0.08);
        color: white;
        box-sizing: border-box;
        transition: all 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="password"]:focus,
    input[type="email"]:focus,
    input[type="date"]:focus,
    select:focus,
    textarea:focus {
        outline: none;
        border-color: #4f7cff;
        background: rgba(255, 255, 255, 0.12);
    }

    select option {
        background: #0a1326;
        color: white;
    }

    textarea {
        resize: vertical;
        min-height: 80px;
    }

    input::placeholder,
    textarea::placeholder {
        color: #8fa3d1;
    }

    button {
        background: #4f7cff;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 12px;
        cursor: pointer;
        font-weight: bold;
        font-size: 1em;
        transition: all 0.3s ease;
        margin-top: 10px;
        width: 100%;
    }

    button:hover {
        background: #2E6BC5;
        transform: translateY(-2px);
    }

    /* Map styling */
    #map {
        width: 100%;
        height: 300px;
        margin: 0 auto 20px;
        border-radius: 16px;
        overflow: hidden;
        border: 2px solid rgba(70, 120, 255, 0.3);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .card-profil {
            padding: 20px;
        }

        button {
            width: 100%;
        }

        h3 {
            font-size: 1.2em;
        }
    }
</style>

<!-- FORM PROFIL -->
<div class="container py-4">
    <div class="card-profil">
        <h3>👤 Profil Petani</h3>

        <form method="POST" id="formProfil">
            <label>📛 Nama</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($petani['nama']) ?>" required>

            <label>📝 Bio</label>
            <textarea name="bio" placeholder="Ceritakan tentang diri Anda..."><?= htmlspecialchars($petani['bio']) ?></textarea>

            <label>⚥ Jenis Kelamin</label>
            <select name="jenis_kelamin">
                <option value="Laki-laki" <?= $petani['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>
                    Laki-laki
                </option>
                <option value="Perempuan" <?= $petani['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>
                    Perempuan
                </option>
            </select>

            <label>🎂 Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="<?= $petani['tanggal_lahir'] ?>">

            <label>📍 Alamat</label>
            <input type="text" id="alamat" name="alamat" value="<?= htmlspecialchars($petani['alamat']) ?>" placeholder="Masukkan alamat lengkap">

            <input type="hidden" id="lat" name="lat" value="<?= $petani['lat'] ?? '' ?>">
            <input type="hidden" id="lng" name="lng" value="<?= $petani['lng'] ?? '' ?>">

            <div id="map"></div>

            <label>📞 No HP</label>
            <input type="text" name="no_hp" value="<?= htmlspecialchars($petani['no_hp']) ?>" placeholder="Contoh: 08123456789">

            <label>✉️ Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($petani['email']) ?>" placeholder="email@contoh.com">

            <button type="submit">💾 Simpan Perubahan</button>
        </form>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    var lat = <?= !empty($petani['lat']) ? $petani['lat'] : -9.275 ?>;
    var lng = <?= !empty($petani['lng']) ? $petani['lng'] : 124.986 ?>;

    var map = L.map('map').setView([lat, lng], 13);

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png'
    ).addTo(map);

    var marker = L.marker([lat, lng], {
        draggable: true
    }).addTo(map);

    marker.on('dragend', function() {
        let p = marker.getLatLng();
        document.getElementById('lat').value = p.lat;
        document.getElementById('lng').value = p.lng;

        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${p.lat}&lon=${p.lng}`)
            .then(r => r.json())
            .then(data => {
                document.getElementById('alamat').value = data.display_name || "Lokasi ditemukan";
            });
    });

    document.getElementById("alamat").addEventListener("change", function() {
        let alamat = this.value;
        if (alamat.trim() === "") return;

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(alamat)}`)
            .then(r => r.json())
            .then(data => {
                if (data.length > 0) {
                    let lat = data[0].lat;
                    let lon = data[0].lon;
                    map.setView([lat, lon], 15);
                    marker.setLatLng([lat, lon]);
                    document.getElementById('lat').value = lat;
                    document.getElementById('lng').value = lon;
                }
            });
    });
</script>