document.addEventListener('DOMContentLoaded', function () {
    const images = document.querySelectorAll('.banner-image');
    let currentIndex = 0;
    const duration = 3000; // Duration for each image

    function showNextImage() {
        images[currentIndex].classList.remove('opacity-100');
        images[currentIndex].classList.add('opacity-0');

        currentIndex = (currentIndex + 1) % images.length;

        images[currentIndex].classList.remove('opacity-0');
        images[currentIndex].classList.add('opacity-100');
    }

    setInterval(showNextImage, duration);
});