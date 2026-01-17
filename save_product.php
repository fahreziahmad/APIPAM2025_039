<?php
require_once 'config.php'; // Mengambil koneksi
header('Content-Type: application/json');

// Mengambil data dari aplikasi (HalamanEntry)
$name = $_POST['name'] ?? ''; 
$price = $_POST['price'] ?? 0;
$description = $_POST['description'] ?? '';
$stock = $_POST['stock'] ?? 0;
$rating = $_POST['rating'] ?? 0;
$category = $_POST['category'] ?? '';
$image_url = $_POST['image_url'] ?? ''; // Menyimpan URL gambar

$query = "INSERT INTO products (name, price, description, stock, rating, category, image_url) 
          VALUES ('$name', '$price', '$description', '$stock', '$rating', '$category', '$image_url')";

if (mysqli_query($conn, $query)) {
    echo json_encode(["status" => "success", "message" => "Produk berhasil disimpan"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>