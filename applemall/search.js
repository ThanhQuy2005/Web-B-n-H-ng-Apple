document.getElementById('searchForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Ngăn chặn hành động mặc định của form

    const query = document.getElementById('searchInput').value.trim().toLowerCase();
    console.log('Tìm kiếm với từ khóa:', query); // Kiểm tra từ khóa tìm kiếm
    const products = document.querySelectorAll('.product');

    products.forEach(product => {
        const productName = product.textContent.toLowerCase();
        if (productName.includes(query)) {
            product.classList.remove('hidden'); // Hiện sản phẩm nếu tìm thấy
        } else {
            product.classList.add('hidden'); // Ẩn sản phẩm nếu không tìm thấy
        }
    });
});