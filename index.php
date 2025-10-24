<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satyavani</title>
    <link rel="canonical" href="https://satyavani.org/">
    <script src="https://kit.fontawesome.com/eaa0f4722e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            clifford: '#da373d',
          },
          boxShadow: {
            'custom': '0px 25px 20px -20px rgb(0 0 0 / 5%)',
          },
        }
      }
    }
</script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;200,300,500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;

        }

        .carousel-control {
            cursor: pointer;
            border: none;
            outline: none;
            z-index: 10;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-400 {
            animation-delay: 0.4s;
        }

        .delay-600 {
            animation-delay: 0.6s;
        }

        #typing-text {
            display: inline-block;
            border-right: 2px solid black;
            /* Cursor effect */
            white-space: nowrap;
            overflow: hidden;

            /* Optional, for a more "typed" look */
        }

        .typing-caret {
            animation: blink-caret 0.75s step-end infinite;
        }

        @keyframes blink-caret {

            from,
            to {
                border-color: transparent;
            }

            50% {
                border-color: black;
            }
        }
        
        .modal {
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.25s linear;
            position: fixed;
            z-index: 9999;
            padding-top: 100px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0 0 0 / 65%);
            -webkit-backdrop-filter: blur(7px);
            backdrop-filter: blur(7px);
        }

        .modal-content {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 700px;
            border-radius: 5px;
        }

        .close {
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            padding: 0px 0px 6px 0px;
            top: 35px;
            right: 35px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: transform 0.3s;
        }

        button {
            background: none;
            border: none;
        }

        .close:hover {
            transform: scale(0.9);
        }

        #caption {
            margin: auto;
            display: block;
            width: 90%;
            max-width: 700px;
            white-space: pre-line;
            text-align: center;
            color: #ccc;
            padding: 25px 0px 42px 0px;
            height: 150px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s;
        }

        #fullImage {

            height: 70%;
            /* width: 100%; */

        }
    </style>
</head>



<body class="position-relative">
    <?php include './pages/include/navbar.php' ?>

    <style>
        .dot {
            height: 8px;
            width: 8px;
            margin: 0 2px;
            background-color: #bbb;
            border-radius: 50%;
            display: inline-block;
            transition: background-color 0.6s ease;
        }

        .active {
            background-color: #717171;
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
            z-index: 1;
        }

        .slide.active {
            opacity: 1;
            z-index: 2;
        }

        #main-content {
            position: relative;
            overflow: hidden;
        }
    </style>

    <div id="main-content" class="h-[80vh] w-full md:text-center max-md:w-full max-md:h-96">
        <div class="w-full h-full relative items-center flex flex-col justify-center">
            <div id="banner-index-left"
                class="absolute top-1/2 -translate-y-1/2 left-5 w-20 h-20 rounded-full flex items-center justify-center aspect-square text-slate-900 z-30 cursor-pointer">
                <i class="fa-solid fa-chevron-left text-white max-md:hidden"></i>
            </div>
            <div id="banner-index-right"
                class="absolute top-1/2 -translate-y-1/2 right-5 w-20 h-20 rounded-full flex items-center justify-center aspect-square text-slate-900 z-30 cursor-pointer">
                <i class="fa-solid fa-chevron-right text-white max-md:hidden"></i>
            </div>
             <div class="slide">
                <img src="assets/images/b1.jpeg" class="w-full h-full object-cover" alt="">
            </div>
            <div class="slide">
                <img src="assets/images/b2.jpeg" class="w-full h-full object-cover" alt="">
            </div>
            <div class="slide">
                <img src="assets/images/photo_6278384757117140334_y.jpg" class="w-full h-full object-cover" alt="">
            </div>
            <div class="slide">
                <img src="assets/images/photo_6278384757117140332_y.jpg" class="w-full h-full object-cover" alt="">
            </div>
            <div class="slide">
                <img src="assets/images/photo_6278384757117140331_y.jpg" class="w-full h-full object-cover" alt="">
            </div>
            <div class="absolute left-0 top-0 w-full h-full z-10 bg-black opacity-30"></div>
            <div
                class="absolute left-0 top-0 z-20 w-full h-full flex items-center flex-col justify-center text-left max-md:text-center">
                <!-- The dots/circles -->
                <div class="absolute bottom-5 w-full flex justify-center z-40">
                    <span class="dot" onclick="currentSlide(1)"></span>
                    <span class="dot" onclick="currentSlide(2)"></span>
                    <span class="dot" onclick="currentSlide(3)"></span>
                    <span class="dot" onclick="currentSlide(4)"></span>
                    <span class="dot" onclick="currentSlide(5)"></span>
                </div>
            </div>
        </div>
    </div>

    <script>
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

            if (n > slides.length) {
                slideIndex = 1
            }
            if (n < 1) {
                slideIndex = slides.length
            }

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
            }, 2500); // Change slide every 5 seconds
        }

        // Event listeners for chevrons
        document.getElementById('banner-index-left').addEventListener('click', () => plusSlides(-1));
        document.getElementById('banner-index-right').addEventListener('click', () => plusSlides(1));

        // Start the slideshow
        startSlideShow();
    </script>

    <div class=" min-h-screen flex items-center justify-center max-md:mt-5">
        <div class="w-[90%] container mx-auto">
            <h1 class="font-semibold text-5xl text-blue-950 text-center mb-12 max-md:mb-5 max-md:text-3xl">Our Charity Profile Project
            </h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <a href="/pages/savaasthy_seva.php">
                <div
                    class="bg-gradient-to-br from-blue-100 to-purple-100  bg-opacity-50 rounded-lg p-6 backdrop-filter backdrop-blur-sm hover:to-purple-200 transition-all duration-300 transform hover:-translate-y-2 ">
                    <div class="flex flex-col items-center ">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4" viewBox="0 -960 960 960"
                            width="24px" fill="black">
                            <path
                                d="M420-340h120v-100h100v-120H540v-100H420v100H320v120h100v100Zm60 260q-139-35-229.5-159.5T160-516v-244l320-120 320 120v244q0 152-90.5 276.5T480-80Zm0-84q104-33 172-132t68-220v-189l-240-90-240 90v189q0 121 68 220t172 132Zm0-316Z" />
                        </svg>
                        <h3 class="text-xl font-semibold mb-2">Healthcare Initiative</h3>
                        <!-- <p class="text-center text-sm">Crafting intuitive and responsive user interfaces</p> -->
                    </div>
                </div>
                </a>
                <a href="/pages/stri_shaktikaran.php">

                <div
                class="bg-gradient-to-br from-blue-100 to-purple-100  bg-opacity-50 rounded-lg p-6 backdrop-filter backdrop-blur-sm hover:to-purple-200 transition-all duration-300 transform hover:-translate-y-2 ">
                <div class="flex flex-col items-center ">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4" viewBox="0 -960 960 960"
                            width="24px" fill="black">
                            <path
                                d="M400-80v-240H280l122-308q10-24 31-38t47-14q26 0 47 14t31 38l122 308H560v240H400Zm80-640q-33 0-56.5-23.5T400-800q0-33 23.5-56.5T480-880q33 0 56.5 23.5T560-800q0 33-23.5 56.5T480-720Z" />
                        </svg>
                        <h3 class="text-xl font-semibold mb-2">Women Empowerment</h3>
                        <!-- <p class="text-center text-sm">Building robust and scalable server-side solutions</p> -->
                    </div>
                </div>
                </a>
                <a href="/pages/shiksha_seva.php">

                <div
                class="bg-gradient-to-br from-blue-100 to-purple-100  bg-opacity-50 rounded-lg p-6 backdrop-filter backdrop-blur-sm hover:to-purple-200 transition-all duration-300 transform hover:-translate-y-2 ">
                <div class="flex flex-col items-center ">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4" viewBox="0 -960 960 960"
                            width="24px" fill="black">
                            <path
                                d="M480-120 200-272v-240L40-600l440-240 440 240v320h-80v-276l-80 44v240L480-120Zm0-332 274-148-274-148-274 148 274 148Zm0 241 200-108v-151L480-360 280-470v151l200 108Zm0-241Zm0 90Zm0 0Z" />
                        </svg>
                        <h3 class="text-xl font-semibold mb-2">Education Initiative</h3>
                        <!-- <p class="text-center text-sm">Creating seamless experiences for iOS and Android</p> -->
                    </div>
                </div>
                </a>
                <a href="/pages/sanrakshan_paryavaran.php">

                <div
                class="bg-gradient-to-br from-blue-100 to-purple-100  bg-opacity-50 rounded-lg p-6 backdrop-filter backdrop-blur-sm hover:to-purple-200 transition-all duration-300 transform hover:-translate-y-2 ">
                <div class="flex flex-col items-center ">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4" viewBox="0 -960 960 960"
                            width="24px" fill="black">
                            <path
                                d="M480-80q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm-40-82v-78q-33 0-56.5-23.5T360-320v-40L168-552q-3 18-5.5 36t-2.5 36q0 121 79.5 212T440-162Zm276-102q20-22 36-47.5t26.5-53q10.5-27.5 16-56.5t5.5-59q0-98-54.5-179T600-776v16q0 33-23.5 56.5T520-680h-80v80q0 17-11.5 28.5T400-560h-80v80h240q17 0 28.5 11.5T600-440v120h40q26 0 47 15.5t29 40.5Z" />
                        </svg>
                        <h3 class="text-xl font-semibold mb-2">Enviromental Conservation</h3>
                        <!-- <p class="text-center text-sm">Optimizing data storage and retrieval systems</p> -->
                    </div>
                </div>
                </a>
                <a href="/pages/sanvardhan_ajeevika.php">

                <div
                class="bg-gradient-to-br from-blue-100 to-purple-100  bg-opacity-50 rounded-lg p-6 backdrop-filter backdrop-blur-sm hover:to-purple-200 transition-all duration-300 transform hover:-translate-y-2 ">
                <div class="flex flex-col items-center ">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4" fill="black"
                            viewBox="0 0 512 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path
                                d="M176 0c44.2 0 80 35.8 80 80c0 8.8-7.2 16-16 16c-44.2 0-80-35.8-80-80c0-8.8 7.2-16 16-16zM56 16l48 0c13.3 0 24 10.7 24 24s-10.7 24-24 24L56 64C42.7 64 32 53.3 32 40s10.7-24 24-24zM24 88l112 0c13.3 0 24 10.7 24 24s-10.7 24-24 24L24 136c-13.3 0-24-10.7-24-24S10.7 88 24 88zm8 96c0-13.3 10.7-24 24-24l48 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-48 0c-13.3 0-24-10.7-24-24zM272 16c0-8.8 7.2-16 16-16c44.2 0 80 35.8 80 80c0 8.8-7.2 16-16 16c-44.2 0-80-35.8-80-80zM400 0c44.2 0 80 35.8 80 80c0 8.8-7.2 16-16 16c-44.2 0-80-35.8-80-80c0-8.8 7.2-16 16-16zm80 144c0 44.2-35.8 80-80 80c-8.8 0-16-7.2-16-16c0-44.2 35.8-80 80-80c8.8 0 16 7.2 16 16zM352 128c8.8 0 16 7.2 16 16c0 44.2-35.8 80-80 80c-8.8 0-16-7.2-16-16c0-44.2 35.8-80 80-80zm-96 16c0 44.2-35.8 80-80 80c-8.8 0-16-7.2-16-16c0-44.2 35.8-80 80-80c8.8 0 16 7.2 16 16zM0 304c0-26.5 21.5-48 48-48l416 0c26.5 0 48 21.5 48 48l0 160c0 26.5-21.5 48-48 48L48 512c-26.5 0-48-21.5-48-48L0 304zM48 416l0 48 48 0c0-26.5-21.5-48-48-48zM96 304l-48 0 0 48c26.5 0 48-21.5 48-48zM464 416c-26.5 0-48 21.5-48 48l48 0 0-48zM416 304c0 26.5 21.5 48 48 48l0-48-48 0zm-96 80a64 64 0 1 0 -128 0 64 64 0 1 0 128 0z" />
                        </svg>
                        <h3 class="text-xl font-semibold mb-2">Livelihoods Enhancement</h3>
                        <!-- <p class="text-center text-sm">Designing efficient communication protocols</p> -->
                    </div>
                </div>
                </a>
                <a href="/pages/aboutus.php">

                <div
                class="bg-gradient-to-br from-blue-100 to-purple-100  bg-opacity-50 rounded-lg p-6 backdrop-filter backdrop-blur-sm hover:to-purple-200 transition-all duration-300 transform hover:-translate-y-2 ">
                <div class="flex flex-col items-center ">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4" viewBox="0 -960 960 960"
                            width="24px" fill="black">
                            <path
                                d="M40-120v-720h560v720H360v-160h-80v160H40Zm80-80h80v-160h240v160h80v-560H120v560Zm80-240h80v-80h-80v80Zm0-160h80v-80h-80v80Zm160 160h80v-80h-80v80Zm0-160h80v-80h-80v80Zm420 260-56-56 43-44H640v-80h127l-43-44 56-56 140 140-140 140ZM200-200v-160h240v160-160H200v160Z" />
                        </svg>
                        <h3 class="text-xl font-semibold mb-2">Satyavani Ministry</h3>
                        <!-- <p class="text-center text-sm">Streamlining development and deployment processes</p> -->
                    </div>
                </div>
                </a>
            </div>
        </div>
    </div>

    <style>
        /* Custom styles for carousel */
        .carousel {
            overflow: hidden;
            position: relative;
            height: 300px;
            /* Set a fixed height for the carousel */
        }

        .carousel-inner {
            display: flex;
            transition: transform 0.5s ease-in-out;
            height: 100%;
            /* Ensure the inner container takes full height */
        }

        .carousel-item {
            flex: 1 0 33.333%;
            box-sizing: border-box;
            height: 100%;
            /* Ensure items fill the container height */
            display: flex;
            align-items: center;
            /* Center content vertically */
            justify-content: center;
            /* Center content horizontally */
        }

        .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Ensure the image covers the area */
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        /* Responsive styles */
        @media (max-width: 1200px) {
            .carousel-item {
                flex: 1 0 50%;
            }
        }

        @media (max-width: 768px) {
            .carousel-item {
                flex: 1 0 100%;
            }

            .carousel {
                height: auto;
                /* Allow height to adjust based on content */
            }
        }
    </style>

    <section class="py-5 px-4 mb-20 max-md:py-10">
        <div class="container mx-auto">
            <h2 class="text-5xl font-semibold mb-6 text-center max-md:text-3xl">Our Eventful Journeys</h2>
            <div class="relative carousel">
                <div class="carousel-inner flex">
                    <!-- Carousel items -->
                    <div class=" carousel-item px-2">
                        <img src="assets/images/photo_6278384757117140331_y.jpg" class="item" alt="Gallery Image 1">
                    </div>
                    <div class=" carousel-item px-2">
                        <img src="assets/images/slider5.jpg" class="item" alt="Gallery Image 5">
                    </div>
                    <div class=" carousel-item px-2">
                        <img src="assets/images/photo_6278384757117140332_y.jpg" class="item" alt="Gallery Image 2">
                    </div>
                    <div class=" carousel-item px-2">
                        <img src="assets/images/photo_6278384757117140333_y.jpg" class="item" alt="Gallery Image 3">
                    </div>
                    <div class=" carousel-item px-2">
                        <img src="assets/images/photo_6278384757117140334_y.jpg" class="item" alt="Gallery Image 4">
                    </div>
                    <div class=" carousel-item px-2">
                        <img src="assets/images/71 (1).jpg" class="item" alt="Gallery Image 4">
                    </div>
                    <div class=" carousel-item px-2">
                        <img src="assets/images/71 (2).jpg" class="item" alt="Gallery Image 4">
                    </div>
                    <!-- Add more items as needed -->
                </div>
            </div>
        </div>
    </section>

    <!-- JavaScript for carousel functionality -->
    <script>
        const carouselInner = document.querySelector('.carousel-inner');
        const carouselItems = document.querySelectorAll('.carousel-item');
        const itemWidth = carouselItems[0].offsetWidth;
        const totalItems = carouselItems.length;
        let index = 0;

        // Clone all items and append them to create a seamless loop
        function cloneItems() {
            carouselItems.forEach(item => {
                const clone = item.cloneNode(true);
                carouselInner.appendChild(clone);
            });
        }

        cloneItems();

        function showItem(index) {
            const offset = -index * itemWidth;
            carouselInner.style.transform = `translateX(${offset}px)`;
        }

        function nextSlide() {
            index++;
            if (index >= totalItems) {
                // When we reach the end of the original items, quickly reset to the beginning
                setTimeout(() => {
                    carouselInner.style.transition = 'none';
                    index = 0;
                    showItem(index);
                    setTimeout(() => {
                        carouselInner.style.transition = 'transform 0.5s ease-in-out';
                    }, 50);
                }, 500); // This timeout should match the transition duration
            }
            showItem(index);
        }

        function prevSlide() {
            index--;
            if (index < 0) {
                // When we reach the beginning, quickly jump to the end
                index = totalItems - 1;
                carouselInner.style.transition = 'none';
                showItem(index);
                setTimeout(() => {
                    carouselInner.style.transition = 'transform 0.5s ease-in-out';
                    index--;
                    showItem(index);
                }, 50);
            } else {
                showItem(index);
            }
        }

        // Auto scroll every 2 seconds
        const interval = 2000;
        setInterval(nextSlide, interval);

        // Initialize the carousel
        showItem(index);
    </script>




    <!-- <div class="w-full h-auto pt-5 pb-20 flex items-center justify-center flex-col gap-20">
        
    </div> -->

    <div class="bg-gradient-to-br from-blue-100 to-purple-100 min-h-screen py-16 px-4 sm:px-6 lg:px-8">
        <div class="w-[90%] mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-2xl font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                    <span id="typing-text">Orphans Around the World</span>
                </h2>

                <p class="mt-0 max-w-md mx-auto text-xs text-gray-500 sm:text-xl md:mt-5 md:max-w-3xl">
                    Millions of children need our love and support
                </p>
            </div>

            <div class="flex flex-col md:flex-row items-center justify-between space-y-10 md:space-y-0 md:space-x-10">
                <div class="w-full md:w-1/2">
                    <img src="./assets/images/72 (4).jpg" alt="Orphan children"
                        class="rounded-lg shadow-xl w-full h-auto object-cover" />
                </div>

                <div class="w-full md:w-1/2 space-y-6">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg">
                        <div class="p-6 space-y-4">
                            <div class="flex items-center space-x-4">
                            <i class="fa-solid fa-people-group fa-2x text-blue-500"></i>                                <div>
                                    <p class="text-xl font-semibold text-gray-900">15 Million</p>
                                    <p class="text-gray-600">have lost both parents</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg">
                        <div class="p-6 space-y-4">
                            <div class="flex items-center space-x-4">
                            <i class="fa-solid fa-street-view fa-2x text-green-500"></i>
                                <div>
                                    <p class="text-xl font-semibold text-gray-900">Millions</p>
                                    <p class="text-gray-600">live in the streets</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg">
                        <div class="p-6 space-y-4">
                            <div class="flex items-center space-x-4">
                            <i class="fa-solid fa-house fa-2x text-yellow-500"></i>
                                <div>
                                    <p class="text-xl font-semibold text-gray-900">8+ Million</p>
                                    <p class="text-gray-600">live in orphanages</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12  overflow-hidden">
                <div class="px-6 py-8 max-md:px-2">
                    <p class="text-lg text-gray-700 text-center leading-relaxed  max-md:text-sm">
                        Children who grow up in institutions face higher risks of developmental and emotional delays.
                        They are more likely to encounter homelessness, crime, and sexual exploitation. Your support can
                        make a difference in their lives.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="w-full h-[87vh] flex flex-col gap-10 items-center justify-center">
        <h2 class=" flex flex-col items-center justify-center uppercase text-[#343F5A] text-[40px] font-[500]">
            <span>What we do</span>
            <span>To Help</span>
        </h2>

        <p class="text-center text-[14px] text-[#666666] w-[85%]">
            Satyavani Ministry is more than an organization; it’s a movement dedicated to fostering positive change and
            embracing community. In addition to our core services of feeding the homeless, promoting healthcare,
            empowering women, and preserving the environment, we actively engage in various social activities. From
            organizing community events to promoting cultural awareness and advocating for social justice, we work
            tirelessly to build stronger, more inclusive societies. Join us in our mission to create a world where
            compassion and solidarity thrive, one social activity at a time.
        </p>
        <div class="w-1/5 h-[1.5px] bg-[#64c034]"></div>
    </div> -->
    <div
        class="w-full h-[90vh] flex flex-col items-center gap-10 bg-[url('./assets/images/8.png')] bg-cover relative bg-fixed justify-center">
        <h3 class="capitalize font-extrabold text-5xl text-white max-md:text-xl max-md:mt-5">
            Helping Us You Helping Them
        </h3>
        <p class="text-center text-[14px] text-white w-4/6">
            “Helping Us, You Helping Them” embodies the essence of our collaborative approach at Satyavani Charity. We
            believe that when you extend a helping hand to support our cause, you're not just aiding us; you're directly
            impacting the lives of the children under our care.
        </p>
        <div class="w-4/5 h-auto flex justify-between items-center">
            <div class="flex flex-col">
                <h3 class="text-white text-center text-[65px] font-[200] max-md:text-2xl">12</h3>
                <p class="text-white text-xl text-center max-md:text-sm">Funds Raised</p>
            </div>
            <div class="w-[1px] h-full bg-white"></div>
            <div>
                <h3 class="text-white text-center text-[65px] font-[200] max-md:text-2xl">56+</h3>
                <p class="text-white text-xl text-center max-md:text-sm">Volunteers</p>
            </div>
            <div class="w-[1px] h-full bg-white"></div>
            <div>
                <h3 class="text-white text-center text-[65px] font-[200] max-md:text-2xl">76+</h3>
                <p class="text-white text-xl text-center max-md:text-sm">Projects</p>
            </div>
            <!-- <div class="w-[1px] h-full bg-white"></div> -->
            <!-- <div>
                <h3 class="text-white text-center text-4xl font-bold">100%</h3>
                <p class="text-white text-xl text-center">Satisfied Customers</p>
            </div> -->
        </div>
        <a href="pages/joinus.php" type="button"
            class="border-[1px] border-white text-white rounded-lg px-4 py-3 font-[400] flex hover:scale-105 transition-all donatenow ">
            Join Us&ensp;
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-heartbeat">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path
                        d="M19.5 13.572l-7.5 7.428l-2.896 -2.868m-6.117 -8.104a5 5 0 0 1 9.013 -3.022a5 5 0 1 1 7.5 6.572">
                    </path>
                    <path d="M3 13h2l2 3l2 -6l1 3h3" class="icon-tabler-heartbeat"></path>
                </svg>
            </span>
        </a>
    </div>

    <div class="pt-10 pb-10 flex w-full h-auto gap-10 flex-col items-center justify-center">
        <div class="w-[70%] flex items-center justify-start max-md:flex-col max-md:w-[90%]">
            <div class="flex flex-col items-center justify-start max-md:w-full ">
        <h3 class="w-full flex  flex-col items-start justify-start text-[#343F5A] text-5xl font-semibold max-md:text-3xl">
            <span class="max-md:text-center max-md:w-full">What is the 3P</span>
            <span class="max-md:text-center max-md:w-full">Bottom line?</span>
        </h3>
        <div class="w-full">
        <p class="text-[#777777] text-left w-[76%] py-7 max-md:w-full max-md:text-center">The triple bottom line can be broken down into “three P's”: profit,
            people, and the planet. Firms can use these categories to conceptualize their environmental responsibility
            and determine any negative social impacts to which they might be contributing.</p>
            </div>
            </div>
        <img src="./assets/images/Triple+Bottom+Line+_No+Background_-1__1_-removebg-preview (1).png" alt="">
        </div>
        <div class=" w-full"></div>
        <!-- Three P's Section -->
        <div class="w-[90%] px-6 ">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- People Card -->
                <div
                    class="bg-white p-6 rounded-lg shadow-lg transform flex items-center justify-start gap-5 flex-col transition-transform hover:translate-y-2 hover:border-2 hover:border-[#f2aa78] ">
                    <div class="flex items-center justify-start gap-4 w-full">
                        <div class="flex justify-start mb-4 bg-slate-100 h-fit w-fit p-2 rounded-xl shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#f2aa78"
                                stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                            </svg>
                        </div>
                        <h3 class="text-3xl font-bold mb-4 text-gray-800">People</h3>
                    </div>
                    <p class="text-gray-400 text-sm">
                        The second component of the triple bottom line highlights a business's societal impact, or its
                        commitment to people. It's important to make the distinction between a firm's shareholders and
                        stakeholders. Traditionally, businesses have favored shareholder value as an indicator of
                        success, meaning they strive to generate value for those who own shares of the company.
                    </p>
                </div>

                <!-- Profit Card -->
                <div
                    class="bg-white p-6 rounded-lg shadow-lg transform flex items-center justify-start gap-5 flex-col transition-transform hover:translate-y-2 hover:border-2 hover:border-[#85a3d9] ">
                    <div class="flex items-center justify-start gap-4 w-full">
                        <div class="flex justify-start mb-4 bg-slate-100 h-fit w-fit p-2 rounded-xl shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#85a3d9"
                                stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M9 14c0 1.657 2.686 3 6 3s6 -1.343 6 -3s-2.686 -3 -6 -3s-6 1.343 -6 3z" />
                                <path d="M9 14v4c0 1.656 2.686 3 6 3s6 -1.344 6 -3v-4" />
                                <path
                                    d="M3 6c0 1.072 1.144 2.062 3 2.598s4.144 .536 6 0c1.856 -.536 3 -1.526 3 -2.598c0 -1.072 -1.144 -2.062 -3 -2.598s-4.144 -.536 -6 0c-1.856 .536 -3 1.526 -3 2.598z" />
                                <path d="M3 6v10c0 .888 .772 1.45 2 2" />
                                <path d="M3 11c0 .888 .772 1.45 2 2" />
                            </svg>
                        </div>
                        <h3 class="text-3xl font-bold mb-4 text-gray-800">Profit</h3>
                    </div>
                    <p class="text-gray-400 text-sm">
                        In a capitalist economy, a firm's success most heavily depends on its financial performance, or
                        the profit it generates for shareholders. Strategic planning initiatives and key business
                        decisions are generally carefully designed to maximize profits while reducing costs and
                        mitigating risk.
                    </p>
                </div>


                <!-- Planet Card -->
                <div
                    class="bg-white p-6 rounded-lg shadow-lg transform flex items-center justify-start gap-5 flex-col transition-transform hover:translate-y-2 hover:border-2 hover:border-[#a1ca86] ">
                    <div class="flex items-center justify-start gap-4 w-full">
                        <div class="flex justify-start mb-4 bg-slate-100 h-fit w-fit p-2 rounded-xl shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#a1ca86"
                                stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                <path d="M3.6 9h16.8" />
                                <path d="M3.6 15h16.8" />
                                <path d="M11.5 3a17 17 0 0 0 0 18" />
                                <path d="M12.5 3a17 17 0 0 1 0 18" />
                            </svg>
                        </div>
                        <h3 class="text-3xl font-bold mb-4 text-gray-800">Planet</h3>
                    </div>
                    <p class="text-gray-400 text-sm">
                        The final component of the triple bottom line is concerned with making a positive impact on the
                        planet. Since the birth of the Industrial Revolution, large corporations have contributed a
                        staggering amount of pollution to the environment, which has been a key driver of climate change
                        and environmental concerns.
                    </p>
                </div>

            </div>
        </div>
    </div>


    <div
        class="bg-gradient-to-br from-red-50 to-orange-50 min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">
        <div class="w-[90%] mx-auto flex flex-col lg:flex-row items-center">
            <div class="w-full lg:w-1/2">
                <div class="relative w-[80%] max-md:w-full">
                    <img src="./assets/images/72 (1).jpg" alt="Charity Work"
                        class="rounded-lg shadow-2xl w-full h-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent rounded-lg"></div>
                    <div class="absolute bottom-4 left-4 right-4 text-white">
                        <p class="text-lg font-semibold">Making a difference, one life at a time</p>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/2 space-y-8 ">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 leading-tight max-md:text-center max-md:mt-5">
                    Our Highest Ambition is to <span class="text-red-600">Help People</span>
                </h2>

                <p class="text-lg text-gray-600 leading-relaxed max-md:text-sm">
                    At Satyavani Charity, our highest ambition is to make a meaningful difference in the lives of people
                    in need. Through our unwavering commitment to compassion, empowerment, and community engagement, we
                    strive to create positive change and foster a brighter future for all.
                </p>

                <div class="flex flex-wrap gap-4 ">
                    <div class="flex items-center space-x-1 text-gray-700 max-md:text-[10px]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-500 max-md:h-4 max-md:w-4"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Compassion</span>
                    </div>
                    <div class="flex items-center space-x-1 text-gray-700 max-md:text-[10px]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-500 max-md:h-4 max-md:w-4"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Empowerment</span>
                    </div>
                    <div class="flex items-center space-x-1 text-gray-700 max-md:text-[10px]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-500 max-md:h-4 max-md:w-4"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Community Engagement</span>
                    </div>
                </div>


                <div class="max-md:justify-center max-md:items-center max-md:flex ">
                    <a href="pages/donate.php" type="button"
                        class="inline-flex max-md:mb-10 items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-300 transform hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"
                                clip-rule="evenodd" />
                        </svg>
                        Donate Now
                    </a>
                </div>

            </div>
        </div>
    </div>




    <style>
        .marquee-wrapper {
            overflow: hidden;
            position: relative;
            width: 100%;

            /* Adjust as needed */
        }

        .marquee-inner {
            display: flex;
            white-space: nowrap;
            will-change: transform;
        }

        .marquee-item {
            flex: 0 0 auto;
            padding: 1rem;
        }

        .marquee-item img {
            width: 150px;
            /* Adjust as needed */
            height: auto;
            margin: 0 1rem;
        }
    </style>
    <div class=" p-10">
        <h1 class="text-center text-5xl font-semibold text-gray-900 py-6 max-md:text-2xl ">
            Our Valued Partners & Sponsors
        </h1>


        <div class="marquee-wrapper">
            <!-- <div class="marquee-inner" id="marqueeInner">
                
                <div class="marquee-item">
                    <img src="assets/images/spon.jpg" alt="Sponsor 1">
                </div>
                <div class="marquee-item">
                    <img src="assets/images/spon.jpg" alt="Sponsor 2">
                </div>
                <div class="marquee-item">
                    <img src="assets/images/spon.jpg" alt="Sponsor 3">
                </div>
                <div class="marquee-item">
                    <img src="assets/images/spon.jpg" alt="Sponsor 4">
                </div>
                <div class="marquee-item">
                    <img src="assets/images/spon.jpg" alt="Sponsor 5">
                </div>
               
                <div class="marquee-item">
                    <img src="assets/images/spon.jpg" alt="Sponsor 1">
                </div>
                <div class="marquee-item">
                    <img src="assets/images/spon.jpg" alt="Sponsor 2">
                </div>
                <div class="marquee-item">
                    <img src="assets/images/spon.jpg" alt="Sponsor 3">
                </div>
                <div class="marquee-item">
                    <img src="assets/images/spon.jpg" alt="Sponsor 4">
                </div>
                <div class="marquee-item">
                    <img src="assets/images/spon.jpg" alt="Sponsor 5">
                </div>
            </div> -->
            <div class="flex justify-center items-center w-full">
                <img src="assets/images/spon.jpg" class="w-28 rounded-lg" alt="Sponsor 3">
            </div>
        </div>
    </div>

    <!-- JavaScript for continuous scrolling -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const marqueeInner = document.getElementById('marqueeInner');
            const marqueeItems = document.querySelectorAll('.marquee-item');
            const itemWidth = marqueeItems[0].offsetWidth + parseFloat(getComputedStyle(marqueeItems[0]).marginRight);
            const totalItems = marqueeItems.length;
            const totalWidth = itemWidth * totalItems;
            let currentOffset = 0;
            const speed = 0.8; // Adjust scrolling speed (px per frame)

            // Clone items to enable seamless looping
            function cloneItems() {
                const items = Array.from(marqueeItems).map(item => item.cloneNode(true));
                marqueeInner.append(...items);
            }

            cloneItems();

            function updateMarquee() {
                currentOffset -= speed;
                if (Math.abs(currentOffset) >= totalWidth) {
                    currentOffset = 0;
                }
                marqueeInner.style.transform = `translateX(${currentOffset}px)`;
                requestAnimationFrame(updateMarquee);
            }

            // Initialize the marquee
            updateMarquee();
        });
    </script>


    <style>
        .fadeInUp {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .fadeInUp.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .fadeInRight {
            opacity: 0;
            transform: translateX(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .fadeInRight.is-visible {
            opacity: 1;
            transform: translateX(0);
        }

        .stagger-delay-1 {
            transition-delay: 0.2s;
        }

        .stagger-delay-2 {
            transition-delay: 0.4s;
        }

        .stagger-delay-3 {
            transition-delay: 0.6s;
        }

        .hover-scale {
            transition: transform 0.3s ease-in-out;
        }

        .hover-scale:hover {
            transform: scale(1.05);
        }
    </style>

    <div class="relative bg-[url('./assets/images/newhandbg.jpeg')] bg-cover bg-center min-h-screen flex items-center max-md:bg-none">
        <div class="absolute inset-0 bg-black opacity-50 max-md:hidden"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="w-full md:w-2/3 lg:w-1/2 fadeInRight max-md:flex max-md:items-center max-md:justify-center max-md:flex-col">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 max-md:text-3xl max-md:text-black max-md:font-semibold max-md:text-center">Our Charity Profile Projects</h1>
                <p class="text-lg text-white mb-8 max-md:text-center max-md:text-gray-600">
                    At Satyavani Charity, our mission is to bring hope, dignity, and opportunity to those in need.
                    Through our dedicated efforts and unwavering commitment to compassion, empowerment, and community
                    engagement, we strive to make a positive impact on the lives of individuals and families facing
                    adversity. Our core values of integrity, inclusivity, and accountability guide everything we do as
                    we work towards building a more just and equitable world for all.
                </p>
                <a href="#how-to-help"
                    class="bg-white text-blue-600 font-semibold py-3 px-8 rounded-full hover:bg-blue-100 transition duration-300 inline-block">Learn
                    How to Help</a>
            </div>
        </div>
    </div>

    <div id="how-to-help" class="bg-gray-100 py-16">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12 fadeInUp">
                <h2 class="text-5xl font-semibold text-gray-800 mb-7">How To Help Us</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    You can join hands with Satyavani Ministry Foundation by donating to us and helping all living
                    beings. You can also contribute to society by becoming a grassroots volunteer at Satyavani Ministry
                    and help us cater to people.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white flex flex-col items-center justify-center rounded-lg shadow-lg p-6 hover-scale fadeInUp stagger-delay-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-blue-500 mb-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Send Donation</h3>
                    <p class="text-gray-600 text-center">
                        Giving is not just about making donations; it's about making a difference. We provide an account
                        of every single rupee you donate to us.
                    </p>
                </div>

                <div class="bg-white flex flex-col items-center justify-center rounded-lg shadow-lg p-6 hover-scale fadeInUp stagger-delay-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-500 mb-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Toy Box Scheme</h3>
                    <p class="text-gray-600 text-center">
                        Not every child has toys or games. Buying an extra toy for a toy box scheme can go a long way to
                        putting a smile on someone's face.
                    </p>
                </div>
                <a href="/pages/joinus.php">
                <div class="bg-white flex flex-col items-center justify-center rounded-lg shadow-lg p-6 hover-scale fadeInUp stagger-delay-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-red-500 mb-4" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Become Volunteer</h3>
                        <p class="text-gray-600 text-center">
                        Volunteering is the ultimate exercise in democracy. You vote every day about the kind of
                            community you want to live in.
                        </p>
                    </div>
                </a>
                <div class="bg-white flex flex-col items-center justify-center rounded-lg shadow-lg p-6 hover-scale fadeInUp stagger-delay-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-purple-500 mb-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Share Media</h3>
                    <p class="text-gray-600 text-center">
                        Awareness offers more than just hope; it can lead to action. Help us translate awareness into
                        actionable items.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div id="imageModal" class="modal" role="dialog" aria-label="Image View Modal">
                <button class="close" aria-label="Close" tabindex="0">&times;</button>
                <!-- <div class="tags">
                                <div class="tagdiv"><i class="fa-solid fa-tag"></i> </div>
                               
                            </div> -->
                <img class="modal-content object-cover object-top" id="fullImage">
                <div id="caption" aria-live="polite"></div>

            </div>

    <div
        class="w-full h-[80vh] flex flex-col bg-cover bg-fixed bg-[url('/assets/images/aboutus5.jpeg')] items-center justify-center gap-6">
        <div class="w-full h-full bg-[#00000082] flex flex-col items-start justify-center gap-6 px-12 max-md:px-6">
            <h2 class="text-left text-5xl text-white font-bold leading-tight max-md:text-3xl">
                <span class="block">Join Us in Building a</span>
                <span class="block text-[#64c034]">Brighter Future Together</span>
            </h2>
            <div class="w-32 h-1 bg-[#64c034] mb-4 max-md:w-24"></div>
            <p class="text-base w-[50%] font-normal text-left text-white leading-relaxed max-md:w-full max-md:text-sm max-md:leading-normal">
                Your support can ignite transformation and empower change in the lives of those in need. With your donation,
                we can provide vital resources, support education, and foster sustainable livelihoods for marginalized
                communities.
            </p>
            <button class="bg-[#64c034] hover:bg-[#48a717]/90 text-white font-bold py-2 px-4 rounded-full">Join Us</button>
        </div>
    </div>






    <!-- <style>
        /* ---image slider--- */

        .slider-container {
            width: 100%;
            overflow: hidden;
            padding: 10px 0px 10px 0px;
        }

        .slider {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }

        .slide {
            flex-shrink: 0;
            width: 20%;
            padding: 8px;
        }

        .slide img {
            width: 100%;
            height: auto;
            border-radius: 0.5rem;
            transition: transform 0.2s ease;
        }

        .slide img {
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .slide img:hover {
            transform: scale(1.05);
            /* Zoom effect */
            border: 2px solid orange;
            /* Orange border */
        }


        .slider-button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            /* background-color: rgba(255, 255, 255, 0.75); */
            color: white;
            padding: 10px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 10;
            /* transition: background-color 0.3s ease; */
        }

        /* .slider-button:hover {
            background-color: rgba(255, 255, 255, 1);
        } */

        .prev-btn {
            left: 10px;
        }

        .next-btn {
            right: 10px;
        }
    </style>


    <!--------------------- scrolling images ------------------------------>
    <!-- <div class="bg-gray-100 flex flex-col gap-10 justify-center items-center min-h-screen">
        <h1 class="heading font-serif capitalize text-3xl font-bold">Commitment to <span class="progress"></span></h1>
       
        <div class="relative w-full overflow-hidden rounded-lg shadow-lg">
          
            <div id="slider" class="slider-container">
                <div class="slider">
                    <div class="slide relative">
                        <img src="images/anti-currop.png" alt="Image 1">
                        <div
                            class="absolute bottom-20 left-1/2 -translate-x-1/2 h-auto flex flex-col items-center justify-center gap-3">
                            <h4 class="text-3xl font-semibold text-white">
                                Anti currouption
                            </h4>
                        </div>
                    </div>
                    <div class="slide relative">
                        <img src="images/defence.jpg" alt="Image 2" class="">
                        <div
                            class="absolute bottom-20 left-1/2 -translate-x-1/2 h-auto capitalize flex flex-col items-center justify-center gap-3">
                            <h4 class="text-3xl font-semibold text-white">
                                defence
                            </h4>
                        </div>
                    </div>
                    <div class="slide relative">
                        <img src="images/economy.jpg" alt="Image 3">
                        <div
                            class="absolute bottom-20 left-1/2 -translate-x-1/2 h-auto flex flex-col capitalize items-center justify-center gap-3">
                            <h4 class="text-3xl font-semibold text-white">
                                economy
                            </h4>
                        </div>
                    </div>
                    <div class="slide relative">
                        <img src="images/education.jpg" alt="Image 4">
                        <div
                            class="absolute bottom-20 left-1/2 -translate-x-1/2 h-auto capitalize flex flex-col items-center justify-center gap-3">
                            <h4 class="text-3xl font-semibold text-white">
                                education
                            </h4>
                        </div>
                    </div>
                    <div class="slide relative">
                        <img src="images/farmer.jpg" alt="Image 5">
                        <div
                            class="absolute bottom-20 left-1/2 -translate-x-1/2 h-auto capitalize flex flex-col items-center justify-center gap-3">
                            <h4 class="text-3xl font-semibold text-white">
                                farmer
                            </h4>
                        </div>
                    </div>
                    <div class="slide relative">
                        <img src="images/health.jpg" alt="Image 6">
                        <div
                            class="absolute bottom-20 left-1/2 -translate-x-1/2 h-auto capitalize flex flex-col items-center justify-center gap-3">
                            <h4 class="text-3xl font-semibold text-white">
                                health
                            </h4>
                        </div>
                    </div>
                    <div class="slide relative">
                        <img src="images/infrastructure.jpg" alt="Image 7">
                        <div
                            class="absolute bottom-20 left-1/2 -translate-x-1/2 h-auto capitalize flex flex-col items-center justify-center gap-3">
                            <h4 class="text-3xl font-semibold text-white">
                                infrastructure
                            </h4>
                        </div>
                    </div>
                    <div class="slide relative">
                        <img src="images/youth.jpg" alt="Image 8">
                        <div
                            class="absolute bottom-20 left-1/2 -translate-x-1/2 h-auto capitalize flex flex-col items-center justify-center gap-3">
                            <h4 class="text-3xl font-semibold text-white">
                                Youth
                            </h4>
                        </div>
                    </div>
                    <div class="slide relative">
                        <img src="images/women.jpg" alt="Image 9">
                        <div
                            class="absolute bottom-20 left-1/2 -translate-x-1/2 h-auto capitalize flex flex-col items-center justify-center gap-3">
                            <h4 class="text-3xl font-semibold text-white">
                                Women
                            </h4>
                        </div>
                    </div>
                    <div class="slide relative">
                        <img src="images/senior_cityzen.jpg" alt="Image 10">
                        <div
                            class="absolute bottom-20 left-1/2 -translate-x-1/2 h-auto capitalize flex flex-col items-center justify-center gap-3">
                            <h4 class="text-3xl font-semibold text-white">
                                senior citizen
                            </h4>
                        </div>
                    </div>
                </div>

              
                <button id="prevBtn" class="slider-button prev-btn text-4xl">
                    &lt;
                </button>

              
                <button id="nextBtn" class="slider-button next-btn text-4xl">
                    &gt;
                </button>
            </div>
        </div>
    </div>  -->

    <script src="/assets/script/animation.js"></script>
    <?php include './pages/include/footer.php' ?>
    <!-- <script src="/assets/script/main.js"></script> -->
    <script src="/assets/script/typetext.js"></script>
    <script>


const modal = document.getElementById("imageModal");
const modalImg = document.getElementById("fullImage");
const captionText = document.getElementById("caption");
const imageGallery = document.querySelectorAll(".item");
const imageModal = document.getElementById('imageModal');

imageGallery.forEach((element, index) => {
    element.addEventListener("click", function (event) {



        console.log(element)
        showModal(element)

    });
})

function showModal(img) {

    console.log(img);
    modal.style.visibility = "visible";
    modal.scrollTop = 0;
    requestAnimationFrame(() => {
        modal.style.opacity = "1";
    });




    console.log('tagData', img);


    //   modalImg.src = img.dataset.full;
    modalImg.src = img.src;
    captionText.style.opacity = "0";
    captionText.style.visibility = "visible";
    setTimeout(() => {
        captionText.innerHTML = img.alt;
        captionText.style.opacity = "1";
    }, 1000);

    document.addEventListener("keydown", handleEscape, false);
}

function handleEscape(event) {
    if (event.key === "Escape" || event.key === "Esc") {
        closeModal();
    }
}

const span = document.querySelector(".close");

span.addEventListener("click", closeModal);
modal.addEventListener("click", function (event) {
    if (event.target === modal) {
        closeModal();
    }
});

function closeModal() {

    modal.style.opacity = "0";
    modal.addEventListener(
        "transitionend",
        () => {
            modal.style.visibility = "hidden";
            captionText.style.visibility = "hidden";
            captionText.style.opacity = "0";
            captionText.innerHTML = "";
        },
        {
            once: true
        }
    );

    document.removeEventListener("keydown", handleEscape, false);
}

</script>
</body>

</html>