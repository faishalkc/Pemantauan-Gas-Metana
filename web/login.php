<?php
    session_start();
    include "koneksi.php";

    if(isset($_POST["login"])) {
        $username = $_POST["username"];
        $password = $_POST["password"];

        $result = mysqli_query($koneksi, "SELECT * FROM admin WHERE username = '$username'");

        if( mysqli_num_rows($result) === 1 ) {
            $row = mysqli_fetch_assoc($result);
            if ( password_verify($password, $row["password"]) ) {
                $_SESSION["login"] = true;
                $_SESSION["username"] = $username;
                header("Location: index.php");
                exit;
            }
        }

        $error = true;
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Monitoring Gas Metana</title>
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="form.css">
</head>
<body>
    <div class="container">
        <div class="login">
            <form action="" method="post">
                <h2>SISTEM MONITORING GAS METANA</h2>
                <hr>
                <p>Silakan Login</p>

                <?php if(isset($error)) : ?>
                <div style="color:red; font-style:italic; text-align:center; margin-bottom:10px;">
                    Username atau password salah
                </div>
                <?php endif; ?>

                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Masukkan username" required autocomplete="off">

                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Masukkan password" required>

                <button type="submit" name="login">Login</button>
            </form>
        </div>

        <div class="right">
            <img src="icon.png" alt="Login Icon">
        </div>
    </div>
</body>
</html>
