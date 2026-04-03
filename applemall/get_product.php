<?php
// Bật hiển thị lỗi
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Kết nối đến MySQL
$conn = new mysqli('localhost', 'root', '', 'db_applemall');

// Kiểm tra kết nối
if ($conn->connect_error) {
    die(json_encode(["message" => "Kết nối thất bại: " . $conn->connect_error]));
}

// Lấy productId từ tham số GET
$productId = isset($_GET['productId']) ? intval($_GET['productId']) : 0;

if ($productId > 0) {
    // Câu lệnh SQL để lấy dữ liệu sản phẩm theo productId
    $sql = "SELECT * FROM product WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        die(json_encode(["message" => "Lỗi chuẩn bị câu lệnh: " . $conn->error]));
    }

    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Lấy dữ liệu sản phẩm
        $product = $result->fetch_assoc();
        // Trả về dữ liệu dưới dạng JSON
        header('Content-Type: application/json');
        echo json_encode($product);
    } else {
        echo json_encode(["message" => "Sản phẩm không tồn tại."]);
    }

    $stmt->close();
} else {
    echo json_encode(["message" => "ID sản phẩm không hợp lệ."]);
}

// Đóng kết nối
$conn->close();
?>