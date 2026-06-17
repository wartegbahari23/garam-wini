<?php
/**
 * Koneksi/db.php  –  FINAL
 * -------------------------------------------------------------
 * • Gunakan require_once 'Koneksi/db.php' di file lain.
 * • Jika nanti MySQL pindah port (mis. balik ke 3306) → ubah $port saja.
 * -------------------------------------------------------------
 */

/* ====== Parameter koneksi ====== */
$host = '127.0.0.1';   // gunakan 127.0.0.1 agar pasti TCP
$port = 3307;          // ⚠️ ganti ke 3306 bila perlu
$user = 'root';
$pass = '';            // isi password root jika ada
$db   = 'garam_desa_wini';

/* Aktifkan mode exception supaya error mudah dilacak */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/* Buka koneksi */
try {
    $conn = new mysqli($host, $user, $pass, $db, $port);
    $conn->set_charset('utf8mb4');  // penting utk emoji & karakter non‑ASCII
} catch (mysqli_sql_exception $e) {
    die('❌ Koneksi DB gagal: ' . $e->getMessage());
}

/* ----------------------------------------------------------
   Helper SELECT → array asosiatif
---------------------------------------------------------- */
if (!function_exists('query')) {
    /**
     * Contoh: $rows = query('SELECT * FROM produk WHERE kualitas = ?', 's', ['Premium']);
     */
    function query(string $sql, string $types = '', array $params = []): array
    {
        global $conn;
        $stmt = $conn->prepare($sql);
        if ($types && $params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

/* ----------------------------------------------------------
   Helper execQ → INSERT / UPDATE / DELETE
---------------------------------------------------------- */
if (!function_exists('execQ')) {
    /**
     * Contoh:
     * $affected = execQ('UPDATE stok SET jumlah_kg = ? WHERE id_stok = ?', 'di', [120.5, 3]);
     */
    function execQ(string $sql, string $types = '', array $params = []): int
    {
        global $conn;
        $stmt = $conn->prepare($sql);
        if ($types && $params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt->affected_rows;
    }
}
