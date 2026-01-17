<?php
include 'koneksi.php';

$userId = $_POST['user_id'];
$total = $_POST['total'];
$method = $_POST['method'];
$address = $_POST['address']; // Alamat dari UI Android
$orderNumber = "ORD-" . time(); // Generate nomor pesanan unik

// 1. Masukkan data ke tabel orders
$query = "INSERT INTO orders (user_id, total_price, status, payment_method, shipping_address, order_number) 
          VALUES ('$userId', '$total', 'Pending', '$method', '$address', '$orderNumber')";

if (mysqli_query($conn, $query)) {
    // 2. Kosongkan keranjang setelah checkout berhasil
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$userId'");
    echo json_encode(["status" => "success", "message" => "Order placed successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>