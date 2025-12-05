<?php 
session_start();
if($_SESSION['level']!="pegawai"){
    header("location:index.php?pesan=gagal");
}
?>

<h1>Dashboard Pegawai</h1>
<a href="logout.php">Logout</a>