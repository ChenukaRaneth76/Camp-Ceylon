// Tailwind Configuration
tailwind.config = {
  theme: {
    extend: {
      colors: {
        primary: '#4DAF4A',
        secondary: '#F4FFC3',
        dark: '#00b818',
        forest: '#2E7D32',
        offwhite: '#FBFFF1',
        textdark: '#333333',
        textlight: '#F0FFF4'
      }
    }
  }
};

// Mobile menu toggle function
function toggleMobileMenu() {
  const mobileMenu = document.getElementById('mobileMenu');
  if (mobileMenu) {
    mobileMenu.classList.toggle('hidden');
  }
}

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
  // Initialize AOS
  if (typeof AOS !== 'undefined') {
    AOS.init({
      duration: 1000,
      once: true,
      offset: 100
    });
  }

  // Initialize Swiper for testimonials
  if (typeof Swiper !== 'undefined') {
    const testimonialSwiper = new Swiper('.testimonialSwiper', {
      slidesPerView: 1,
      spaceBetween: 30,
      loop: true,
      autoplay: {
        delay: 5000,
        disableOnInteraction: false,
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
      },
      breakpoints: {
        768: {
          slidesPerView: 1,
        },
        1024: {
          slidesPerView: 1,
        },
      },
    });
  }

  // Make toggleMobileMenu globally available
  window.toggleMobileMenu = toggleMobileMenu;
});
