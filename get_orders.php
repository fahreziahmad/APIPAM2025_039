<?php
include 'koneksi.php'; // Menggunakan file koneksi yang baru dibuat

$userId = $_GET['user_id'];

// Mengambil riwayat pesanan dari tabel orders
$query = "SELECT * FROM orders WHERE user_id = '$userId' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $orders[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $orders
]);
?>