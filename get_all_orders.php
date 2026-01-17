<?php
include 'koneksi.php';
// Mengambil semua order dan menggabungkan dengan nama user
$query = "SELECT orders.*, users.name as user_name FROM orders 
          JOIN users ON orders.user_id = users.id 
          ORDER BY orders.created_at DESC";
$result = mysqli_query($conn, $query);
$data = array();
while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}
echo json_encode(["status" => "success", "data" => $data]);
?>