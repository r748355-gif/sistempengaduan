<?php
session_start();
include "../config/koneksi.php";
?>

<h2>Tambah Aspirasi</h2>

<form action="proses_tambah.php" method="POST">

NIS : <br>
<input type="text" name="nis" required><br><br>

Kategori : <br>
<input type="text" name="kategori" required><br><br>

Keterangan : <br>
<textarea name="keterangan" required></textarea><br><br>

<button type="submit">Simpan</button>

</form>

<br>
<a href="data_aspirasi.php">Kembali</a>