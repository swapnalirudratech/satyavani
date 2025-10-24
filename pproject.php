

<!--------------------- scrolling images ------------------------------>
<div class="bg-gray-100 flex flex-col gap-10 justify-center items-center min-h-screen">
    <h1 class="heading font-serif capitalize text-3xl font-bold">Commitment to <span class="progress"></span></h1>
    <!-- <div class="w-40 h-1 bg-green"></div> -->
    <div class="relative w-full overflow-hidden rounded-lg shadow-lg">
        <!-- Slider Container -->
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

            <!-- Previous Button -->
            <button id="prevBtn" class="slider-button prev-btn text-4xl">
                &lt;
            </button>

            <!-- Next Button -->
            <button id="nextBtn" class="slider-button next-btn text-4xl">
                &gt;
            </button>
        </div>
    </div>
</div>

<script>
    // JS for image slider
const slider = document.querySelector('.slider');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');
let currentIndex1 = 0;
const totalSlides = document.querySelectorAll('.slide').length;
const slideWidth = 20; // Percentage width of each slide (5 slides visible)

function moveSlider() {
    currentIndex1 = (currentIndex1 + 1) % (totalSlides - 4);
    slider.style.transform = translateX(-${currentIndex1 * slideWidth}%);
}

// Move the slider automatically every 3 seconds
let autoSlide = setInterval(moveSlider, 3000);

// Next Button
nextBtn.addEventListener('click', () => {
    clearInterval(autoSlide); // Stop auto sliding on manual interaction
    moveSlider();
    autoSlide = setInterval(moveSlider, 3000); // Restart auto sliding
});

// Previous Button
prevBtn.addEventListener('click', () => {
    clearInterval(autoSlide); // Stop auto sliding on manual interaction
    if (currentIndex1 > 0) {
        currentIndex1--;
    } else {
        currentIndex1 = totalSlides - 5;
    }
    slider.style.transform = translateX(-${currentIndex1 * slideWidth}%);
    autoSlide = setInterval(moveSlider, 3000); // Restart auto sliding
});


// JS for changing text of image slider headinng
function changeCommitmentText() {
    const commitmentTexts = ["Sustainable Development", "Economic Growth","Empowering Youth", "Health for Every Citizen", "Corruption-Free Nation", "Strong Defense", "Modern Infrastructure"];
    const typingSpeed = 100;
    const eraseSpeed = 50;
    const pauseTime = 1500;
    const commitmentElement = document.querySelector('.progress');

    if (!commitmentElement) {
        console.error('Element with class .progress not found');
        return;
    }

    let textIndex = 0;
    let charIndex = 0;
    let isDeleting = false;

    function type() {
        const currentText = commitmentTexts[textIndex];

        if (!isDeleting && charIndex < currentText.length) {
            commitmentElement.textContent += currentText[charIndex];
            charIndex++;
            setTimeout(type, typingSpeed);
        } else if (isDeleting && charIndex > 0) {
            commitmentElement.textContent = currentText.substring(0, charIndex - 1);
            charIndex--;
            setTimeout(type, eraseSpeed);
        } else {
            isDeleting = !isDeleting;
            if (!isDeleting) {
                textIndex = (textIndex + 1) % commitmentTexts.length;
            }
            setTimeout(type, pauseTime);
        }
    }

    type();
}

/* Call function to add modifications */
document.addEventListener('DOMContentLoaded', function() {
    changeCommitmentText();
});
</script>