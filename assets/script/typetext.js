
    document.addEventListener('DOMContentLoaded', () => {
        const textElement = document.getElementById('typing-text');
        const text = textElement.textContent;
        const typingSpeed = 100; // Speed of typing in milliseconds
        const delayBeforeRestart = 1000; // Delay before restarting the animation

        function typeText(callback) {
            let index = 0;
            textElement.textContent = ''; // Clear the text initially

            function typeNext() {
                if (index < text.length) {
                    textElement.textContent += text.charAt(index);
                    index++;
                    setTimeout(typeNext, typingSpeed);
                } else {
                    // Add the typing caret animation
                    textElement.classList.add('typing-caret');
                    // Wait for a while before restarting the typing effect
                    setTimeout(() => {
                        textElement.textContent = ''; // Clear text
                        textElement.classList.remove('typing-caret'); // Remove caret
                        callback(); // Restart typing effect
                    }, delayBeforeRestart);
                }
            }

            typeNext();
        }

        // Start the typing effect
        function startTyping() {
            typeText(startTyping);
        }

        startTyping();
    });
