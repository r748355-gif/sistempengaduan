<?php
session_start();
include "../config/koneksi.php";

$user = $_POST['username'];
$pass = $_POST['password'];
$level = $_POST['level'];

if($level == "admin"){

    $query = mysqli_query($conn,
        "SELECT * FROM admin WHERE username='$user' AND password='$pass'"
    );

    if(mysqli_num_rows($query) > 0){
        $_SESSION['admin'] = $user;
        header("location:../admin/dashboard.php");
    } else {
        echo "Login Gagal!";
    }

}elseif($level == "siswa"){

    $query = mysqli_query($conn,
        "SELECT * FROM siswa WHERE nis='$user' AND password='$pass'"
    );

    if(mysqli_num_rows($query) > 0){
        $_SESSION['siswa'] = $user;
        header("location:../siswa/dashboard.php");
    } else {
        echo "Login Gagal!";
    }

}
?>