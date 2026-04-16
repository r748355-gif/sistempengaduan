<?php
include "../config/koneksi.php";

$id=$_GET['id'];

if(isset($_POST['submit'])){
$fb=$_POST['feedback'];

mysqli_query($conn,"
UPDATE aspirasi
SET feedback='$fb',status='Selesai'
WHERE id_aspirasi='$id'
");

header("location:data_aspirasi.php");
}
?>

<form method="post">
Feedback:<br>
<textarea name="feedback"></textarea><br><br>
<button name="submit">Kirim</button>
</form>