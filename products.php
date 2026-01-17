<?php
include 'koneksi.php';
header('Content-Type: application/json');

// Menangkap parameter kategori dari Android
$category = $_GET['category'] ?? 'All';

if ($category !== 'All') {
    // Ambil data berdasarkan kategori yang dipilih
    $categorySafe = mysqli_real_escape_string($conn, $category);
    $query = "SELECT * FROM products WHERE category = '$categorySafe'";
} else {
    // Jika 'All', ambil semua produk
    $query = "SELECT * FROM products";
}

$result = mysqli_query($conn, $query);
$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $row['id'] = (int)$row['id'];
    $row['price'] = (double)$row['price'];
    $row['stock'] = (int)$row['stock'];
    $data[] = $row;
}

echo json_encode($data);
?>