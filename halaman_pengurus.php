<?php 
session_start();
if($_SESSION['level']!="pengurus"){
    header("location:index.php?pesan=gagal");
}
?>

<h1>Dashboard Pengurus</h1>
<a href="logout.php">Logout</a>