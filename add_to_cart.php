<?php
include 'koneksi.php';

// Cek apakah data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_sepatu = $_POST['nama_sepatu'];
    $harga       = $_POST['harga'];
    $ukuran      = $_POST['ukuran'];
    $jumlah      = $_POST['jumlah'];
    $total_harga = $harga * $jumlah;

    $query = "INSERT INTO keranjang (nama_sepatu, harga, ukuran, jumlah, total_harga) 
              VALUES ('$nama_sepatu', '$harga', '$ukuran', '$jumlah', '$total_harga')";

    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success", "message" => "Berhasil ditambah ke keranjang"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
}
?>