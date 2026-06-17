<?php
require_once 'Koneksi/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'mitra') {
    header("Location: login.php");
    exit;
}

$id_mitra = $_SESSION['user_id'];

// Ambil data mitra
$result = mysqli_query($conn, "SELECT * FROM mitra WHERE id_mitra = '$id_mitra'");
$mitra = mysqli_fetch_assoc($result);

if (!$mitra) {
    $mitra = [
        'nama_perusahaan' => '',
        'nama_pemilik' => '',
        'no_hp' => '',
        'email' => '',
        'alamat' => '',
        'deskripsi' => ''
    ];
}

// Update profil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_perusahaan = mysqli_real_escape_string($conn, $_POST['nama_perusahaan']);
    $nama_pemilik = mysqli_real_escape_string($conn, $_POST['nama_pemilik']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    mysqli_query($conn, "
        UPDATE mitra SET
            nama_perusahaan = '$nama_perusahaan',
            nama_pemilik = '$nama_pemilik',
            no_hp = '$no_hp',
            email = '$email',
            alamat = '$alamat',
            deskripsi = '$deskripsi'
        WHERE id_mitra = '$id_mitra'
    ");

    $_SESSION['nama'] = $nama_perusahaan;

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

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Profil Mitra - Sistem Garam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            max-width: 800px;
            margin: 0 auto;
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
            border-bottom: 2px solid rgba(70, 120, 255, 0.3);
            padding-bottom: 10px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #b7c3e0;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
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
        input[type="email"]:focus,
        input[type="tel"]:focus,
        textarea:focus {
            outline: none;
            border-color: #4f7cff;
            background: rgba(255, 255, 255, 0.12);
        }

        input::placeholder,
        textarea::placeholder {
            color: #8fa3d1;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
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

        .info-icon {
            margin-right: 10px;
            color: #4f7cff;
        }

        hr {
            border-color: rgba(70, 120, 255, 0.2);
            margin: 20px 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .card-profil {
                padding: 20px;
            }

            h3 {
                font-size: 1.2em;
            }
        }
    </style>
</head>

<body>
    <div class="card-profil">
        <h3>
            <i class="fas fa-building info-icon"></i>
            Profil Mitra
        </h3>

        <form method="POST" id="formProfil">
            <div class="row">
                <div class="col-md-12">
                    <label><i class="fas fa-building"></i> Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan" value="<?= htmlspecialchars($mitra['nama_perusahaan']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label><i class="fas fa-user"></i> Nama Pemilik</label>
                    <input type="text" name="nama_pemilik" value="<?= htmlspecialchars($mitra['nama_pemilik']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label><i class="fas fa-phone"></i> No. Telepon</label>
                    <input type="tel" name="no_hp" value="<?= htmlspecialchars($mitra['no_hp']) ?>" placeholder="Contoh: 08123456789" required>
                </div>

                <div class="col-md-12">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($mitra['email']) ?>" placeholder="email@perusahaan.com" required>
                </div>

                <div class="col-md-12">
                    <label><i class="fas fa-map-marker-alt"></i> Alamat</label>
                    <textarea name="alamat" rows="3" placeholder="Alamat lengkap perusahaan" required><?= htmlspecialchars($mitra['alamat']) ?></textarea>
                </div>

                <div class="col-md-12">
                    <label><i class="fas fa-info-circle"></i> Deskripsi Perusahaan</label>
                    <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat tentang perusahaan Anda"><?= htmlspecialchars($mitra['deskripsi'] ?? '') ?></textarea>
                </div>
            </div>

            <hr>

            <button type="submit">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Validasi form sebelum submit
        document.getElementById('formProfil').addEventListener('submit', function(e) {
            const nama_perusahaan = document.querySelector('input[name="nama_perusahaan"]').value;
            const nama_pemilik = document.querySelector('input[name="nama_pemilik"]').value;
            const email = document.querySelector('input[name="email"]').value;
            const no_hp = document.querySelector('input[name="no_hp"]').value;

            if (nama_perusahaan.trim() === '') {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Nama perusahaan tidak boleh kosong!',
                    confirmButtonColor: '#3A7BD5',
                    background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                    color: 'white'
                });
                return false;
            }

            if (nama_pemilik.trim() === '') {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Nama pemilik tidak boleh kosong!',
                    confirmButtonColor: '#3A7BD5',
                    background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                    color: 'white'
                });
                return false;
            }

            if (email.trim() !== '' && !email.includes('@')) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Email Tidak Valid',
                    text: 'Masukkan email yang benar (contoh: nama@domain.com)',
                    confirmButtonColor: '#3A7BD5',
                    background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                    color: 'white'
                });
                return false;
            }

            if (no_hp.trim() !== '' && !/^[0-9]+$/.test(no_hp)) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Nomor HP Tidak Valid',
                    text: 'Masukkan nomor HP yang benar (hanya angka)',
                    confirmButtonColor: '#3A7BD5',
                    background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                    color: 'white'
                });
                return false;
            }

            return true;
        });
    </script>
</body>

</html>