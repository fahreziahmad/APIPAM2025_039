<?php
// PERBAIKAN: Gunakan nama file yang sama dengan register.php
include 'koneksi.php'; 
header('Content-Type: application/json');

// Sisa kode login tetap sama...

// Mengambil data input (Bisa berupa Nama, Email, atau Phone dari Android)
$identity = $_POST['name'] ?? ''; 
$password = $_POST['password'] ?? '';

// Keamanan: Gunakan real_escape_string untuk mencegah SQL Injection sederhana
$safe_identity = mysqli_real_escape_string($conn, $identity);
$safe_password = mysqli_real_escape_string($conn, $password);

// Query diperbarui: Mengecek kolom name, email, ATAU phone
$query = "SELECT id, name, role FROM users 
          WHERE (name = '$safe_identity' OR email = '$safe_identity' OR phone = '$safe_identity') 
          AND password = '$safe_password'";

$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    
    // Kirim respon sukses ke Android
    echo json_encode([
        "status" => "success",
        "role" => $user['role'], 
        "user" => $user
    ]);
} else {
    // Jika gagal, kirim kode 401 (Unauthorized)
    http_response_code(401);
    echo json_encode([
        "status" => "error", 
        "message" => "Login gagal! Periksa kembali Nama/Email dan Password Anda."
    ]);
}
?>