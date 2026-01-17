<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "projectakhir_039_db"; // Sesuai screenshot phpMyAdmin Anda

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    // Jangan gunakan die() dengan pesan teks biasa agar tidak merusak JSON di Android
    header('Content-Type: application/json');
    echo json_encode(["status" => "error", "message" => "Koneksi database gagal"]);
    exit();
}
?>