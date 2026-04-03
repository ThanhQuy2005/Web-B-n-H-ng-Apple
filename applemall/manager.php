<?php
session_start(); // Bắt đầu session

// Kết nối đến MySQL
$conn = new mysqli('localhost', 'root', '', 'db_applemall');

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Xử lý xóa sản phẩm
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // Câu lệnh SQL để xóa sản phẩm
    $sql = "DELETE FROM product WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Sản phẩm đã được xóa thành công!";
    } else {
        $_SESSION['message'] = "Lỗi: " . $stmt->error;
    }

    // Đóng kết nối
    $stmt->close();

    // Chuyển hướng về trang danh sách sản phẩm
    header("Location: manager.php");
    exit();
}

// Xử lý tìm kiếm
$search = '';
if (isset($_POST['search'])) {
    $search = $_POST['search'];
}

// Lấy danh sách sản phẩm
$sql = "SELECT * FROM product WHERE name LIKE ?";
$stmt = $conn->prepare($sql);
$searchTerm = "%" . $search . "%";
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    
    <link rel="stylesheet" href="manager.css" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show and Hide Div Example</title>
    <script src="https://kit.fontawesome.com/964a251a01.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Thêm thư viện Chart.js -->
    <style>
        .main-content {
            display: none; /* Ẩn tất cả các div khi tải trang */
        }
    </style>
    <script type="module">
        
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.0.1/firebase-app.js";
        import { getDatabase, ref, set, onValue, query, orderByChild, startAfter, limitToFirst, get } from "https://www.gstatic.com/firebasejs/11.0.1/firebase-database.js"; 
        import { getAuth, GoogleAuthProvider, signInWithPopup } from "https://www.gstatic.com/firebasejs/11.0.1/firebase-auth.js";
        import { remove } from "https://www.gstatic.com/firebasejs/11.0.1/firebase-database.js";

       
         // Biến lưu trữ
        let users = [];
        let lastTimestamp = null;
        const limit = 10;
        const firebaseConfig = {
            apiKey : "AIzaSyCMTwuUfgQDz5Rtqm-7iUW2upyf4Ym9q_c" , 
            authDomain : "msgapp-6be20.firebaseapp.com" , 
            databaseURL : "https://msgapp-6be20-default-rtdb.asia-southeast1.firebasedatabase.app" , 
            projectId : "msgapp-6be20" , 
            storageBucket : "msgapp-6be20.firebasestorage.app" , 
            messagingSenderId : "34053619852" , 
            appId : "1:34053619852:web:f4e36d95f8ac386a29bba9" 
        };
    
        const app = initializeApp(firebaseConfig); // Correctly initialize the app
        const database = getDatabase(app); // Get the database instance
        const userListEl = document.getElementById("user-list");
        const searchBar = document.getElementById("search-bar");
        const sortOptions = document.getElementById("sort-options");
        const auth = getAuth(app);
        // Hàm lấy dữ liệu người dùng từ Firebase
        async function fetchUsers() {
            let usersRef = ref(database, "users");  // Create reference to "users" node
            
            if (lastTimestamp) {
                // Use query to order and filter the data
                usersRef = query(usersRef, orderByChild("timestamp"), startAfter(lastTimestamp), limitToFirst(limit));
            } else {
                usersRef = query(usersRef, orderByChild("timestamp"), limitToFirst(limit));
            }

            try {
                const snapshot = await get(usersRef);  // Use `get()` to fetch the data
                const data = snapshot.val();

                if (data) {
                    const newUsers = [];
                    Object.entries(data).forEach(([username, userData]) => {
                        const email = userData.email;
                        const timestamp = userData.timestamp;
                        newUsers.push({ name: username, email: email, timestamp: timestamp });
                    });

                    users = [...users, ...newUsers];
                    lastTimestamp = newUsers[newUsers.length - 1].timestamp;
                    applySortAndRender();
                }
            } catch (error) {
                console.error("Error fetching users:", error);
            }
        }
        

        
        // Hàm render danh sách người dùng
        function renderUserList(userList) {
            userListEl.innerHTML = '';
            userList.forEach(user => {
                const userEl = document.createElement("div");
                userEl.className = "user-item";

                const nameEl = document.createElement("span");
                nameEl.className = "name";
                nameEl.textContent = user.name;

                const dateEl = document.createElement("span");
                dateEl.className = "date";
                const date = new Date(Number(user.timestamp));
                dateEl.textContent = isNaN(date.getTime()) ? "Invalid Date" : date.toLocaleString();

                // Add event listener to show details on click
                userEl.addEventListener("click", () => {
                    renderUserDetail(user);
                });

                userEl.appendChild(nameEl);
                userEl.appendChild(dateEl);
                userListEl.appendChild(userEl);
            });
        }
        function renderUserDetail(user) {
            console.log(user); // Debugging line
            const userDetailEl = document.getElementById("userDetail");
            if (userDetailEl) {
                userDetailEl.innerHTML = `
                    <div class="user-detail">
                        <h3>Chi tiết người dùng</h3>
                        <p><strong>Tên:</strong> ${user.name}</p>
                        <p><strong>Email:</strong> ${user.email}</p>
                        <p><strong>Ngày tạo:</strong> ${new Date(Number(user.timestamp)).toLocaleString()}</p>
                        
                    </div>
                `;

                // Thêm sự kiện cho nút xóa
                document.getElementById("deleteUserBtn").addEventListener("click", () => {
                    deleteUser (user.email);
                });
            } else {
                console.error("userDetail element not found");
            }
        }


        // Hàm sắp xếp và render danh sách theo lựa chọn
        function applySortAndRender() {
            const sortOption = sortOptions.value;

            if (sortOption === "newest") {
                users.sort((a, b) => b.timestamp - a.timestamp); // Sắp xếp từ mới nhất đến cũ nhất
            } else if (sortOption === "oldest") {
                users.sort((a, b) => a.timestamp - b.timestamp); // Sắp xếp từ cũ nhất đến mới nhất
            } else if (sortOption === "alphabetical") {
                users.sort((a, b) => a.name.localeCompare(b.name)); // Sắp xếp theo bảng chữ cái
            }

            renderUserList(users);
        }

        // Chức năng tìm kiếm người dùng
        searchBar.addEventListener("input", () => {
            const searchText = searchBar.value.toLowerCase();
            if (searchText === "") {
                applySortAndRender();
            } else {
                const filteredUsers = users.filter(user => 
                    user.name.toLowerCase().includes(searchText) ||
                    user.email.toLowerCase().includes(searchText)
                );
                renderUserList(filteredUsers);
            }
        });

        // Thay đổi sắp xếp khi chọn trong menu
        sortOptions.addEventListener("change", applySortAndRender);

        // Chức năng cuộn để tải thêm người dùng khi cuộn tới cuối trang
        window.addEventListener("scroll", () => {
            if (window.innerHeight + window.scrollY >= document.body.offsetHeight) {
                fetchUsers();
            }
        });
        // Đọc và đếm số lượng người dùng
        function updateUserCount() {
            const usersRef = ref(database, 'users'); // Reference to the 'users' node
            
            onValue(usersRef, (snapshot) => {
                const users = snapshot.val();
                const userCount = users ? Object.keys(users).length : 0;
                document.getElementById('userCount').textContent = userCount;
            });
        }

        function updateRecentUserCount(hours) {
            const usersRef = ref(database, 'users'); // Giả sử dữ liệu người dùng nằm trong nhánh 'users'
            const now = Date.now();
            const timeLimit = now - (hours * 60 * 60 * 1000); // Tính thời gian giới hạn

            onValue(usersRef, (snapshot) => {
                const users = snapshot.val();
                const recentUserCount = users ? Object.values(users).filter(user => user.timestamp >= timeLimit).length : 0;
                document.getElementById('recentUser  Count').textContent = recentUserCount;
            });
        }

        // Hàm để vẽ biểu đồ
        function drawChart() {
            const usersRef = ref(database, 'users');
            const userCountData = [];
            const timestamps = [];

            // Calculate the timestamp for November 10th, 2024
            const startDate = new Date('2024-11-10T00:00:00Z'); // November 10th, 2024 at midnight UTC
            const startTimestamp = startDate.getTime();

            onValue(usersRef, (snapshot) => {
                const users = snapshot.val();
                if (users) {
                    const userEntries = Object.entries(users);
                    const dailyCounts = {}; // Object to store counts by date

                    userEntries.forEach(([username, userData]) => {
                        const userTimestamp = userData.timestamp;
                        if (userTimestamp >= startTimestamp) { // Only include users from November 10th, 2024 onwards
                            const userDate = new Date(userTimestamp);
                            const formattedDate = userDate.toLocaleDateString(); // Format date as a string

                            // Increment the count for this date
                            if (!dailyCounts[formattedDate]) {
                                dailyCounts[formattedDate] = 0; // Initialize if not already present
                            }
                            dailyCounts[formattedDate] += 1; // Increase count for this date
                        }
                    });

                    // Prepare data for the chart
                    for (const date in dailyCounts) {
                        timestamps.push(date);
                        userCountData.push(dailyCounts[date]);
                    }

                    // Render the chart with the filtered data
                    const ctx = document.getElementById('userChart').getContext('2d');
                    const userChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: timestamps,
                            datasets: [{
                                label: 'Số lượng người dùng',
                                data: userCountData,
                                borderColor: 'rgba(75, 192, 192, 1)',
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                fill: true,
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                }
                            }
                        }
                    });
                }
            });
            window.checkCart = function() {
                const userName = document.getElementById('checkUser Name').value; // Đã sửa ID ở đây
                const userRef = ref(database, 'cart/' + userName);
                const cartList = document.getElementById('cartList');

                cartList.innerHTML = '';

                get(userRef).then((snapshot) => {
                    if (snapshot.exists()) {
                        const cartItems = snapshot.val();
                        for (const product in cartItems) {
                            const item = cartItems[product];
                            const listItem = document.createElement('li');
                            listItem.className = "list-group-item d-flex align-items-center";
                            listItem.innerHTML = `
                                <div style="display:flex; width: 100%;">
                                    <img src="${item.image}" alt="Image of ${item.name}" class="img-thumbnail" style="width: 100px; height: 100px; margin-right: 15px;">
                                    <div style="flex-grow: 1;">
                                        <strong>${item.name}</strong>
                                        <p class="mb-1">Giá: <span class="text-success">${item.price}</span></p>
                                    </div>
                                    <p class="mb-1">Số lượng: <span class="badge badge-primary">${item.quantity}</span></p>
                                    <button style="margin-left: 10px;" class="btn btn-danger btn-sm" onclick="removeItem('${userName}', '${product}')">Xóa</button>
                                </ div>
                            `;
                            cartList.appendChild(listItem);
                        }
                    } else {
                        // Nếu giỏ hàng trống
                        cartList.innerHTML = '<li class="list-group-item">Giỏ hàng trống.</li>';
                    }
                }).catch((error) => {
                    console.error('Error checking cart:', error);
                });
            };
                    
            // Định nghĩa removeItem ở phạm vi toàn cục
            window.removeItem = function(userName, product) {
                const productRef = ref(database, 'cart/' + userName + '/' + product);
                remove(productRef).then(() => {
                    alert('Product removed from cart.');
                    checkCart();
                }).catch((error) => {
                    console.error('Error removing product:', error);
                });
            };

        }
        document.getElementById('bt2').addEventListener('click', function(event) {
            event.preventDefault();
            showDiv('main2');
            fetchUsers(); // Fetch users only when main2 is displayed
        });
        updateUserCount();
        updateRecentUserCount(2);
        drawChart(); // Gọi hàm để vẽ biểu đồ
    </script>


</head>
<body>
    <div class="menu">
        <div style="display: flex;margin-bottom: 5%;">
            <img src="images/logo/logo1.jpg" style="height: 50px;width:70px;margin-top: 5%;">
            <strong style ="font-family:Arial, Helvetica, sans-serif;font-size: 20px;margin-top: 12%;">APPLE MALL</strong>
            
        </div>
        <div class="menu1">
            <a href="#" id="bt1">
                <div class="flex">
                    <i class="fa-solid fa-chart-column" style="margin-left: 7%;margin-right: 3%;margin-top: 7%;font-size: 25px;"></i>
                    <span class="text">Chung</span>
                </div>
            </a>
        </div>
        <div class="menu1">
            <a href="#" id="bt2">
                <div class="flex">
                    <i class="fa-solid fa-user" style="margin-left: 7%;margin-right: 3%;margin-top: 7%;font-size: 25px;"></i>
                    <span class="text">Người dùng</span>
                </div>
            </a>
        </div>
        <div class="menu1">
            <a href="#" id="bt3">
                <div class="flex">
                    <i class="fa-solid fa-cart-shopping" style="margin-left: 7%;margin-right: 3%;margin-top: 7%;font-size: 25px;"></i>
                    <span class="text" >Giỏ hàng</span>
                </div>
            </a>
        </div>
        <div class="menu1">
            <a href="#" id="bt4">
                <div class="flex">
                    <i class="fa-solid fa-box" style="margin-left: 7%;margin-right: 3%;margin-top: 7%;font-size: 25px;"></i>
                    <span class="text">Thêm sản phẩm</span>
                </div>
            </a>
        </div> 
        <div class="menu1">
            <a href="#" id="bt5">
                <div class="flex">
                    <i class="fa-solid fa-box" style="margin-left: 7%;margin-right: 3%;margin-top: 7%;font-size: 25px;"></i>
                    <span class="text">Quản lý sản phẩm</span>
                </div>
            </a>
        </div>
        <div class="menu1">
            <a href="#" id="bt6">
                <div class="flex">
                    <i class="fa-solid fa-box" style="margin-left: 7%;margin-right: 3%;margin-top: 7%;font-size: 25px;"></i>
                    <span class="text">Quản lý đơn hàng</span>
                </div>
            </a>
        </div> 
    </div>
    <div class="content">
        <div class="main-content" id="main1">
            <div style="height:17%;width:100%;display: flex;margin-bottom: 2%;">
                <div style="height: 100%;width: 70%;">
                    <h1 id="greeting" style="font-family:Arial, Helvetica, sans-serif;margin-left:5%">Good , Admin</h1>
                    <h4 style="font-family:Arial, Helvetica, sans-serif;margin-left:5%;font-weight: 100;font-size: 15px;">Nơi quản lý thông tin trang web Apple Mall</h4>
                </div>
                <div style="display:flex;flex-direction: row-reverse;height:100%;width:30%;">
                    <div style="margin-top: 6.7%;margin-left: 2%;margin-right:15%;background-color: #d4d4d4 ; width:25px; height:25px;display:flex;align-items: center;justify-content: center;border-radius: 15px;">
                        <i class="fa-regular fa-calendar"></i>
                    </div>
                    <p style="margin-top:8%;font-family:Arial, Helvetica, sans-serif" id="date-time"></p>
                </div>
            </div>
            <div style="width: 100%;height: 12%;display: flex;flex-direction: column;justify-content: center; align-items: center;">
                <div style="border-top: solid;border-color:#d4d4d4;height:15%;width: 90%;"></div>
                <div id="check" style="display:flex;height:60%;width: 90%;">
                    <div style="display:flex;border-right: solid;border-color:#d4d4d4;width: 33%;">
                        <div style="margin-top: 1%;margin-right: 3%;background-color: #d4d4d4 ; width:50px; height:50px;display:flex;align-items: center;justify-content: center;border-radius: 30px;">
                            <i class="fa-regular fa-user"></i>
                        </div>
                        <div style="display:flex;flex-direction: column;height: 100%;width: 70%;">
                            <strong style="font-family:Arial, Helvetica, sans-serif;margin-bottom: 3.5%;margin-top: 2%;">Số người dùng</strong>
                            <div style="display: flex;">
                                <span style="font-family:Arial, Helvetica, sans-serif;font-size:18px" id="userCount">0</span>
                                <i style="color:#80d1ba;margin-left:5%;margin-right:2%;font-size:25px" class="fa-solid fa-caret-up"></i>
                                <span style="color:#80d1ba;font-family:Arial, Helvetica, sans-serif;font-size :14px;margin-right:1%;margin-top:1.3%">+</span>
                                <span style="color:#80d1ba;font-family:Arial, Helvetica, sans-serif;font-size:14px;margin-right:1.1%;margin-top:1.3%" id="recentUser  Count">0</span>
                                <span style="color:#80d1ba;font-family:Arial, Helvetica, sans-serif;font-size:14px;margin-top:1.3%">Người dùng mới</span>
                            </div>
                        </div>
                    </div>
                    <div style="display:flex;border-right: solid;border-color:#d4d4d4;width: 33%">
                        <div style="margin-left:2%;margin-top: 1%;margin-right: 3%;background-color: #d4d4d4 ; width:50px; height:50px;display:flex;align-items: center;justify-content: center;border-radius: 30px;">
                            <i style="margin-left: 1%;" class="fa-solid fa-box"></i>
                        </div>
                        <div style="display:flex;flex-direction: column;height: 100%;width: 70%;">
                            <strong style="font-family:Arial, Helvetica, sans-serif;margin-bottom: 3.5%;margin-top: 2%;">Số sản phẩm</strong>
                            <div style="display: flex;">
                                <span style="font-family:Arial, Helvetica, sans-serif;font-size:18px">14</span>
                            </div>
                        </div>
                    </div>
                    <div style="display:flex;border-right: solid;border-color:#d4d4d4;width: 33%">
                        <div style="margin-left:2%;margin-top: 1%;margin-right: 3%;background-color: #d4d4d4 ; width:50px; height:50px;display:flex;align-items: center;justify-content: center;border-radius: 30px;">
                            <i style="margin-left: 1%;" class="fa-solid fa-box"></i>
                        </div>
                        <div style="display:flex;flex-direction: column;height: 100%;width: 70%;">
                            <strong style="font-family:Arial, Helvetica, sans-serif;margin-bottom: 3.5%;margin-top: 2%;">member</strong>
                            <div style="display: flex;">
                                <span style="font-family:Arial, Helvetica, sans-serif;font-size:18px">Apple mall</span>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div style="border-bottom: solid;border-color:#d4d4d4;height:15%;width: 90%;"></div>
                
            </div>
            <div id="chart" style="margin-left:5%;display:flex;height:60%;width:100%">
                <canvas id="userChart" style="width:100%; height:80%;"></canvas> <!-- Thêm canvas cho biểu đồ -->
            </div>
        </div>
        <div class="main-content" id="main2" style="display:flex;display: none;">
            <div style="height:100%;width:65%;">
                <div style="display:flex;height:5%;margin-top:2%;margin-left:2%;margin-right: 2%;">
                    <input type="text" id="search-bar" style="height: 100%;width:60%;border-radius: 5px;"placeholder="Tìm kiếm người dùng...">
                    <div style="height: 100%;width: 40%;justify-content: flex-end;display:flex;">
                        <select id="sort-options">
                            <option value="newest">Mới nhất</option>
                            <option value="oldest">Cũ nhất</option>
                            <option value="alphabetical">Theo bảng chữ cái</option>
                        </select>
                    </div>
                </div>
                
                <div style="margin-left:2%;margin-top:5%" id="user-list"></div> 
            </div>
            <div style="height:100%;width:35%;border-left: solid;border-color:#d4d4d4;">
                <div id="userDetail"></div>
            </div>
            
        </div>
        <div class="main-content" id="main3">
            <div class="container" style="height: auto">
                <h2>Enter Username</h2>
                <div class="input-group">
                  <input class="form-control" id="checkUser Name" placeholder="Username" required="" type="text"/>
                  <span class="input-group-btn">
                    <button class="btn btn-primary" onclick="checkCart()">Check Cart</button>
                  </span>
                </div>
                <ul class="list-group mt-3" id="cartList">
                  <!-- Cart items will be displayed here -->
                </ul>
              </div>
        </div>
        <div class="main-content" id="main4">
            <h3>Tải lên ảnh</h3>
            <form id="upload-form">
                <input type="file" id="file-input" accept="image/*" required />
                <button type="submit">Tải lên</button>
            </form>
            <div id="message"></div>
                <form id="product-form" action="add_product.php" method="POST">
                <!-- Tên sản phẩm -->
                <label for="name">Tên sản phẩm:</label>
                <input type="text" id="name" name="name" required>
        
                <!-- Thương hiệu -->
                <label for="brand">Thương hiệu:</label>
                <input type="text" id="brand" name="brand" required>
        
                <!-- Trường ảnh -->
                <label for="image">Ảnh:</label>
                <input type="text" id="image" name="image" required readonly>
        
                <!-- Danh mục -->
                <label for="category">Danh mục:</label>
                <input type="text" id="category" name="category" placeholder="Smartphone, Tablet, Accessories" required>
        
                <!-- Giá -->
                <label for="price">Giá (VND):</label>
                <input type="number" id="price" name="price" step="0.01" required>
        
                <!-- Số lượng -->
                <label for="stock">Số lượng tồn kho:</label>
                <input type="number" id="stock" name="stock" required>
        
                <!-- Màu sắc -->
                <label for="colors">Màu sắc (nhập các màu, phân tách bởi dấu phẩy):</label>
                <input type="text" id="colors" name="colors" placeholder="Ví dụ: Black, White, Blue" required>
        
                <!-- Dung lượng -->
                <label for="capacities">Dung lượng (nhập các tùy chọn, phân tách bởi dấu phẩy):</label>
                <input type="text" id="capacities" name="capacities" placeholder="Ví dụ: 128GB, 256GB, 512GB">
        
                <!-- Mô tả sản phẩm -->
                <label for="description">Mô tả sản phẩm:</label>
                <textarea id="description" name="description" rows="4"></textarea>
        
                <!-- Nút Submit -->
                <button type="submit">Thêm Sản Phẩm</button>
            </form>
        </div>
        <div class="main-content" id="main5">
                <h1>Danh sách sản phẩm</h1>
            <form method="POST">
                <input type="text" name="search" placeholder="Tìm kiếm sản phẩm" value="<?php echo htmlspecialchars($search); ?>">
                <input type="submit" value="Tìm kiếm">
            </form>
            
            <table>
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Thương hiệu</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Tồn kho</th>
                    <th>Màu sắc</th>
                    <th>Hình ảnh</th>
                    <th>Thao tác</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['product_id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['brand']; ?></td>
                        <td><?php echo $row['category']; ?></td>
                        <td><?php echo $row['price']; ?></td>
                        <td><?php echo $row['stock']; ?></td>
                        <td><?php echo implode(', ', json_decode($row['colors'])); ?></td>
                        <td><img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" style="width: 50px; height: auto;"></td>
                        <td>
                            
                            <a href="?action=delete&product_id=<?php echo $row['product_id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');">Xóa</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>

            <?php
            // Đóng kết nối
            $stmt->close();
            $conn->close();
            ?>
        </div>
        <div class="main-content" id="main6">
        <h1>Pending Cart Orders</h1>
            <div id="order-list" class="order-list"></div>
            <div id="order-details" class="order-details" style="display: none;"></div>
        </div>
    </div>
    <script>
        document.getElementById('upload-form').addEventListener('submit', function(event) {
            event.preventDefault(); // Ngăn chặn hành động mặc định của form

            const fileInput = document.getElementById('file-input');
            const file = fileInput.files[0];

            if (file) {
                const formData = new FormData();
                formData.append('file', file);
                formData.append('upload_preset', 'apple-mall'); // Thay thế bằng upload preset của bạn

                // Gửi yêu cầu tải lên Cloudinary
                fetch(`https://api.cloudinary.com/v1_1/dbvrvmsmo/image/upload`, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Tải lên thành công:', data);
                    document.getElementById('message').innerText = 'Tải lên thành công! URL: ' + data.secure_url;
                    document.getElementById('image').value = data.secure_url; // Điền URL vào trường "Ảnh" trong form sản phẩm
                })
                .catch(error => {
                    console.error('Lỗi tải lên:', error);
                    document.getElementById('message').innerText = 'Lỗi tải lên!';
                });
            } else {
                document.getElementById('message').innerText = 'Vui lòng chọn một tệp tin.';
            }
        });

        document.getElementById('product-form').addEventListener('submit', function(event) {
            const imageInput = document.getElementById('image');
            if (!imageInput.value) {
                event.preventDefault(); // Ngăn chặn gửi form nếu trường ảnh trống
                alert('Vui lòng tải lên ảnh trước khi thêm sản phẩm.');
            }
        });
    </script>
    <script>
        // Hàm để ẩn tất cả các div
        function hideAllDivs() {
            const divs = document.querySelectorAll('.main-content');
            divs.forEach(div => {
                div.style.display = 'none';
            });
        }

        function showDiv(divId) {
            hideAllDivs(); // Ẩn tất cả các div trước
            if(divId=="main2"){
                document.getElementById(divId).style.display = 'flex'; // Hiện div tương ứng
            }
            else{
                document.getElementById(divId).style.display = 'block'; // Hiện div tương ứng
            }
                
        }

        // Thêm sự kiện click cho các nút
        document.getElementById('bt1').addEventListener('click', function(event) {
            event.preventDefault(); // Ngăn chặn hành vi mặc định của liên kết
            showDiv('main1');
        });

        document.getElementById('bt2').addEventListener('click', function(event) {
            event.preventDefault(); // Ngăn chặn hành vi mặc định của liên kết
            showDiv('main2');
        });

        document.getElementById('bt3').addEventListener('click', function(event) {
            event.preventDefault(); // Ngăn chặn hành vi mặc định của liên kết
            showDiv('main3');
        });

        document.getElementById('bt4').addEventListener('click', function(event) {
            event.preventDefault(); // Ngăn chặn hành vi mặc định của liên kết
            showDiv('main4');
        });
        document.getElementById('bt5').addEventListener('click', function(event) {
            event.preventDefault(); // Ngăn chặn hành vi mặc định của liên kết
            showDiv('main5');
        });
        document.getElementById('bt6').addEventListener('click', function(event) {
            event.preventDefault(); // Ngăn chặn hành vi mặc định của liên kết
            showDiv('main6');
        });
    </script>
    <script type="module" src="manager.js"></script>
</body>
</html>