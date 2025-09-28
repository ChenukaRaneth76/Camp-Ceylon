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

document.addEventListener('DOMContentLoaded', function() {
    // Initialize AOS
    AOS.init({
      duration: 1000,
      once: true,
      offset: 100
    });

    // Mobile menu toggle function
    window.toggleMobileMenu = function() {
      const mobileMenu = document.getElementById('mobileMenu');
      if (mobileMenu) {
        mobileMenu.classList.toggle('hidden');
      }
    };

    // Counter Animation Function
    function animateCounter(element) {
      const target = parseInt(element.getAttribute('data-target'));
      const duration = 2000; // 2 seconds
      const step = target / (duration / 16); // 60fps
      let current = 0;

      const timer = setInterval(() => {
        current += step;
        if (current >= target) {
          element.textContent = target;
          clearInterval(timer);
        } else {
          element.textContent = Math.floor(current);
        }
      }, 16);
    }

    // Intersection Observer for counter animation
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const counters = entry.target.querySelectorAll('.counter');
          counters.forEach(counter => {
            animateCounter(counter);
          });
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    // Observe the stats section
    const statsSection = document.querySelector('.bg-gradient-to-br');
    if (statsSection) {
      observer.observe(statsSection);
    }

    // Contact Form Handler
    const contactForm = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    const formMessage = document.getElementById('formMessage');
    
    if (contactForm && submitBtn && formMessage) {
      contactForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
          <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          Sending...
        `;
        
        // Hide previous messages
        formMessage.classList.add('hidden');
        
        try {
          const formData = new FormData(contactForm);
          
          const response = await fetch('contact_handler.php', {
            method: 'POST',
            body: formData
          });
          
          const result = await response.json();
          
          if (result.success) {
            // Show success message
            formMessage.className = 'p-4 rounded-lg bg-green-100 border border-green-400 text-green-700';
            formMessage.innerHTML = `
              <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                ${result.message}
              </div>
            `;
            formMessage.classList.remove('hidden');
            
            // Reset form
            contactForm.reset();
            
            // Scroll to message
            formMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
          } else {
            // Show error message
            formMessage.className = 'p-4 rounded-lg bg-red-100 border border-red-400 text-red-700';
            formMessage.innerHTML = `
              <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                ${result.error}
              </div>
            `;
            formMessage.classList.remove('hidden');
          }
          
        } catch (error) {
          console.error('Form submission error:', error);
          
          // Show error message
          formMessage.className = 'p-4 rounded-lg bg-red-100 border border-red-400 text-red-700';
          formMessage.innerHTML = `
            <div class="flex items-center">
              <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
              </svg>
              An error occurred. Please try again later.
            </div>
          `;
          formMessage.classList.remove('hidden');
        }
        
        // Reset button
        submitBtn.disabled = false;
        submitBtn.innerHTML = `
          <!-- Left Arrow (Hidden by default) -->
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 absolute -left-8 transition-all duration-800 group-hover:left-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18" />
          </svg>
          
          <!-- Button Text -->
          <span class="relative z-10 transition-transform duration-800 group-hover:translate-x-4">Send Message</span>
          
          <!-- Right Arrow -->
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 transition-all duration-800 group-hover:translate-x-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
          </svg>
          
          <!-- Animated Circle Background -->
          <div class="absolute inset-0 w-0 h-0 bg-green-100 rounded-full transition-all duration-800 group-hover:w-[220px] group-hover:h-[220px] group-hover:scale-[2.5] -z-10"></div>
          
          <!-- Border Effect -->
          <div class="absolute inset-0 border-2 border-white rounded-full transition-all duration-600 group-hover:rounded-xl"></div>
        `;
      });
    } else {
      console.error('Contact form elements not found:', {
        contactForm: !!contactForm,
        submitBtn: !!submitBtn,
        formMessage: !!formMessage
      });
    }
  });