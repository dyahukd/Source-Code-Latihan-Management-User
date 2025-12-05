<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Multi User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box">
    <h2>Login</h2>
    <form action="cek_login.php" method="POST">
        <input type="text" name="username" placeholder="Username..." required>
        <input type="password" name="password" placeholder="Password..." required>
        <button type="submit">Masuk</button>
    </form>

    <?php 
    if(isset($_GET['pesan'])){
        if($_GET['pesan']=="gagal"){
            echo "<p class='error'>Username atau Password salah!</p>";
        } else if($_GET['pesan']=="logout"){
            echo "<p class='info'>Anda telah logout.</p>";
        }
    }
    ?>
</div>

</body>
</html>