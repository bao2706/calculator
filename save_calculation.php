<?php
// Cấu hình kết nối Database
$host = '127.0.0.1'; // Hoặc localhost
$dbname = 'yse_pos'; // Tên database bạn vừa tạo
$username = 'root';  // Tên đăng nhập database (thường là root trên XAMPP)
$password = '';      // Mật khẩu database (để trống nếu dùng XAMPP mặc định)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Kiểm tra xem có nhận được dữ liệu POST không
    if (isset($_POST['item_id']) && isset($_POST['result'])) {
        
        $item_id = $_POST['item_id'];
        $result = $_POST['result'];


        $sql = "INSERT INTO sales (item_id, amount) VALUES (:item_id, :amount)";
        $stmt = $pdo->prepare($sql);
        
        // Gắn dữ liệu và thực thi
        $stmt->bindParam(':item_id', $item_id);
        $stmt->bindParam(':amount', $result);
        $stmt->execute();

        echo "!";
    } else {
        http_response_code(400); // Lỗi Bad Request
        echo "データがない。";
    }

} catch(PDOException $e) {
    http_response_code(500); // Lỗi Server
    echo "エラー " . $e->getMessage();
}
?>