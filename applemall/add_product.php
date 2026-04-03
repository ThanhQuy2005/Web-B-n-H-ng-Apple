<?php
// Kết nối đến MySQL
$conn = new mysqli('localhost', 'root', '', 'db_applemall');

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy dữ liệu từ form
$name = $_POST['name'];
$brand = $_POST['brand'];
$category = $_POST['category'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$colors = $_POST['colors'];
$image = $_POST['image'];

// Kiểm tra và chuyển đổi dữ liệu colors và capacities sang JSON
$colors = !empty($_POST['colors']) ? json_encode(array_map('trim', explode(',', $_POST['colors']))) : json_encode([]); 
$capacities = !empty($_POST['capacities']) ? json_encode(array_map('trim', explode(',', $_POST['capacities']))) : json_encode([]); 


$description = $_POST['description'];

// Kiểm tra xem JSON có hợp lệ không
if (json_last_error() !== JSON_ERROR_NONE) {
    die("Lỗi định dạng JSON: " . json_last_error_msg());
}

// Câu lệnh SQL để chèn dữ liệu
$sql = "INSERT INTO product (name, brand, category, price, stock, colors, capacities, description, image) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

// Chuẩn bị và thực thi
$stmt = $conn->prepare($sql);
// Correct the bind_param to use "s" for JSON data
$stmt->bind_param("sssdsssss", $name, $brand, $category, $price, $stock, $colors, $capacities, $description, $image);


if ($stmt->execute()) {
    echo "Thêm sản phẩm thành công!";
} else {
    echo "Lỗi: " . $stmt->error;
}

// Đóng kết nối
$stmt->close();
$conn->close();
?>