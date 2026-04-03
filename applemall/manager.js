import { getDatabase, ref, onValue, set } from "https://www.gstatic.com/firebasejs/11.0.1/firebase-database.js";

// Khởi tạo cơ sở dữ liệu
const db = getDatabase();

// Lấy ngày tháng năm và giờ
var today = new Date();
var monthNames = [
  "January", "February", "March", "April", "May", "June",
  "July", "August", "September", "October", "November", "December"
];

// Chuyển đổi ngày tháng năm
var day = today.getDate();
var month = today.getMonth(); // Lấy tháng (số từ 0-11)
var year = today.getFullYear();

// Ghép chuỗi ngày, tháng (dạng chữ) và năm
var dateTime = `${day} ${monthNames[month]} ${year}`;

// Hiển thị ngày giờ trong phần tử có id="date-time"
document.getElementById('date-time').innerHTML = dateTime;
var now = new Date();
var hours = now.getHours();
var greetingText;

// Xác định buổi trong ngày
if (hours < 12) {
    greetingText = "Good Morning";
} else if (hours < 18) {
    greetingText = "Good Afternoon";
} else {
    greetingText = "Good Evening";
}

// Cập nhật nội dung của thẻ h1
document.getElementById("greeting").innerHTML = greetingText + ", Admin";


function formatTimestamp(timestamp) {
    const date = new Date(timestamp);
    const options = {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false // Chọn 12 giờ hoặc 24 giờ
    };
    return date.toLocaleString('vi-VN', options); // Định dạng theo ngôn ngữ Việt Nam
}

function fetchOrders() {
    const orderList = document.getElementById('order-list');
    orderList.innerHTML = 'Loading orders...';

    const ordersRef = ref(db, 'pending-cart');

    onValue(ordersRef, (snapshot) => {
        const orders = snapshot.val();
        orderList.innerHTML = '';

        for (const [key, value] of Object.entries(orders)) {
            const timestamp = key.split('_')[1]; // Giả sử timestamp nằm ở vị trí thứ hai
            const formattedDate = formatTimestamp(Number(timestamp)); // Chuyển đổi timestamp thành số

            const orderElement = document.createElement('div');
            orderElement.className = 'order';
            orderElement.textContent = `${key.split('_')[0]} (Ngày: ${formattedDate})`;
            orderElement.addEventListener('click', () => showOrderDetails(key, value));
            orderList.appendChild(orderElement);
        }
    });
}

function showOrderDetails(orderId, orderData) {
    const orderDetails = document.getElementById('order-details');
    orderDetails.style.display = 'block';
    orderDetails.innerHTML = '';

    const info = orderData.info || {};
    const infoDiv = document.createElement('div');
    infoDiv.className = 'info';
    infoDiv.innerHTML = `
        <strong>Address:</strong> ${info.address || 'N/A'}<br>
        <strong>Phone Number:</strong> ${info.phoneNumber || 'N/A'}
    `;
    orderDetails.appendChild(infoDiv);

    for (const [productId, productData] of Object.entries(orderData)) {
        if (productId === 'info') continue;

        const productDiv = document.createElement('div');
        productDiv.className = 'product';
        productDiv.innerHTML = `
            <strong>Product Name:</strong> ${ productData.productName || 'N/A'}<br>
            <strong>Price:</strong> ${productData.price || 'N/A'}<br>
            <strong>Quantity:</strong> ${productData.quantity || 'N/A'}
        `;
        orderDetails.appendChild(productDiv);
    }

    // Thêm nút xóa vào phần chi tiết
    const deleteButton = document.createElement('button');
    deleteButton.textContent = 'Xóa Đơn Hàng';
    deleteButton.addEventListener('click', () => deleteOrder(orderId));

    orderDetails.appendChild(deleteButton); // Thêm nút xóa vào phần chi tiết
}

function deleteOrder(orderId) {
    const orderRef = ref(db, `pending-cart/${orderId}`);
    set(orderRef, null) // Xóa đơn hàng
        .then(() => {
            console.log('Đơn hàng đã được xóa thành công');
            // Cập nhật lại danh sách đơn hàng sau khi xóa
            fetchOrders();
        })
        .catch((error) => {
            console.error('Lỗi khi xóa đơn hàng: ', error);
        });
}

fetchOrders();