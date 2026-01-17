<?php
include 'koneksi.php';

header('Content-Type: application/json');

$query = "SELECT * FROM keranjang ORDER BY tanggal_input DESC";
$result = mysqli_query($conn, $query);

$cart_list = array();

while($row = mysqli_fetch_assoc($result)){
    // Konversi tipe data secara manual agar sinkron dengan model Kotlin
    $row['id'] = (int)$row['id'];
    $row['harga'] = (double)$row['harga'];
    $row['ukuran'] = (int)$row['ukuran'];
    $row['jumlah'] = (int)$row['jumlah'];
    $row['total_harga'] = (double)$row['total_harga'];
    
    array_push($cart_list, $row);
}

echo json_encode($cart_list);
?>