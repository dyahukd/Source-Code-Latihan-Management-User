<?php
session_start();
include 'koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_POST['username'], $_POST['password'])){
    header("location:index.php?pesan=gagal");
    exit;
}

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = md5($_POST['password']);

$query = "SELECT * FROM user WHERE username='$username' AND password='$password' LIMIT 1";
$login = mysqli_query($koneksi, $query);

// Jika query error → tampilkan infonya
if(!$login){
    die("Query Error: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($login);

if($data){
    $_SESSION['username'] = $data['username'];
    $_SESSION['level']    = $data['level'];
    $_SESSION['status']   = "login";

    if($data['level'] == "admin"){
        header("location:halaman_admin.php");
        exit;
    }
    elseif($data['level'] == "pegawai"){
        header("location:halaman_pegawai.php");
        exit;
    }
    elseif($data['level'] == "pengurus"){
        header("location:halaman_pengurus.php");
        exit;
    }
} else {
    header("location:index.php?pesan=gagal");
    exit;
}
?>