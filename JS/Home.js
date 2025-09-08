// Tailwind config 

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
        },
        animation: {
          'fade-in': 'fadeIn 0.5s ease-in',
          'slide-down': 'slideDown 0.5s ease-in-out',
        },
        keyframes: {
          fadeIn: {
            '0%': { opacity: '0' },
            '100%': { opacity: '1' },
          },
          slideDown: {
            '0%': { transform: 'translateY(-100%)' },
            '100%': { transform: 'translateY(0)' },
          }
        }
      }
    }
  }


// Slideshow Script

  const slides = [document.querySelector('.fade-img'), ...document.querySelectorAll('.animate-fade2')];
  let current = 0;
  setInterval(() => {
    slides[current].classList.add('hidden');
    current = (current + 1) % slides.length;
    slides[current].classList.remove('hidden');
  }, 4000);

  //AOS Animation
  AOS.init();

  //Navbar and Scroll Scripts
  // Sticky Navbar
  let lastScroll = 0;
  const navbar = document.querySelector('.sticky-nav');
  
  window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;
    
    if (currentScroll <= 0) {
      navbar.classList.remove('nav-hidden');
      return;
    }
    
    if (currentScroll > lastScroll && !navbar.classList.contains('nav-hidden')) {
      // Scroll Down
      navbar.classList.add('nav-hidden');
    } else if (currentScroll < lastScroll && navbar.classList.contains('nav-hidden')) {
      // Scroll Up
      navbar.classList.remove('nav-hidden');
    }
    
    lastScroll = currentScroll;
  });

  // Scroll to Top Button
  const scrollButton = document.getElementById('scrollTop');
  
  window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
      scrollButton.style.opacity = '1';
    } else {
      scrollButton.style.opacity = '0';
    }
  });

  scrollButton.addEventListener('click', () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });

  // Mobile Menu Toggle
  const mobileMenuButton = document.querySelector('.md\\:hidden.text-white');
  const mobileMenu = document.querySelector('.md\\:hidden.hidden');

  mobileMenuButton.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
  });

 
  const container = document.getElementById('newsContainer');
  document.getElementById('scrollLeft').onclick = () => container.scrollBy({ left: -320, behavior: 'smooth' });
  document.getElementById('scrollRight').onclick = () => container.scrollBy({ left: 320, behavior: 'smooth' });


  let lastScrollTop = 0;
  const header = document.getElementById("mainHeader");

  window.addEventListener("scroll", () => {
    const currentScroll = window.pageYOffset || document.documentElement.scrollTop;

    if (currentScroll > lastScrollTop && currentScroll > 80) {
      // Scrolling down
      header.style.transform = "translateY(-100%)";
    } else {
      // Scrolling up
      header.style.transform = "translateY(0)";
    }

    lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
  });

    // Testimonail slideshow 
  lucide.createIcons();

    // Initialize Swiper
    const swiper = new Swiper('.testimonialSwiper', {
      // Optional parameters
      slidesPerView: 1,
      spaceBetween: 30,
      loop: true,
      autoplay: {
        delay: 5000,
        disableOnInteraction: false,
      },
      // Responsive breakpoints
      breakpoints: {
        // when window width is >= 640px
        640: {
          slidesPerView: 1,
        },
        // when window width is >= 768px
        768: {
          slidesPerView: 2,
        },
      },
      // Navigation arrows
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
      // Pagination
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
      },
    });

  // Login AJAX logic
  const loginForm = document.getElementById('login-form');
  if (loginForm) {
    loginForm.addEventListener('submit', async function(e) {
      e.preventDefault();
      const formData = new FormData(loginForm);
      const messageDiv = document.getElementById('login-message');
      messageDiv.textContent = '';
      messageDiv.className = 'mb-2 text-center text-sm font-semibold';
      try {
        const res = await fetch('login.php', {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (data.success) {
          messageDiv.textContent = 'Login successful! Redirecting...';
          messageDiv.classList.add('text-green-600');
          setTimeout(() => {
            if (data.admin) {
              window.location.href = 'admin.php';
            } else if (window.pendingBookingUrl) {
              window.location.href = window.pendingBookingUrl;
              window.pendingBookingUrl = null;
            } else {
              window.location.href = 'Home.php';
            }
          }, 1000);
        } else {
          messageDiv.textContent = data.error || 'Login failed.';
          messageDiv.classList.add('text-red-600');
        }
      } catch (err) {
        messageDiv.textContent = 'An error occurred. Please try again.';
        messageDiv.classList.add('text-red-600');
      }
    });
  }

  // flatpickr for dates

  flatpickr(input, {
    dateFormat: 'Y-m-d',
    disable: bookedDates,
    onDayCreate: function(dObj, dStr, fp, dayElem) {
      const date = dayElem.dateObj;
      const ymd = date.toISOString().slice(0, 10);
      if ((Array.isArray(bookedDates) ? bookedDates : []).includes(ymd)) {
        dayElem.classList.add('booked-date');
        dayElem.title = 'Already booked';
      }
    }
  });
 
   
 
      
     
    