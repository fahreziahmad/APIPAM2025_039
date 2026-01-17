<?php
include 'koneksi.php';

$id = $_POST['id'];
$quantity = $_POST['quantity'];

$query = "UPDATE cart SET quantity = '$quantity' WHERE id = '$id'";

if (mysqli_query($conn, $query)) {
    echo json_encode(["status" => "success", "message" => "Cart Updated"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>