<?php
include "../config/koneksi.php";

$nis = $_POST['nis'];
$kategori = $_POST['kategori'];
$keterangan = $_POST['keterangan'];

$query = mysqli_query($conn,
"INSERT INTO aspirasi 
(nis, id_kategori, lokasi, keterangan, tanggal)
VALUES
('$nis','$kategori','Sekolah','$keterangan',NOW())");

if($query){
    header("Location: http://localhost/pengaduan_sekolah/admin/data_aspirasi.php");
exit;
}else{
    echo "Data gagal disimpan";
}
?>