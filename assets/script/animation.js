document.addEventListener('DOMContentLoaded', function() {
    function handleScroll() {
      const elements = document.querySelectorAll('.fadeInUp, .fadeInRight');
      
      elements.forEach((el) => {
        const rect = el.getBoundingClientRect();
        const windowHeight = window.innerHeight || document.documentElement.clientHeight;
        
        if (rect.top <= windowHeight * 0.75 && rect.bottom >= 0) {
          el.classList.add('is-visible');
        } else {
          el.classList.remove('is-visible');
        }
      });
    }
  
    window.addEventListener('scroll', handleScroll);
    handleScroll(); // Initial check on page load
  });