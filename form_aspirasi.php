<?php
session_start();
include "../config/koneksi.php";
?>

<h2>Form Aspirasi</h2>

<form method="post" action="simpan_aspirasi.php">

Kategori:
<select name="kategori">
<?php
$kat = mysqli_query($conn,"SELECT * FROM kategori");
while($k=mysqli_fetch_array($kat)){
echo "<option value='$k[id_kategori]'>$k[nama_kategori]</option>";
}
?>
</select><br><br>

Lokasi:
<input type="text" name="lokasi" required><br><br>

Keterangan:
<textarea name="keterangan"></textarea><br><br>

<button type="submit">Kirim</button>

</form>