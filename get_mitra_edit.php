<?php
session_start();
require_once 'Koneksi/db.php';

$id = $_POST['id'] ?? 0;
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mitra WHERE id_mitra=$id"));
?>
<input type="hidden" name="id" value="<?= $row['id_mitra'] ?>">
<div class="mb-3"><label>Nama Perusahaan</label><input type="text" name="nama_perusahaan" class="form-control" value="<?= htmlspecialchars($row['nama_perusahaan']) ?>" required></div>
<div class="mb-3"><label>Nama Pemilik</label><input type="text" name="nama_pemilik" class="form-control" value="<?= htmlspecialchars($row['nama_pemilik']) ?>"></div>
<div class="mb-3"><label>Alamat</label><textarea name="alamat" class="form-control"><?= $row['alamat'] ?></textarea></div>
<div class="mb-3"><label>No HP</label><input type="text" name="no_hp" class="form-control" value="<?= $row['no_hp'] ?>" required></div>
<div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="<?= $row['email'] ?>" required></div>
<div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" value="<?= $row['username'] ?>" required></div>