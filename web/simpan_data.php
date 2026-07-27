<?php
$servername = "localhost";  // Ganti jika server MySQL berbeda
$username = "";  // Ganti dengan username MySQL Anda
$password = "";  // Ganti dengan password MySQL Anda
$dbname = "";  // Ganti dengan nama database Anda

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari ESP32
$gas = isset($_POST['gas']) ? $_POST['gas'] : 0;
$bandwidth = isset($_POST['bandwidth']) ? $_POST['bandwidth'] : 0;
$delay_client = isset($_POST['delay_client']) ? $_POST['delay_client'] : 0;
$delay_transmission = isset($_POST['delay_transmission']) ? $_POST['delay_transmission'] : 0;

// Query untuk menyimpan data
$sql = "INSERT INTO metana (gas, bandwidth, delay_client, delay_transmission) 
        VALUES ('$gas', '$bandwidth', '$delay_client', '$delay_transmission')";

if ($conn->query($sql) === TRUE) {
    echo "Data berhasil disimpan";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>