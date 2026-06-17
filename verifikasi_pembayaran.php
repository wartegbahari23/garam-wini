<?php
session_start();
include '../Koneksi/db.php';

$id = intval($_GET['id']);

mysqli_query($conn, "
UPDATE pesanan
SET status_pembayaran='lunas'
WHERE id_pesanan='$id'
");

header("Location:index.php?page=pembayaran");
exit;
