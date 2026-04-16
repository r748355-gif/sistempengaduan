<?php
session_start();
include "../config/koneksi.php";

$nis=$_SESSION['siswa'];

$data=mysqli_query($conn,"
SELECT aspirasi.*,kategori.nama_kategori
FROM aspirasi
JOIN kategori ON aspirasi.id_kategori=kategori.id_kategori
WHERE nis='$nis'
");
?>

<h2>Status Pengaduan</h2>

<table border="1">
<tr>
<th>Kategori</th>
<th>Keterangan</th>
<th>Status</th>
<th>Feedback</th>
</tr>

<?php while($d=mysqli_fetch_array($data)){ ?>
<tr>
<td><?= $d['nama_kategori'] ?></td>
<td><?= $d['keterangan'] ?></td>
<td><?= $d['status'] ?></td>
<td><?= $d['feedback'] ?></td>
</tr>
<?php } ?>

</table>

<a href="dashboard.php">Kembali</a>