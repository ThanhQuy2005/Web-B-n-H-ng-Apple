<?php
session_start(); // Bắt đầu session

// Kết nối đến MySQL
$conn = new mysqli('localhost', 'root', '', 'db_applemall');

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy ID sản phẩm từ URL
if (isset($_GET['product_id'])) {
    $id = $_GET['product_id'];

    // Câu lệnh SQL để xóa sản phẩm
    $sql = "DELETE FROM product WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Sản phẩm đã được xóa thành công!";
    } else {
        $_SESSION['message'] = "Lỗi: " . $stmt->error;
    }

    // Đóng kết nối
    $stmt->close();
} else {
    $_SESSION['message'] = "ID sản phẩm không hợp lệ.";
}

// Đóng kết nối
$conn->close();

// Chuyển hướng về trang danh sách sản phẩm
header("Location: manager.php");
exit();
?>