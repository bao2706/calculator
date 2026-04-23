<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$dbname = "calculator_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) { die("Kết nối thất bại"); }

// Nhận dữ liệu từ JavaScript
$item_id    = $_POST['item_id'] ?? '';
$quantity   = $_POST['quantity'] ?? 0;
$result     = $_POST['result'] ?? '';
$expression = $_POST['expression'] ?? '';

if (!empty($item_id) && !empty($result)) {
    $stmt = $conn->prepare("INSERT INTO calculations (item_id, quantity, result, expression) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $item_id, $quantity, $result, $expression);
    
    if ($stmt->execute()) {
        echo "Thành công";
    } else {
        echo "Lỗi SQL: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>