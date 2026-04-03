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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- BOOTSTRAP -->
    <link rel="stylesheet"href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"> 
    <title>Layout</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> 
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <script>
      
        document.addEventListener('DOMContentLoaded', function() {
            // Lấy selectedProductId từ localStorage
            const selectedProductId = localStorage.getItem('selectedProductId');
            // Nếu selectedProductId không null, bạn có thể gửi nó đến server
            if (selectedProductId) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'product_info.php'; // Thay đổi thành tên file PHP của bạn

                const hiddenField = document.createElement('input');
                hiddenField.type = 'hidden';
                hiddenField.name = 'productId'; // Vẫn giữ tên này để PHP xử lý
                hiddenField.value = selectedProductId;

                form.appendChild(hiddenField);
                document.body.appendChild(form);
                form.submit(); // Gửi form

                // Xóa selectedProductId khỏi localStorage sau khi gửi
                localStorage.removeItem('selectedProductId');
            }
        });
        
    </script>
    
    <style>
      .attribute {
          display: inline-block;
          margin: 5px;
          padding: 5px 10px;
          border: 1px solid #ddd;
          border-radius: 3px;
          background-color: #f9f9f9;
          cursor: pointer; /* Con trỏ trở thành hình bàn tay khi di chuột qua nút */
          transition: background-color 0.3s, font-weight 0.3s; /* Hiệu ứng chuyển màu và độ đậm */
      }

      .attribute:hover {
          background-color: #e0e0e0; /* Thay đổi màu nền khi di chuột qua */
      }

      /* Hiển thị radio button khi nhấn vào label */
      input[type="radio"]:checked + label {
          background-color: #cce5ff; /* Màu nền khi được chọn */
          border-color: #007bff; /* Đổi màu viền khi được chọn */
          font-weight: bold; /* In đậm chữ khi được chọn */
          color: #007bff; /* Thay đổi màu chữ khi được chọn */
      }

      /* Để đảm bảo rằng label thay đổi khi radio button được chọn */
      input[type="radio"]:checked + .attribute {
          background-color: #cce5ff; /* Màu nền khi được chọn */
          border-color: #007bff; /* Đổi màu viền khi được chọn */
          font-weight: bold; /* In đậm chữ khi được chọn */
          color: #007bff; /* Thay đổi màu chữ khi được chọn */
      }
    </style>
    <script>
    function buyNow() {
        const selectedProducts = [];
        const productId = document.getElementById("id_sanpham").innerText; // ID sản phẩm
        const productName = document.getElementById('product-name').innerText; // Tên sản phẩm
        const productPrice = document.getElementById('product-price').innerText; // Giá sản phẩm
        const productImage = document.getElementById('product-image').getAttribute("src"); // Liên kết ảnh sản phẩm
        const selectedColor = document.querySelector('input[name="color"]:checked');
        const selectedCapacity = document.querySelector('input[name="capacity"]:checked');

          // Kiểm tra xem người dùng đã chọn màu sắc và dung lượng chưa
          if (!selectedColor || !selectedCapacity) {
              alert('Vui lòng chọn màu sắc và dung lượng trước khi thêm vào giỏ hàng!');
              return; // Dừng hàm nếu chưa chọn đầy đủ
          }
        // Lưu thông tin sản phẩm vào localStorage
        const productData = {
            id: `${productId}_${selectedColor.value}_${selectedCapacity.value}`,
            name: `${productName} ${selectedColor.value} ${selectedCapacity.value}`,
            price: productPrice,
            quantity: 1, // Số lượng mặc định là 1
            image: productImage
        };
        selectedProducts.push(productData);

        localStorage.setItem('selectedProducts', JSON.stringify(selectedProducts)); // Lưu thông tin sản phẩm vào localStorage

        // Chuyển đến trang selected_products.html
        window.location.href = 'selected_products.html'; // Đường dẫn đến trang mới
      }
  </script>
    <script type="module">
      // Import Firebase App và Database
      import { initializeApp } from 'https://www.gstatic.com/firebasejs/9.6.1/firebase-app.js';
      import { getDatabase, ref, set, get } from 'https://www.gstatic.com/firebasejs/9.6.1/firebase-database.js';

      // Cấu hình Firebase
      const firebaseConfig = {
          apiKey: "AIzaSyCMTwuUfgQDz5Rtqm-7iUW2upyf4Ym9q_c",
          authDomain: "msgapp-6be20.firebaseapp.com",
          databaseURL: "https://msgapp-6be20-default-rtdb.asia-southeast1.firebasedatabase.app",
          projectId: "msgapp-6be20",
          storageBucket: "msgapp-6be20.firebasestorage.app",
          messagingSenderId: "34053619852",
          appId: "1:34053619852:web:f4e36d95f8ac386a29bba9"
      };
     
      function updateUsernameDisplay() {
          const username = localStorage.getItem('username');
          const usernameDisplay = document.getElementById('usernameDisplay');
          if (username) {
              usernameDisplay.textContent = `${username}`; // Cập nhật nội dung của span
          } else {
              usernameDisplay.textContent = 'Đăng nhập'; // Hiển thị thông báo nếu chưa đăng nhập
          }
      }
      window.onload = function() {
          updateUsernameDisplay();
      };
      // Khởi tạo Firebase
      const app = initializeApp(firebaseConfig);
      const database = getDatabase(app);

      function showProductId() {
            // Lấy product_id từ localStorage

            var productId = localStorage.getItem('selectedProductsList');
            
            if (productId) {
                // Hiển thị thông báo
                log(productId);
                // Xóa product_id khỏi localStorage sau khi hiển thị
            } else {
                alert("Không có sản phẩm nào được chọn.");
            }
        }
        window.addProduct = function() {
          const userName = localStorage.getItem('username'); // Lấy tên người dùng từ localStorage
          if (!userName) {
              // Nếu không có tên người dùng, hiển thị thông báo yêu cầu đăng nhập
              alert('Bạn cần đăng nhập trước khi thêm sản phẩm vào giỏ hàng!');
              return; // Dừng hàm nếu chưa đăng nhập
          }

          const productId1 = document.getElementById("id_sanpham").innerText;
          
          const productName = document.getElementById('product-name').innerText; // Tên sản phẩm
          const productPrice = document.getElementById('product-price').innerText; // Giá sản phẩm
          const productImage = document.getElementById('product-image').getAttribute("src"); // Liên kết ảnh sản phẩm

          // Lấy màu sắc và dung lượng đã chọn
          const selectedColor = document.querySelector('input[name="color"]:checked');
          const selectedCapacity = document.querySelector('input[name="capacity"]:checked');
          const productId = `${productId1}_${selectedColor.value}_${selectedCapacity.value}`
          // Kiểm tra xem người dùng đã chọn màu sắc và dung lượng chưa
          if (!selectedColor || !selectedCapacity) {
              alert('Vui lòng chọn màu sắc và dung lượng trước khi thêm vào giỏ hàng!');
              return; // Dừng hàm nếu chưa chọn đầy đủ
          }

          // Tạo đối tượng sản phẩm với tên mới bao gồm màu sắc và dung lượng
          const productData = {
              name: `${productName} ${selectedColor.value} ${selectedCapacity.value}`, // Thay đổi tên sản phẩm
              price: productPrice,
              quantity: 1, // Mặc định số lượng là 1
              image: productImage // Thêm liên kết ảnh vào đối tượng sản phẩm
          };

          // Kiểm tra xem người dùng đã tồn tại hay chưa
          const userRef = ref(database, 'cart/' + userName);
          get(userRef).then((snapshot) => {
              if (snapshot.exists()) {
                  // Nếu giỏ hàng đã tồn tại
                  const cartItems = snapshot.val();
                  if (cartItems[productId]) {
                      // Nếu sản phẩm đã có trong giỏ hàng, tăng số lượng
                      cartItems[productId].quantity += 1;
                      set(ref(database, 'cart/' + userName + '/' + productId), cartItems[productId])
                      .then(() => {
                          alert('Sản phẩm đã được cộng dồn vào giỏ hàng của ' + userName + '!');
                      }).catch((error) => {
                          console.error('Lỗi khi cập nhật số lượng sản phẩm:', error);
                      });
                  } else {
                      // Nếu sản phẩm chưa có trong giỏ hàng, thêm sản phẩm mới
                      set(ref(database, 'cart/' + userName + '/' + productId), productData)
                      .then(() => {
                          alert('Sản phẩm đã được thêm vào giỏ hàng của ' + userName + '!');
                      }).catch((error) => {
                          console.error('Lỗi khi thêm sản phẩm:', error);
                      });
                  }
              } else {
                  // Nếu giỏ hàng chưa tồn tại, tạo giỏ hàng mới và thêm sản phẩm
                  set(userRef, {
                      [productId]: productData
                  }).then(() => {
                      alert('Giỏ hàng đã được tạo và sản phẩm đã được thêm vào giỏ hàng của ' + userName + '!');
                  }).catch((error) => {
                      console.error('Lỗi khi tạo giỏ hàng:', error);
                  });
              }
          }).catch((error) => {
              console.error('Lỗi khi kiểm tra giỏ hàng:', error);
          });
      };
  </script>
</head>
<body>
  <!-- Header -->
  <header class="container" >
    <a href="Layout.php"><img class = "pull-right" src="images/logo/logo1.jpg" width="200" height="130"/><a></a>
    <div class="Shopping-mall">
        <h1>APPLE - MALL</h1>
        <h5>cửa hàng trực tuyến của apple</h5>
    </div>
  </header>
  <!-- Navbar -->
  <nav class="navbar navbar-inverse">
    <div class="container" style="margin-right: 30px;">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
        </div>
        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
          <ul class="nav navbar-nav">
            <a class="navbar-brand" href="Layout.php"><span class="bi bi-apple"></span> Trang chủ </a>
            <li><a href="#"><span class="glyphicon glyphicon-list-alt"></span> Danh mục</a></li>
            <li><a href="lienhe.html"><span class="glyphicon glyphicon-earphone"></span> Liên hệ</a></li>
            <li><a href="gopy.html"><span class="glyphicon glyphicon-envelope"></span> Góp ý</a></li>
            
          
          <ul class="nav navbar-nav navbar-right">
            
            <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><span class="glyphicon glyphicon-user"></span><span id="usernameDisplay"></span><span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li><a id="craccount" href="login.html">Đăng nhập</a></li>
                <li><a id="craccount1" href="login.html">Đăng ký tài khoản</a></li>
                <li role="separator" class="divider"></li>
                <li><a id="clear-username" href="#">Đăng xuất</a></li>
                <li><a href="getpass.html">Đổi mật khẩu</a></li>
              </ul>
            </li>
          </ul>
        </div><!-- /.navbar-collapse -->
      </div><!-- /.container-fluid -->
  </nav>
        <div class = "container">
          <aside class="col-sm-3">
            <div class = "poly-cart">
              <div class="panel panel-default">
                
              </div>
            </div> 
            <div class="panel panel-default">
              <div class="panel-body">
                <form>
                  <input placeholder="Nhập tên sản phẩm..." class="form-control"/>
                </form>
              </div>
            </div> 
            <div class="panel panel-default">
              <div class="panel-heading">
                <span class = "glyphicon glyphicon-th-list"></span>
                <strong> Danh mục</strong>
              </div>
              <div class="list-group">
                <a href="#" class="list-group-item">Macbook</a>
                <a href="#" class="list-group-item">iPhone</a>
                <a href="#" class="list-group-item">iPad</a>
                <a href="#" class="list-group-item">Apple Watch</a>
                <a href="#" class="list-group-item">AirPods</a>
                <a href="#" class="list-group-item">AirTag</a>
                <a href="#" class="list-group-item">Apple TV 4K</a>
                <a href="#" class="list-group-item">Phụ kiện</a>
              </div>
            </div>
          </aside>
         
            <article class="col-sm-9">
              <div class="container-SP">
                <!-- hình ảnh sản phẩm -->
                <div class="left-column">
                    <!-- Hình ảnh sản phẩm -->
                     <div class="product">
                        <div class="product-image">
                            <img id="product-image" src="<?php echo htmlspecialchars($row["image"]); ?>" alt="<?php echo htmlspecialchars($row["name"]); ?>">
                        </div>
                     </div>
                     <img src="images\Screenshot 2024-10-07 190951.png">
                </div>
                
                <!-- Cột bên phải chứa thông tin sản phẩm -->
                <div class="right-column">
                    <!-- Thông tin sản phẩm -->
                    <h1 id="product-name"><?php echo htmlspecialchars($row["name"]); ?></h1>
                    <strong id="id_sanpham" style="display: none;"><?php echo htmlspecialchars($productId); ?></strong>
                    <div class="price">
                        <span id="product-price" class="final-price"><?php echo htmlspecialchars($row["price"]); ?>đ</span>

                    </div>
                    <div class="rating">
                        ★★★★★
                    </div>
        
                    <!-- Dung lượng sản phẩm -->
                    <div class="attributes">
                        <h4>Màu sắc:</h4>
                        <?php
                        // Phân tích chuỗi JSON của color
                        $colors = json_decode($row["colors"], true);
                        if (is_array($colors)) {
                            foreach ($colors as $index => $color) {
                                // Tạo id cho mỗi radio button
                                $color_id = 'color_' . $index;
                                echo '<input type="radio" id="' . $color_id . '" name="color" value="' . htmlspecialchars($color) . '" style="display: none;">'; // Ẩn radio button
                                echo '<label class="attribute" for="' . $color_id . '" style="cursor: pointer;">' . htmlspecialchars($color) . '</label>';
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
                            foreach ($capacities as $index => $capacity) {
                                // Tạo id cho mỗi radio button
                                $capacity_id = 'capacity_' . $index;
                                echo '<input type="radio" id="' . $capacity_id . '" name="capacity" value="' . htmlspecialchars($capacity) . '" style="display: none;">'; // Ẩn radio button
                                echo '<label class="attribute" for="' . $capacity_id . '" style="cursor: pointer;">' . htmlspecialchars($capacity) . '</label>';
                            }
                        }
                        ?>
                    </div>
        
                    <!-- Nút mua hàng và trả góp -->
                    <div class="buy-options">
                        <button type="submit" class="buy-now" onclick="buyNow()">Mua ngay</button>
                        <button onclick="addProduct()" class="giohang"><i class="bi bi-cart-plus"></i></button>
                    </div>
                    
                    <div>
                      <img src="images\Screenshot 2024-10-07 184637.png">
                    </div>
                </div>
            </div>
          </article>
          
        </div>
    </div>
      <!-- Footer -->
      <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3><b>Giới thiệu Apple Mall</b></h3>
                <ul>
                    <li><a href="#">Giới thiệu Chung</a></li>
                    <li><a href="#">Hướng dẫn mua hàng Online</a></li>
                    <li><a href="#">Hình thức thanh toán</a></li>
                    <li><a href="#">Quy trình giao hàng</a></li>
                    <li><a href="#">Quy định sao lưu dữ liệu</a></li>
                    <li><a href="#">Tuyển dụng</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3><b>Các chính sách</b></h3>
                <ul>
                    <li><a href="#">Chính sách bảo hành</a></li>
                    <li><a href="#">Chính sách đổi trả</a></li>
                    <li><a href="#">Trả góp 0% lãi suất</a></li>
                    <li><a href="#">Đổi cũ lấy mới</a></li>
                    <li><a href="#">Chính sách bảo mật</a></li>
                    <li><a href="#">Câu hỏi thường gặp</a></li>
                    <li><a href="#">Điều khoản sử dụng</a></li>
                </ul>
            </div>

            <div class="footer-section contact-info">
                <h3><b>Thông tin liên hệ</b></h3>
                <p>Mua hàng: <strong>1900.xx.xx.xx</strong> (8h00 - 21h30)</p>
                <p>Bảo hành: <strong>1900.xx.xx.xx</strong> (9h00 - 18h30)</p>
                <p>Khếu nại: <strong>1900.xx.xx.xx</strong></p>
                <p>Hợp tác kinh doanh: <strong>1900.xx.xx.xx</strong></p>
                <p>Email: <strong>XXX.com</strong></p>
            </div>

            <div class="footer-section social">
                <h3><b>Kết nối với chúng tôi</b></h3>
                <div class="social-icons">
                    <a href="#"><img src="images\logo\facebook.png" alt="Facebook"></a>
                    <a href="#"><img src="images\logo\tiktok.png" alt="TikTok"></a>
                    <a href="#"><img src="images\logo\instagram.png" alt="Instagram"></a>
                    <a href="#"><img src="images\logo\image_159.png" alt="Zalo"></a>
                </div>
                <h3><b>Chứng nhận</b></h3>
                <div class="website-links">
                  <img src="images\logo\thuong_hieu_manh_2013_icon_b56f772475.svg" alt="CN1">
                  <img src="images\logo\da_thong_bao_bo_cong_thuong_icon_64785fb3f7.svg" alt="CN2">
                </div>
                <h3><b>Phương Thức Thanh Toán</b></h3>
                <div class="payment-methods">
                    <img src="images\logo\visa_icon_a6c024d37b.svg" alt="Visa">
                    <img src="images\logo\mastercard_icon_e336a980d8.svg" alt="matercard">
                    <img src="images\logo\jcb_icon_535e51317a.svg" alt="JCB">
                    <img src="images\logo\vnpay_icon_ba16ea588c.svg" alt="QR VN-Pay">
                    <img src="images\logo\zalopay_icon_f54e43f9b4.svg" alt="ZaloPay">
                    <img src="images\logo\Property_1_apple_pay_icon_8ed897d7bb.svg" alt="Apple Pay">
                </div>
            </div>
        </div>
    </footer>
    <footer class="panel panel-default">
      <div class = "panel-heading text-center"> 
          <p>VLU &copy; 2024</p> 
      </div>
  </footer>
<script>
  let username = localStorage.getItem("username");

// Kiểm tra xem username có tồn tại không
if (username) {
  // Cập nhật nội dung của span với username
  document.getElementById("usernameDisplay").textContent = username;
  hideLink()
} else {
  // Nếu không có username, có thể hiển thị một thông báo mặc định
  document.getElementById("usernameDisplay").textContent = "Đăng nhập";
  
  
}
document.getElementById('clear-username').addEventListener('click', () => {
  // Xóa username khỏi localStorage
  localStorage.removeItem('username');
  location.reload();
});
function hideLink() {
  // Lấy phần tử <a> theo ID
  let link = document.getElementById("craccount");
  let link1 = document.getElementById("craccount1");
  // Ẩn phần tử bằng cách thay đổi thuộc tính display
  link.style.display = "none";
  link1.style.display = "none";
}
</script>
</body>
</html>
<?php
$conn->close(); // Đóng kết nối
?>