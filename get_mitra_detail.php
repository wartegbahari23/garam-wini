<?php
session_start();
require_once 'Koneksi/db.php';

$id = $_POST['id'] ?? 0;
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mitra WHERE id_mitra=$id"));
?>
<div class="row">
    <div class="col-md-6">
        <div><strong class="text-warning">ID Mitra:</strong> <?= $row['id_mitra'] ?></div>
        <div><strong class="text-warning">Perusahaan:</strong> <?= htmlspecialchars($row['nama_perusahaan']) ?></div>
        <div><strong class="text-warning">Pemilik:</strong> <?= htmlspecialchars($row['nama_pemilik'] ?? '-') ?></div>
        <div><strong class="text-warning">Username:</strong> <?= $row['username'] ?></div>
        <div><strong class="text-warning">No HP:</strong> <?= $row['no_hp'] ?></div>
        <div><strong class="text-warning">Email:</strong> <?= $row['email'] ?></div>
    </div>
    <div class="col-md-6">
        <div><strong class="text-warning">Alamat:</strong> <?= nl2br(htmlspecialchars($row['alamat'])) ?></div>
        <div><strong class="text-warning">Tanggal Kerja Sama:</strong> <?= date('d-m-Y', strtotime($row['tanggal_kerja_sama'])) ?></div>
        <div><strong class="text-warning">Status:</strong> <?= $row['is_verified'] == 1 ? '✅ Terverifikasi' : '⏳ Menunggu' ?></div>
    </div>
</div>