<?php
session_start();
require_once 'Koneksi/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'petani') {
    header("Location: login.php");
    exit;
}

$id_stok = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$id_petani = $_SESSION['user_id'];

if ($id_stok > 0) {
    // Cek apakah stok milik petani ini
    $cek = mysqli_query($conn, "SELECT id_stok FROM stok WHERE id_stok = $id_stok AND id_petani = $id_petani");

    if (mysqli_num_rows($cek) > 0) {
        // Cek apakah stok sudah dipakai di pesanan
        $cekPesanan = mysqli_query($conn, "SELECT id_pesanan FROM pesanan WHERE id_stok = $id_stok");

        if (mysqli_num_rows($cekPesanan) > 0) {
?>
            <!DOCTYPE html>
            <html>

            <head>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            </head>

            <body>
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: '❌ Gagal!',
                        text: 'Stok sedang digunakan pada pesanan, tidak bisa dihapus!',
                        confirmButtonColor: '#dc3545',
                        background: 'linear-gradient(135deg, rgba(10,25,60,0.95), rgba(15,35,80,0.95))',
                        color: 'white'
                    }).then(() => {
                        window.location.href = 'kelola_stok.php';
                    });
                </script>
            </body>

            </html>
        <?php
            exit;
        }

        // Hapus stok
        mysqli_query($conn, "DELETE FROM stok WHERE id_stok = $id_stok AND id_petani = $id_petani");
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
        </body>

        </html>
<?php
    } else {
        header("Location: kelola_stok.php?error=Stok tidak ditemukan");
    }
} else {
    header("Location: kelola_stok.php");
}
exit;
?>