const thumbnails = document.querySelectorAll('.thumbnail-container img');
const mainImage = document.querySelector('.product-image img');

thumbnails.forEach(thumbnail => {
    thumbnail.addEventListener('click', function() {
        mainImage.src = thumbnail.src;
    });
});
