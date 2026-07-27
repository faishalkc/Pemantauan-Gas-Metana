<?php
$host = "localhost";
$user = "";
$pass = "";
$db_name = "";
$koneksi = mysqli_connect($host, $user, $pass, $db_name);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
} else {
    echo "";
}
?>