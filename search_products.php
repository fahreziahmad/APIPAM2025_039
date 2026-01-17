<?php
include 'koneksi.php';

$queryText = $_GET['query'];

// Mencari produk yang mengandung kata kunci query
$query = "SELECT * FROM products WHERE name LIKE '%$queryText%' OR category LIKE '%$queryText%'";
$result = mysqli_query($conn, $query);

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Pastikan konversi tipe data sama dengan model Kotlin
    $row['id'] = (int)$row['id'];
    $row['price'] = (float)$row['price'];
    $row['imageResId'] = (int)$row['image_res_id'];
    $products[] = $row;
}

echo json_encode($products);
?>