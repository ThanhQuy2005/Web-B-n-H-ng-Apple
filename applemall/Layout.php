<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- BOOTSTRAP -->
    <link rel="stylesheet"href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"> 
    <title>Layout</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> 
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" type="text/css" href="Poly.css">
    <style>
        .product-list {
          display: grid;
          grid-template-columns: repeat(3, 1fr); 
          gap: 10px;
        }
        .product {
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 10px;
            padding: 10px;
            width: calc(100% - 10px); /* Chiếm 1/3 chiều rộng của khối chứa */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            text-align: center; /* Căn giữa nội dung */
        }
        .product:hover {
            transform: scale(1.02);
        }
        .product img {
            width: 230px; /* Chiều rộng cố định */
            height: 230px; /* Chiều cao cố định */
            display: block; /* Hiển thị block để căn giữa */
            margin: 0 auto; /* Căn giữa hình ảnh */
            border-radius: 5px; /* Bo góc cho hình ảnh */
        }
        .product h3 {
            font-size: 18px;
            margin: 10px 0;
        }
        .product p {
            color: red;
        }
    </style>
</head>
<body>
  <div class="hedding">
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
    <div class="container">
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
            <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><span class="glyphicon glyphicon-list-alt"></span> Danh mục<span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li><a href="#">Macbook</a></li>
                <li><a href="#">iPhone</a></li>
                <li><a href="#">iPad</a></li>
                <li><a href="#">Apple Watch</a></li>
                <li><a href="#">AirPods</a></li>
                <li><a href="#">AirTag</a></li>
                <li><a href="#">Apple TV 4K</a></li>
                <li><a href="#">Phụ kiện</a></li>
              </ul>
            </li>
            <li><a href="lienhe.html"><span class="glyphicon glyphicon-earphone"></span> Liên hệ</a></li>
            <li><a href="gopy.html"><span class="glyphicon glyphicon-envelope"></span> Góp ý</a></li>
            

          <!-- search -->
          <form class="navbar-form navbar-left" id="searchForm">
            <div class="form-group">
                <input type="text" name="query" class="form-control" id="searchInput" placeholder="Bạn cần tìm gì..." required>
            </div>
            <button type="submit" class="btn btn-default">Tra cứu</button>
          </form>

          <ul class="nav navbar-nav navbar-right">
            
            <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><span class="glyphicon glyphicon-user"></span> <span id="usernameDisplay"></span><span class="caret"></span></a>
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
  </div>
  <div class="Layout">
    <div class="container " style = "height: auto">
      
      
      <div class = "row">
        <aside class="col-sm-3">
          <div class = "poly-cart">
            <div class="panel panel-default ">
              <div class="panel-body">
                <img class="col-sm-5" src="images/logo/snapedit_1727852017455.png"/>
                <ul class="col-sm-7" >
                  <span id="count-item" data-count ="0"></span>
                  <p><span id="bit-Item"></span></p>
                  <li><button class="shopping-cart" id="giohang">Xem giỏ hàng</button></li>
                </ul>
              </div>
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
          <div class="panel panel-default">
            <div class="panel-heading">
              <span class = "bi bi-megaphone-fill" ></span>
              <strong> Tin tức mới nhất</strong>
            </div>
            <div class="list-new">
              <marquee direction="up" scrollamount="3" scrolldelay="100" onMouseMove="stop()" onMouseOut="start()">
                <p><a href="https://www.apple.com/vn/newsroom/2024/10/apple-introduces-powerful-new-ipad-mini-built-for-apple-intelligence/"><img src="https://www.apple.com/newsroom/images/2024/10/apple-introduces-powerful-new-ipad-mini-built-for-apple-intelligence/article/Apple-iPad-mini-hero-241015_big.jpg.large.jpg"><u> Apple giới thiệu iPad mini mới cho Apple Intelligence</u></a></p>
                <p><a href="https://www.apple.com/vn/newsroom/2024/10/apple-launches-new-resources-for-teachers-expands-education-grant-program/"><img src="https://www.apple.com/newsroom/images/2024/10/apple-launches-new-resources-for-teachers-expands-education-grant-program/article/Apple-education-initiatives-Santa-Fe-Indian-School-teacher-and-students_big.jpg.large.jpg"><u>Apple giới thiệu các tài nguyên học tập chuyên môn mới dành cho giáo dục toàn cầu</u></a></p>
                <p><a href="https://www.apple.com/vn/newsroom/2024/09/watchos-11-is-available-today/"><img src="https://www.apple.com/newsroom/images/2024/09/watchos-11-is-available-today/article/geo/Apple-watchOS-11-hero-geo_big.jpg.large.jpg"><u>watchOS 11 ra mắt hôm nay</u></a></p>
                <p><a href="https://www.apple.com/vn/newsroom/2024/09/ios-18-is-available-today-making-iphone-more-personal-and-capable-than-ever/"><img src="https://www.apple.com/newsroom/images/2024/09/ios-18-is-available-today-making-iphone-more-personal-and-capable-than-ever/article/Apple-iOS-18-hero_big.jpg.large.jpg"><u>iPhone trở nên cá nhân hóa và đa năng hơn bao giờ hết</u></a></p>
              </marquee>
            </div>
          </div>
        </aside>
          <article class="col-sm-9">
            <!-- Slide-Show -->
            <div class="mySlides">
                <img src="images/banner/16pink.png" width="845" height="250">
              </div>
            <!-- San-Pham -->
            <div class = "col-sm-4 poly-prod" >
              <div class="product-list">
                <?php
                include 'db.php'; // Kết nối cơ sở dữ liệu
                
                // Truy vấn để lấy sản phẩm
                // Truy vấn để lấy sản phẩm
                $sql = "SELECT product_id, name, price, image FROM product"; // Thêm product_id vào truy vấn
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    // Hiển thị từng sản phẩm
                    while($row = $result->fetch_assoc()) {
                        echo '<div class="product" data-product-id="' . htmlspecialchars ($row["product_id"]) . '">'; // Thêm thuộc tính data-product-id
                        echo '<img src="' . htmlspecialchars($row["image"]) . '" alt="' . htmlspecialchars($row["name"]) . '">';
                        echo '<h3>' . htmlspecialchars($row["name"]) . '</h3>';
                        echo '<p>Giá: ' . htmlspecialchars($row["price"]) . ' VNĐ</p>';
                        echo '</div>';
                    }
                } else {
                    echo "Không có sản phẩm nào.";
                }
              ?>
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
    <p>VLU &copy; Apple - Small</p> 
</div>
</footer>
  </div>
  <div class="fixed-icons">
    <!-- ChatBox -->
    <a href="#" class="icon-container"><img src="images/logo/chatbox.png" alt=""></a>
    <a href="https://zalo.me/"><img src="images/logo/Icon_of_Zalo.svg.webp" alt="Zalo"></a>
    <a href="#"><img src="images/logo/facebook.png" alt=""></a>
    <a href="https://messenger.com/"><img src="images/logo/messenger.webp" alt="Messenger"></a>
  </div>
<script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
<script src="Scrip.js"></script>

<script>
    let username = localStorage.getItem("username");
  // Kiểm tra xem username có tồn tại không
  if (username) {
    // Cập nhật nội dung của span với username
    document.getElementById("usernameDisplay").textContent = username;
    hideLink()
    hideLink1()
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
    let link1 = document.getElementById("craccount1");
    // Ẩn phần tử bằng cách thay đổi thuộc tính display
    link1.style.display = "none";
  }
  function hideLink1() {
      // Lấy phần tử <a> theo ID
      let link1 = document.getElementById("craccount1");
      link1.style.display = "none";
  }
    // Lắng nghe sự kiện click cho tất cả các sản phẩm
    document.querySelectorAll('.product').forEach(function(product) {
        product.addEventListener('click', function() {
            // Lấy product_id từ thuộc tính data-product-id
            var productId = this.getAttribute('data-product-id');
            // Lưu product_id vào localStorage
            localStorage.setItem('selectedProductId', productId);
            // Chuyển hướng đến trang sản phẩm chi tiết (ví dụ: product-details.html)
            window.location.href = 'product_info.php'; // Thay đổi thành trang bạn muốn
        });
    });
    
</script>
<script src="search.js"></script>
</body>
</html>

