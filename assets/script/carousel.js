let slideIndex = 1;
        let slideInterval;

        // Initialize with the first slide
        showSlide(slideIndex);

        function plusSlides(n) {
            showSlide(slideIndex += n);
        }

        function currentSlide(n) {
            showSlide(slideIndex = n);
        }

        function showSlide(n) {
            const slides = document.querySelectorAll('.slide');
            const dots = document.querySelectorAll('.dot');

            if (n > slides.length) { slideIndex = 1 }
            if (n < 1) { slideIndex = slides.length }

            slides.forEach((slide) => {
                slide.classList.remove('active');
            });

            dots.forEach((dot) => {
                dot.classList.remove('active');
            });

            slides[slideIndex - 1].classList.add('active');
            dots[slideIndex - 1].classList.add('active');

            // Reset the interval
            clearInterval(slideInterval);
            startSlideShow();
        }

        function startSlideShow() {
            slideInterval = setInterval(() => {
                plusSlides(1);
            }, 5000); // Change slide every 5 seconds
        }

        // Event listeners for chevrons
        document.getElementById('banner-index-left').addEventListener('click', () => plusSlides(-1));
        document.getElementById('banner-index-right').addEventListener('click', () => plusSlides(1));

        // Start the slideshow
        startSlideShow();