<?php
include 'db.php'; // Kết nối cơ sở dữ liệu

// Khởi tạo biến lỗi và sản phẩm
$error = "";
$row = null;

// Xử lý khi người dùng nhập productId
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = isset($_POST['productId']) ? intval($_POST['productId']) : 0;

    if ($productId > 0) {
        // Truy vấn sản phẩm theo productId
        $sql = "SELECT name, price, image, brand, capacities, colors FROM product WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $productId); // Gán productId vào truy vấn
        $stmt->execute();
        $result = $stmt->get_result();

        // Kiểm tra kết quả
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc(); // Lấy dữ liệu của sản phẩm
        } else {
            $error = "Không tìm thấy sản phẩm nào với ID: $productId.";
        }
    } else {
        $error = "Vui lòng nhập một ID sản phẩm hợp lệ.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm sản phẩm</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
            text-align: center;
        }
        .product {
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 20px auto;
            padding: 20px;
            width: 50%; /* Chiều rộng khối sản phẩm */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .product img {
            width: 300px;
            height: 300px;
            margin: 0 auto;
            border-radius: 5px;
        }
        .product h3 {
            font-size: 24px;
            margin: 10px 0;
        }
        .product p {
            color: #333;
        }
        .error {
            color: red;
            margin-top: 20px;
        }
        .attributes {
            margin-top: 10px;
        }
        .attribute {
            display: inline-block;
            margin: 5px;
            padding: 5px 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

<h1>Tìm kiếm sản phẩm</h1>

<!-- Hiển thị kết quả -->
<div class="container">
    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php elseif ($row): ?>
        <div class="product">
            <img src="<?php echo htmlspecialchars($row["image"]); ?>" alt="<?php echo htmlspecialchars($row["name"]); ?>">
            <h3><?php echo htmlspecialchars($row["name"]); ?></h3>
            <p>Giá: <?php echo htmlspecialchars($row["price"]); ?> VNĐ</p>
            <p>Thương hiệu: <?php echo htmlspecialchars($row["brand"]); ?></p>
            <p>Dung lượng: <?php echo htmlspecialchars($row["capacities"]); ?></p>

            <div class="attributes">
                <h4>Màu sắc:</h4>
                <?php
                // Phân tích chuỗi JSON của color
                $colors = json_decode($row["colors"], true);
                if (is_array($colors)) {
                    foreach ($colors as $color) {
                        echo '<span class="attribute">' . htmlspecialchars($color) . '</span>';
                    }
                }
                ?>
            </div>

            <div class="attributes">
                <h4>Dung lượng:</h4>
                <?php
                // Phân tích chuỗi JSON của capacities
 $capacities = json_decode($row["capacities"], true);
                if (is_array($capacities)) {
                    foreach ($capacities as $capacity) {
                        echo '<span class="attribute">' . htmlspecialchars($capacity) . '</span>';
                    }
                }
                ?>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>

<?php
$conn->close(); // Đóng kết nối
?>