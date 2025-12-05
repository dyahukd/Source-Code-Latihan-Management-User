<?php 
session_start();
if($_SESSION['level']!="admin"){
    header("location:index.php?pesan=gagal");
}
?>

<h1>Selamat Datang Admin!</h1>
<a href="logout.php">Logout</a>