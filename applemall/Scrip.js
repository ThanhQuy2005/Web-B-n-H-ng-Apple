const button = document.getElementById('giohang');

// Thêm sự kiện click cho nút
button.addEventListener('click', function() {
    // Chuyển đến trang khác
    window.location.href = 'bgr.html'; // Thay 'ten_trang_cua_ban.html' bằng tên trang bạn muốn chuyển đến
});
//đừng đụng của tauuuuuuuuuuuu

// SP
const typed = new Typed('.header' , {
    strings: ['Nổi Bật' , 'Bán Chạy' , 'Hot Sale'],
    typeSpeed: 100,
    backSpeed: 100,
    backDelay: 1000,
    loop: true,
});
// Slideshow1
const rightbtntwo = document.querySelector('.fa-chevron-right-two')
const leftbntwo = document.querySelector('.fa-chevron-left-two')
const imgNubertwo = document.querySelectorAll('.slider-product-one-content-items')
// console.log(imgNubertwo)
// console.log(rightbtntwo)
// console.log(lefttntwo)
let index = 0
rightbtntwo.addEventListener ("click", function(){
    index = index + 1
    if(index>imgNubertwo.length-1){
        index=0
    }
    document.querySelector('.slider-product-one-content-items-content').style.right = index *100+"%"
})
leftbntwo.addEventListener ("click", function(){
    index = index - 1
    if(index<0){
        index=imgNubertwo.length-1
    }
    document.querySelector('.slider-product-one-content-items-content').style.right = index *100+"%"
})
// Slideshow2
let slideIndex = 0;
showSlides();

function showSlides() {
    let slides = document.getElementsByClassName("mySlides");
    for (let i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";  
    }
    slideIndex++;
    if (slideIndex > slides.length) {slideIndex = 1}    

    slides[slideIndex - 1].style.display = "block";
    slides[slideIndex - 1].style.transform = "translateX(0)";
    
    if (slideIndex > 1) {
        slides[slideIndex - 2].style.transform = "translateX(-100%)";
    }

    setTimeout(showSlides, 3000); // Thay đổi slide mỗi 3 giây
}






