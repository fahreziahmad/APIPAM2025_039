<?php
header('Content-Type: application/json');
include 'koneksi.php'; 

// Menangkap data dari Android
$name        = $_POST['name'] ?? '';
$price       = $_POST['price'] ?? 0;
$description = $_POST['description'] ?? '';
$category    = $_POST['category'] ?? '';
$stock       = $_POST['stock'] ?? 0;

if (!empty($name) && !empty($price)) {
    // Query untuk simpan ke tabel products
    $query = "INSERT INTO products (name, price, description, category, stock) 
              VALUES ('$name', '$price', '$description', '$category', '$stock')";

    if(mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success", "message" => "Berhasil simpan ke MySQL"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
}
?>