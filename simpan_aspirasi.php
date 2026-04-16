<?php
session_start();
include "../config/koneksi.php";

$nis = $_SESSION['siswa'];
$kategori = $_POST['kategori'];
$lokasi = $_POST['lokasi'];
$ket = $_POST['keterangan'];

mysqli_query($conn,"INSERT INTO aspirasi
(nis,id_kategori,lokasi,keterangan,status,tanggal)
VALUES('$nis','$kategori','$lokasi','$ket','Menunggu',NOW())");

header("location:status.php");
?>