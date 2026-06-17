<?php
session_start();
require_once 'Koneksi/db.php';

echo "<h2>DEBUG STOK</h2>";

// Cek session
echo "<h3>1. SESSION:</h3>";
echo "user_id: " . ($_SESSION['user_id'] ?? 'TIDAK ADA') . "<br>";
echo "user_type: " . ($_SESSION['user_type'] ?? 'TIDAK ADA') . "<br>";
echo "nama: " . ($_SESSION['nama'] ?? 'TIDAK ADA') . "<br>";

$id_petani = $_SESSION['user_id'] ?? 0;
echo "id_petani: $id_petani<br>";

// Cek data petani di database
echo "<h3>2. DATA PETANI:</h3>";
$query = "SELECT id_petani, nama, username FROM petani WHERE id_petani = $id_petani";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo "Petani ditemukan: " . $row['nama'] . " (ID: " . $row['id_petani'] . ")<br>";
} else {
    echo "Petani dengan ID $id_petani TIDAK DITEMUKAN!<br>";
}

// Cek data stok
echo "<h3>3. DATA STOK:</h3>";
$query = "SELECT s.*, p.jenis_garam 
          FROM stok s 
          JOIN produk p ON s.id_produk = p.id_produk 
          WHERE s.id_petani = $id_petani";
$result = mysqli_query($conn, $query);
echo "Jumlah stok: " . mysqli_num_rows($result) . "<br>";

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "- " . $row['jenis_garam'] . ": " . $row['jumlah_kg'] . " kg (Rp " . $row['harga_per_kg'] . ")<br>";
    }
} else {
    echo "TIDAK ADA STOK!<br>";
}

// Coba insert stok baru (test)
echo "<h3>4. TEST INSERT STOK:</h3>";
$test_id_produk = 1; // Garam Krosok
$test_jumlah = 10;
$test_harga = 6000;
$test_tanggal = date('Y-m-d');

$sql = "INSERT INTO stok (id_produk, id_petani, jumlah_kg, harga_per_kg, status, tanggal_panen) 
        VALUES ($test_id_produk, $id_petani, $test_jumlah, $test_harga, 'tersedia', '$test_tanggal')";

if (mysqli_query($conn, $sql)) {
    echo "✅ TEST INSERT BERHASIL! Stok test telah ditambahkan.<br>";
} else {
    echo "❌ TEST INSERT GAGAL: " . mysqli_error($conn) . "<br>";
}

// Cek ulang stok setelah insert
echo "<h3>5. DATA STOK SETELAH INSERT:</h3>";
$result = mysqli_query($conn, "SELECT s.*, p.jenis_garam FROM stok s JOIN produk p ON s.id_produk = p.id_produk WHERE s.id_petani = $id_petani");
echo "Jumlah stok sekarang: " . mysqli_num_rows($result) . "<br>";
