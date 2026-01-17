<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "projectakhir_039_db"; // Sesuai nama database di phpMyAdmin Anda

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>