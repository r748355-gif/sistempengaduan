<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['siswa'])){
    header("location:../auth/login.php");
    exit();
}

$nis = $_SESSION['siswa'];
$data = mysqli_query($conn,"SELECT nama FROM siswa WHERE nis='$nis'");
$siswa = mysqli_fetch_array($data);
?>

<h2>Selamat Datang, <?= $siswa['nama']; ?></h2>

<a href="form_aspirasi.php">Kirim Aspirasi</a> |
<a href="status.php">Status Pengaduan</a> |
<a href="../auth/logout.php">Logout</a>