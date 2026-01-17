<?php
header('Content-Type: application/json');
include 'koneksi.php'; // Menggunakan koneksi yang sudah Anda buat

$order_id = $_GET['order_id'] ?? '';

if (empty($order_id)) {
    echo json_encode(["status" => "error", "message" => "Order ID tidak ditemukan"]);
    exit();
}

// Query untuk mengambil detail barang dalam pesanan
$query = "SELECT items.id, items.quantity, products.name, products.price 
          FROM order_items items 
          JOIN products ON items.product_id = products.id 
          WHERE items.order_id = '$order_id'";

$result = mysqli_query($conn, $query);

if ($result) {
    $items = [];
    while ($row = mysqli_fetch_assoc($result)) {
        // Mengonversi harga dan jumlah ke tipe data yang benar
        $row['price'] = (float)$row['price'];
        $row['quantity'] = (int)$row['quantity'];
        $items[] = $row;
    }
    echo json_encode([
        "status" => "success",
        "data" => $items
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal mengambil data: " . mysqli_error($conn)
    ]);
}
?>