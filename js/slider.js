

//     // JS for image slider
// const slider = document.querySelector('.slider');
// const prevBtn = document.getElementById('prevBtn');
// const nextBtn = document.getElementById('nextBtn');
// let currentIndex1 = 0;
// const totalSlides = document.querySelectorAll('.slide').length;
// const slideWidth = 20; // Percentage width of each slide (5 slides visible)

// function moveSlider() {
//     currentIndex1 = (currentIndex1 + 1) % (totalSlides - 4);
//     slider.style.transform = translateX(-${currentIndex1 * slideWidth}%);
// }

// // Move the slider automatically every 3 seconds
// let autoSlide = setInterval(moveSlider, 3000);

// // Next Button
// nextBtn.addEventListener('click', () => {
//     clearInterval(autoSlide); // Stop auto sliding on manual interaction
//     moveSlider();
//     autoSlide = setInterval(moveSlider, 3000); // Restart auto sliding
// });

// // Previous Button
// prevBtn.addEventListener('click', () => {
//     clearInterval(autoSlide); // Stop auto sliding on manual interaction
//     if (currentIndex1 > 0) {
//         currentIndex1--;
//     } else {
//         currentIndex1 = totalSlides - 5;
//     }
//     slider.style.transform = translateX(-${currentIndex1 * slideWidth}%);
//     autoSlide = setInterval(moveSlider, 3000); // Restart auto sliding
// });


// // JS for changing text of image slider headinng
// function changeCommitmentText() {
//     const commitmentTexts = ["Sustainable Development", "Economic Growth","Empowering Youth", "Health for Every Citizen", "Corruption-Free Nation", "Strong Defense", "Modern Infrastructure"];
//     const typingSpeed = 100;
//     const eraseSpeed = 50;
//     const pauseTime = 1500;
//     const commitmentElement = document.querySelector('.progress');

//     if (!commitmentElement) {
//         console.error('Element with class .progress not found');
//         return;
//     }

//     let textIndex = 0;
//     let charIndex = 0;
//     let isDeleting = false;

//     function type() {
//         const currentText = commitmentTexts[textIndex];

//         if (!isDeleting && charIndex < currentText.length) {
//             commitmentElement.textContent += currentText[charIndex];
//             charIndex++;
//             setTimeout(type, typingSpeed);
//         } else if (isDeleting && charIndex > 0) {
//             commitmentElement.textContent = currentText.substring(0, charIndex - 1);
//             charIndex--;
//             setTimeout(type, eraseSpeed);
//         } else {
//             isDeleting = !isDeleting;
//             if (!isDeleting) {
//                 textIndex = (textIndex + 1) % commitmentTexts.length;
//             }
//             setTimeout(type, pauseTime);
//         }
//     }

//     type();
// }

// /* Call function to add modifications */
// document.addEventListener('DOMContentLoaded', function() {
//     changeCommitmentText();
// });

