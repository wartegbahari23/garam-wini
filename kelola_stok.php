<?php
require_once 'Koneksi/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'petani') {
    header("Location: login.php");
    exit;
}

$id_petani = $_SESSION['user_id'];

// PROSES TAMBAH STOK
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {

    $id_produk = (int)$_POST['id_produk'];
    $jumlah = (float)$_POST['jumlah'];
    $harga = (float)$_POST['harga'];
    $tanggal = $_POST['tanggal'];

    $sql = "INSERT INTO stok (id_produk, id_petani, jumlah_kg, harga_per_kg, status, tanggal_panen) 
            VALUES ($id_produk, $id_petani, $jumlah, $harga, 'tersedia', '$tanggal')";

    if (mysqli_query($conn, $sql)) {
        header("Location: kelola_stok.php?success=1");
        exit;
    } else {
        $error = mysqli_error($conn);
        header("Location: kelola_stok.php?error=" . urlencode($error));
        exit;
    }
}

// AMBIL DATA STOK
$query = "SELECT s.*, p.jenis_garam 
          FROM stok s 
          JOIN produk p ON s.id_produk = p.id_produk 
          WHERE s.id_petani = $id_petani 
          ORDER BY s.id_stok DESC";
$result = mysqli_query($conn, $query);
$jumlah_stok = mysqli_num_rows($result);

// AMBIL DATA PRODUK
$produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY jenis_garam");
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    * {
        font-style: italic;
    }

    body {
        background: linear-gradient(135deg, #2C5F8A 0%, #3A7BD5 50%, #4A90C4 100%);
        font-family: 'Segoe UI', sans-serif;
        padding: 20px;
        min-height: 100vh;
    }

    .stok-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .stok-card {
        background: linear-gradient(135deg, rgba(10, 25, 60, 0.95), rgba(15, 35, 80, 0.95));
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 25px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .stok-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
    }

    .card-title {
        color: #4f7cff;
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 25px;
        padding-bottom: 10px;
        border-bottom: 2px solid rgba(70, 120, 255, 0.3);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-title i {
        color: #ffc107;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #b7c3e0;
        margin-bottom: 8px;
        font-weight: 500;
        font-size: 14px;
    }

    .form-group label i {
        margin-right: 8px;
        color: #4f7cff;
    }

    .form-control,
    .form-select {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid rgba(70, 120, 255, 0.3);
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.08);
        color: white;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-control:focus,
    .form-select:focus {
        outline: none;
        border-color: #4f7cff;
        background: rgba(255, 255, 255, 0.12);
    }

    .form-control::placeholder {
        color: #8fa3d1;
    }

    .form-select option {
        background: #0a1326;
        color: white;
    }

    .btn-primary {
        background: linear-gradient(135deg, #4f7cff, #2E6BC5);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 12px;
        cursor: pointer;
        font-weight: bold;
        font-size: 15px;
        width: 100%;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, #2E6BC5, #1a4a8f);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .stok-table {
        width: 100%;
        border-collapse: collapse;
    }

    .stok-table th {
        color: #ffc107;
        padding: 14px 12px;
        text-align: left;
        border-bottom: 1px solid rgba(70, 120, 255, 0.3);
        font-weight: 600;
    }

    .stok-table td {
        padding: 12px;
        color: white;
        border-bottom: 1px solid rgba(70, 120, 255, 0.15);
    }

    .stok-table tr:hover td {
        background: rgba(70, 120, 255, 0.1);
    }

    .badge-status {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-tersedia {
        background: #28a745;
        color: white;
    }

    .badge-habis {
        background: #6c757d;
        color: white;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12px;
        text-decoration: none;
        margin-right: 5px;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }

    .action-btn:hover {
        transform: translateY(-2px);
    }

    .btn-edit {
        background: #ffc107;
        color: #333;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
        border: none;
        cursor: pointer;
    }

    .empty-state {
        text-align: center;
        padding: 40px;
        color: #b7c3e0;
    }

    .empty-state i {
        font-size: 48px;
        color: #4f7cff;
        margin-bottom: 15px;
        display: block;
    }

    @media (max-width: 768px) {
        .stok-card {
            padding: 20px;
        }

        .stok-table th,
        .stok-table td {
            padding: 8px;
            font-size: 12px;
        }

        .action-btn {
            padding: 3px 8px;
            font-size: 10px;
        }
    }
</style>

<div class="stok-container">
    <div class="stok-card">
        <div class="card-title">
            <i class="fas fa-plus-circle"></i> Tambah Stok Baru
        </div>

        <form method="POST">
            <div class="form-group">
                <label><i class="fas fa-box"></i> Jenis Garam</label>
                <select name="id_produk" class="form-select" required>
                    <option value="">-- Pilih Jenis Garam --</option>
                    <?php while ($row = mysqli_fetch_assoc($produk)): ?>
                        <option value="<?= $row['id_produk'] ?>"><?= $row['jenis_garam'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-weight-hanging"></i> Jumlah (kg)</label>
                <input type="number" step="0.01" name="jumlah" class="form-control" placeholder="Masukkan jumlah" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-money-bill-wave"></i> Harga per Kg</label>
                <input type="number" name="harga" class="form-control" placeholder="Masukkan harga" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-calendar-alt"></i> Tanggal Panen</label>
                <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>

            <button type="submit" name="tambah" class="btn-primary">
                <i class="fas fa-save"></i> Tambah Stok
            </button>
        </form>
    </div>

    <div class="stok-card">
        <div class="card-title">
            <i class="fas fa-boxes"></i> Daftar Stok Anda
        </div>

        <?php if ($jumlah_stok > 0): ?>
            <div class="table-wrapper">
                <table class="stok-table">
                    <thead>
                        <tr>
                            <th>Jenis Garam</th>
                            <th>Jumlah (Kg)</th>
                            <th>Harga/Kg</th>
                            <th>Status</th>
                            <th>Tanggal Panen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['jenis_garam']) ?></td>
                                <td><?= number_format($row['jumlah_kg'], 2, ',', '.') ?> kg</td>
                                <td>Rp <?= number_format($row['harga_per_kg'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($row['status'] == 'tersedia'): ?>
                                        <span class="badge-status badge-tersedia"><i class="fas fa-check-circle"></i> Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge-status badge-habis"><i class="fas fa-times-circle"></i> Habis</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d-m-Y', strtotime($row['tanggal_panen'])) ?></td>
                                <td>
                                    <a href="edit_stok.php?id=<?= $row['id_stok'] ?>" class="action-btn btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="javascript:void(0)" class="action-btn btn-delete" onclick="confirmHapus(<?= $row['id_stok'] ?>, '<?= addslashes($row['jenis_garam']) ?>')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <p>Anda belum memiliki stok garam.</p>
                <small>Silakan tambah stok menggunakan form di atas.</small>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    function confirmHapus(id, nama) {
        Swal.fire({
            title: 'Yakin hapus?',
            html: 'Yakin ingin menghapus stok <strong style="color:#ffc107;">' + nama + '</strong>?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '🗑️ Ya, Hapus!',
            cancelButtonText: '❌ Batal',
            background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
            color: 'white'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'hapus_stok.php?id=' + id;
            }
        });
    }
</script>

<?php if (isset($_GET['success'])): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: '✅ Berhasil!',
            text: 'Stok berhasil ditambahkan!',
            confirmButtonColor: '#28a745',
            background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
            color: 'white',
            timer: 1500,
            showConfirmButton: true
        }).then(() => {
            window.location.href = 'kelola_stok.php';
        });
    </script>
<?php endif; ?>

<?php if (isset($_GET['edit_success'])): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: '✅ Berhasil!',
            text: 'Stok berhasil diupdate!',
            confirmButtonColor: '#28a745',
            background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
            color: 'white',
            timer: 1500,
            showConfirmButton: true
        }).then(() => {
            window.location.href = 'kelola_stok.php';
        });
    </script>
<?php endif; ?>

<?php if (isset($_GET['deleted'])): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: '🗑️ Terhapus!',
            text: 'Stok berhasil dihapus!',
            confirmButtonColor: '#28a745',
            background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
            color: 'white',
            timer: 1500,
            showConfirmButton: true
        }).then(() => {
            window.location.href = 'kelola_stok.php';
        });
    </script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: '❌ Gagal!',
            text: '<?= htmlspecialchars($_GET['error']) ?>',
            confirmButtonColor: '#dc3545',
            background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
            color: 'white'
        });
    </script>
<?php endif; ?>