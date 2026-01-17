<?php
include 'koneksi.php';
header('Content-Type: application/json');

// Menangkap data dari Android
$id          = $_POST['id'] ?? '';
$name        = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
$price       = $_POST['price'] ?? 0;
$description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
$stock       = $_POST['stock'] ?? 0;
$category    = mysqli_real_escape_string($conn, $_POST['category'] ?? '');

if (!empty($id)) {
    // Query untuk memperbarui seluruh informasi sepatu
    $query = "UPDATE products SET 
              name='$name', 
              price='$price', 
              description='$description', 
              stock='$stock', 
              category='$category' 
              WHERE id='$id'";

    if(mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success", "message" => "Update Berhasil"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID tidak ditemukan"]);
}
?>