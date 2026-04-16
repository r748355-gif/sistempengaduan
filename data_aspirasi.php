<?php
session_start();
include "../config/koneksi.php";

$data=mysqli_query($conn,"
SELECT aspirasi.*,kategori.nama_kategori
FROM aspirasi
JOIN kategori ON aspirasi.id_kategori=kategori.id_kategori
");
?>

<h2>Data Aspirasi</h2>

<a href="tambah.php">+ Tambah Aspirasi</a>
<hr>

<table border="1">
<tr>
<th>NIS</th>
<th>Kategori</th>
<th>Keterangan</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php while($d=mysqli_fetch_array($data)){ ?>
<tr>
<td><?= $d['nis'] ?></td>
<td><?= $d['nama_kategori'] ?></td>
<td><?= $d['keterangan'] ?></td>
<td><?= $d['status'] ?></td>

<td>
<a href="update_status.php?id=<?= $d['id_aspirasi']?>">Proses</a> |
<a href="feedback.php?id=<?= $d['id_aspirasi']?>">Feedback</a>
</td>

</tr>
<?php } ?>

</table>