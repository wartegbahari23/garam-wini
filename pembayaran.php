<?php
include '../Koneksi/db.php';

$data = mysqli_query($conn, "
SELECT *
FROM pesanan
WHERE status_pembayaran='menunggu_verifikasi'
ORDER BY tanggal_pesan DESC
");
?>

<h3>Verifikasi Pembayaran</h3>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Pemesan</th>
        <th>Bukti</th>
        <th>Aksi</th>
    </tr>

    <?php while ($p = mysqli_fetch_assoc($data)): ?>

        <tr>

            <td><?= $p['id_pesanan'] ?></td>

            <td><?= $p['nama_pemesan'] ?></td>

            <td>

                <a href="../uploads/<?= $p['bukti_pembayaran'] ?>"
                    target="_blank">

                    Lihat Bukti

                </a>

            </td>

            <td>

                <a href="verifikasi_pembayaran.php?id=<?= $p['id_pesanan'] ?>">

                    Verifikasi

                </a>

            </td>

        </tr>

    <?php endwhile; ?>

</table>