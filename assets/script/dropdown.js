document.addEventListener('DOMContentLoaded', function() {
    const certificateButton = document.getElementById('certificateButton');
    const dropdownContent = document.getElementById('dropdownContent');
    const dropdownArrow = document.getElementById('dropdownArrow');

    certificateButton.addEventListener('click', function() {
        dropdownContent.classList.toggle('hidden');
        dropdownArrow.classList.toggle('rotate-180');
    });

    document.addEventListener('click', function(event) {
        if (!certificateButton.contains(event.target) && !dropdownContent.contains(event.target)) {
            dropdownContent.classList.add('hidden');
            dropdownArrow.classList.remove('rotate-180');
        }
    });
});