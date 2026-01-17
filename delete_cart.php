<?php
include 'koneksi.php';

$id = $_POST['id']; // ID unik dari tabel keranjang

$query = "DELETE FROM keranjang WHERE id = '$id'";

if(mysqli_query($conn, $query)){
    echo json_encode(["status" => "success", "message" => "Item berhasil dihapus"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menghapus item"]);
}
?>