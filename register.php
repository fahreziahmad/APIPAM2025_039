<?php
header('Content-Type: application/json');
include 'koneksi.php'; // Pastikan nama file koneksi Anda benar

// Menangkap data dari aplikasi Android (POST)
$name     = $_POST['name'];
$email    = $_POST['email'];
$password = $_POST['password']; // Sebaiknya gunakan password_hash() untuk keamanan
$phone    = $_POST['phone'];
$role     = $_POST['role']; // PARAMETER BARU

// Cek apakah email sudah terdaftar
$checkEmail = "SELECT * FROM users WHERE email = '$email'";
$resultCheck = mysqli_query($conn, $checkEmail);

if (mysqli_num_rows($resultCheck) > 0) {
    echo json_encode([
        "status"  => "error",
        "message" => "Email sudah digunakan!"
    ]);
} else {
    // Query INSERT dengan tambahan kolom role
    $query = "INSERT INTO users (name, email, password, phone, role) 
              VALUES ('$name', '$email', '$password', '$phone', '$role')";

    if (mysqli_query($conn, $query)) {
        echo json_encode([
            "status"  => "success",
            "message" => "Registrasi berhasil sebagai $role"
        ]);
    } else {
        echo json_encode([
            "status"  => "error",
            "message" => "Gagal menyimpan data: " . mysqli_error($conn)
        ]);
    }
}
?>