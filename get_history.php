<?php
header('Content-Type: application/json');
include 'koneksi.php';

$userId = $_GET['user_id'];

// Gunakan 'AS' agar nama kolom database sesuai dengan variabel di Order.kt
$query = "SELECT 
            id, 
            user_id AS userId, 
            total AS totalPrice, 
            status, 
            method AS paymentMethod, 
            created_at AS createdAt,
            shipping_address AS shippingAddress,
            order_number AS orderNumber
          FROM orders 
          WHERE user_id = '$userId' 
          ORDER BY created_at DESC";

$result = mysqli_query($conn, $query);
$orders = [];

while ($row = mysqli_fetch_assoc($result)) {
    // Pastikan tipe data angka dikonversi dengan benar
    $row['id'] = (int)$row['id'];
    $row['userId'] = (int)$row['userId'];
    $row['totalPrice'] = (float)$row['totalPrice'];
    $orders[] = $row;
}

echo json_encode($orders);
?>