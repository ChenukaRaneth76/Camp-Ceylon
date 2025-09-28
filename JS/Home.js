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



// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
  // Initialize AOS
  AOS.init();

  // Initialize Lucide icons
  lucide.createIcons();

  // Initialize search functionality
  initializeSearch();

  // Check for pending booking after login
  setTimeout(() => {
    const pendingBookingUrl = sessionStorage.getItem('pendingBookingUrl');
    if (pendingBookingUrl && typeof jwtAuth !== 'undefined' && jwtAuth.isAuthenticated()) {
      // User just logged in and has a pending booking
      sessionStorage.removeItem('pendingBookingUrl');
      setTimeout(() => {
        window.location.href = pendingBookingUrl;
      }, 1000); // Small delay to ensure login is complete
    }
  }, 2000); // Wait for JWT auth to initialize


// Slideshow Script

  const slides = [document.querySelector('.fade-img'), ...document.querySelectorAll('.animate-fade2')].filter(slide => slide !== null);

  if (slides.length > 0) {

    let current = 0;

    setInterval(() => {

      if (slides[current]) {

        slides[current].classList.add('hidden');

        current = (current + 1) % slides.length;

        if (slides[current]) {

          slides[current].classList.remove('hidden');

        }

      }

    }, 4000);

  }



  // Initialize Swiper
  const testimonialSwiper = new Swiper('.testimonialSwiper', {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    breakpoints: {
      640: {
        slidesPerView: 1,
      },
      768: {
        slidesPerView: 2,
      },
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    effect: 'slide',
    speed: 800,
  });

  // Navbar and Scroll Scripts
  let lastScroll = 0;

  const navbar = document.querySelector('.sticky-nav');

  

  window.addEventListener('scroll', () => {

    const currentScroll = window.pageYOffset;

    

    if (currentScroll <= 0) {

      navbar.classList.remove('nav-hidden');

      return;

    }

    

    if (currentScroll > lastScroll && !navbar.classList.contains('nav-hidden')) {

      navbar.classList.add('nav-hidden');

    } else if (currentScroll < lastScroll && navbar.classList.contains('nav-hidden')) {

      navbar.classList.remove('nav-hidden');

    }

    

    lastScroll = currentScroll;

  });



  // Scroll to Top Button

  const scrollButton = document.getElementById('scrollTop');

  

  if (scrollButton) {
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

  }


  // Mobile Menu Toggle

  const mobileMenuButton = document.querySelector('.md\\:hidden.text-white');

  const mobileMenu = document.querySelector('.md\\:hidden.hidden');



  if (mobileMenuButton && mobileMenu) {
  mobileMenuButton.addEventListener('click', () => {

    mobileMenu.classList.toggle('hidden');

  });

  }


  // News container scroll
  const container = document.getElementById('newsContainer');

  const scrollLeft = document.getElementById('scrollLeft');
  const scrollRight = document.getElementById('scrollRight');


  if (container && scrollLeft && scrollRight) {
    scrollLeft.onclick = () => container.scrollBy({ left: -320, behavior: 'smooth' });
    scrollRight.onclick = () => container.scrollBy({ left: 320, behavior: 'smooth' });
  }


  // Header scroll behavior
  let lastScrollTop = 0;

  const header = document.getElementById("mainHeader");



  if (header) {
  window.addEventListener("scroll", () => {

    const currentScroll = window.pageYOffset || document.documentElement.scrollTop;



    if (currentScroll > lastScrollTop && currentScroll > 80) {

      header.style.transform = "translateY(-100%)";

    } else {

      header.style.transform = "translateY(0)";

    }



    lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;

    });
  }
   

  // Check for return URL parameter and open login modal if needed

      const urlParams = new URLSearchParams(window.location.search);

      const returnUrl = urlParams.get('return_url');

      

      if (returnUrl) {

        sessionStorage.setItem('return_url', returnUrl);

        setTimeout(() => {

          document.body.__x.$data.loginModal = true;

        }, 100);

      }



     // Signup & Login AJAX logic

      // Signup

      const signupForm = document.getElementById('signup-form');

      if (signupForm) {

        signupForm.addEventListener('submit', async function(e) {

          e.preventDefault();

          const formData = new FormData(signupForm);

          const messageDiv = document.getElementById('signup-message');

          messageDiv.textContent = '';

          messageDiv.className = 'mb-2 text-center text-sm font-semibold';

          try {

            const res = await fetch('signup.php', {

              method: 'POST',

              body: formData,

              headers: { 'X-Requested-With': 'XMLHttpRequest' }

            });

            const data = await res.json();

            if (data.success) {

              messageDiv.textContent = 'Registration successful! Redirecting to login...';

              messageDiv.classList.add('text-green-600');

              setTimeout(() => {

                document.body.__x.$data.loginModal = true;

                document.body.__x.$data.signupModal = false;

                signupForm.reset();

              }, 2000);

            } else {

              messageDiv.textContent = data.error || 'Registration failed.';

              messageDiv.classList.add('text-red-600');

            }

          } catch (err) {

            messageDiv.textContent = 'An error occurred. Please try again.';

            messageDiv.classList.add('text-red-600');

          }

        });

      }


      // Login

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

          messageDiv.textContent = 'Login successful! Opening interface...';
              messageDiv.classList.add('text-green-600');

              setTimeout(() => {

                if (data.is_admin) {

              // Open admin interface in new tab
              const adminWindow = window.open('Admin/admin.php', '_blank');
              if (adminWindow) {
                adminWindow.focus();
                messageDiv.textContent = 'Admin interface opened in new tab!';
                showRoleNotification('admin');
              } else {
                // Fallback if popup blocked
                  window.location.href = 'Admin/admin.php';

              }
                } else if (data.is_owner) {

              // Open owner interface in new tab
              const ownerWindow = window.open('Owner/campsiteowner.php', '_blank');
              if (ownerWindow) {
                ownerWindow.focus();
                messageDiv.textContent = 'Owner interface opened in new tab!';
                showRoleNotification('owner');
              } else {
                // Fallback if popup blocked
                  window.location.href = 'Owner/campsiteowner.php';

              }
                } else {

              // Regular user - stay on current page
                  const returnUrl = sessionStorage.getItem('return_url');

                  if (returnUrl) {

                    sessionStorage.removeItem('return_url');

                    window.location.href = decodeURIComponent(returnUrl);

                  } else {

                // Refresh page to show logged-in state
                window.location.reload();
                  }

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

    });



      // Profile Modal Logic

      const userProfileBtn = document.getElementById('userProfileBtn');

      const profileModal = document.getElementById('profileModal');


function closeProfileModal() { 
  if (profileModal) profileModal.classList.add('hidden'); 
}

      if (userProfileBtn && profileModal) {

        userProfileBtn.addEventListener('click', () => profileModal.classList.remove('hidden'));

      }


      // Preview profile image

      function previewProfileImage(event) {

        const reader = new FileReader();

  reader.onload = function(){ 
    const preview = document.getElementById('profilePreview');
    if (preview) preview.src = reader.result; 
  };
        reader.readAsDataURL(event.target.files[0]);

      }


      // Profile AJAX

const profileForm = document.getElementById('profileForm');
if (profileForm) {
  profileForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        const msg = document.getElementById('profile-message');

    if (msg) {
        msg.textContent = '';

        msg.className = 'text-center text-sm font-semibold';

        

        try {

          const res = await fetch('update_profile.php', { method: 'POST', body: formData });

          const data = await res.json();

          if (data.success) {

            msg.textContent = 'Profile updated successfully!';

            msg.className = 'text-green-600 text-center text-sm font-semibold';

            // Update navbar username and image

            document.querySelectorAll('#userProfileBtn img').forEach(img => img.src = data.profile_image || 'IMG/default-user.png');

            document.querySelectorAll('#userProfileBtn span').forEach(span => span.textContent = data.username);

            setTimeout(closeProfileModal, 1200);

          } else {

            msg.textContent = data.error || 'Update failed.';

            msg.className = 'text-red-600 text-center text-sm font-semibold';

          }

        } catch (err) {

          console.error('Profile update error:', err);

          msg.textContent = 'Network error. Please try again.';

          msg.className = 'text-red-600 text-center text-sm font-semibold';

      }
        }

      });

}


       // Weather Fetch Logic for Campsite Cards

    const OPENWEATHER_API_KEY = '15762bddf1d93a155462788a883b9822';



    async function fetchWeather(event) {

      const btn = event.currentTarget;

      const city = btn.getAttribute('data-city');

      const weatherPanel = btn.parentElement.querySelector('.weather-panel .weather-content');

      if (!weatherPanel) return;

  
      // Show loading

      weatherPanel.innerHTML = '<div class="flex items-center justify-center h-24 w-full"><span class="animate-spin mr-2"><i class="fas fa-spinner"></i></span>Loading...</div>';

  
      try {

        // Fetch current weather

        const weatherRes = await fetch(`https://api.openweathermap.org/data/2.5/weather?q=${encodeURIComponent(city)}&appid=${OPENWEATHER_API_KEY}&units=metric`);

        const weatherData = await weatherRes.json();

        if (weatherData.cod !== 200) throw new Error(weatherData.message);

    
        // Fetch AQI (Air Pollution API, needs lat/lon)

        const { lat, lon } = weatherData.coord;

        let aqiValue = '--';

        let aqiLabel = '';

        let aqiColor = 'text-gray-800';

    
        try {

          const aqiRes = await fetch(`https://api.openweathermap.org/data/2.5/air_pollution?lat=${lat}&lon=${lon}&appid=${OPENWEATHER_API_KEY}`);

          const aqiData = await aqiRes.json();

          if (aqiData.list && aqiData.list[0] && aqiData.list[0].main && aqiData.list[0].main.aqi) {

            aqiValue = aqiData.list[0].main.aqi;

            switch (aqiValue) {

              case 1: aqiLabel = 'Good'; aqiColor = 'text-green-600'; break;

              case 2: aqiLabel = 'Fair'; aqiColor = 'text-lime-500'; break;

              case 3: aqiLabel = 'Moderate'; aqiColor = 'text-yellow-500'; break;

              case 4: aqiLabel = 'Poor'; aqiColor = 'text-orange-500'; break;

              case 5: aqiLabel = 'Very Poor'; aqiColor = 'text-red-600'; break;

              default: aqiLabel = 'Unknown'; aqiColor = 'text-gray-800';

            }

          } else {

            aqiValue = '--';

            aqiLabel = 'Unavailable';

          }

        } catch {}

    
        // Rule-based alert logic

        const windKmh = Math.round(weatherData.wind.speed * 3.6);

        const rain1h = weatherData.rain && weatherData.rain['1h'] ? weatherData.rain['1h'] : 0;

        let alertMsg = '';

        let alertColor = '';

    
        if (windKmh > 30) {

          alertMsg = 'High Wind Alert';

          alertColor = 'bg-red-600 text-white';

        } else if (rain1h > 2) {

          alertMsg = 'Heavy Rain Alert';

          alertColor = 'bg-red-600 text-white';

        } else if (aqiValue >= 4) {

          alertMsg = 'Air Quality Alert';

          alertColor = 'bg-red-600 text-white';

        } else {

          alertMsg = 'Weather OK';

          alertColor = 'bg-green-500 text-white';

        }

    
        // Update panel

        weatherPanel.innerHTML = `

          <div class="flex justify-center mb-2">

            <span class="px-3 py-1 rounded-full text-sm font-bold ${alertColor}">${alertMsg}</span>

          </div>

          <div class="flex items-center gap-3 mb-2">

            <i class="fas fa-cloud-sun text-blue-400 text-3xl animate-spin-slow"></i>

            <div>

              <div class="text-2xl font-bold text-blue-600">${Math.round(weatherData.main.temp)}°C</div>

              <div class="text-xs text-gray-500">${city}</div>

            </div>

          </div>

          <div class="flex justify-between text-sm text-gray-600 mt-2">

            <div class="flex flex-col items-center">

              <i class="fas fa-tint text-blue-300"></i>

              <span>Humidity</span>

              <span class="font-semibold text-gray-800">${weatherData.main.humidity}%</span>

            </div>

            <div class="flex flex-col items-center">

              <i class="fas fa-wind text-blue-300"></i>

              <span>Wind</span>

              <span class="font-semibold text-gray-800">${windKmh} km/h</span>

            </div>

            <div class="flex flex-col items-center">

              <i class="fas fa-smog text-gray-500"></i>

              <span>AQI</span>

              <span class="font-semibold ${aqiColor}">${aqiValue} <span class="text-xs">${aqiLabel}</span></span>

            </div>

          </div>

        `;

      } catch (err) {

        weatherPanel.innerHTML = `<div class='text-red-600 text-center'>Weather unavailable.<br>${err.message || ''}</div>`;

      }

    }

// Booking click handler
function handleBookingClick(event, url) {
  event.preventDefault();
  if (typeof window !== 'undefined' && window.sessionStorage) {
    // Check if user is logged in
    const isLoggedIn = document.querySelector('#userProfileBtn') !== null;
    if (!isLoggedIn) {
      // Store the booking URL and redirect to login
      sessionStorage.setItem('return_url', url);
      window.location.href = 'Home.php?return_url=' + encodeURIComponent(url);
    } else {
      // User is logged in, proceed to booking
      window.location.href = url;
    }
  } else {
    // Fallback if sessionStorage is not available
    window.location.href = url;
  }
}

// Search functionality
function initializeSearch() {
  // Find all search inputs
  const searchInputs = document.querySelectorAll('input[type="search"]');
  
  searchInputs.forEach((input) => {
    setupSearchWithSuggestions(input);
  });
}

// Setup search input with suggestions dropdown
function setupSearchWithSuggestions(searchInput) {
  let searchTimeout;
  let suggestionsDropdown;
  
  // Create suggestions dropdown
  suggestionsDropdown = document.createElement('div');
  suggestionsDropdown.className = 'search-suggestions absolute top-full left-0 w-full bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto';
  suggestionsDropdown.style.display = 'none';
  suggestionsDropdown.style.zIndex = '9999';
  suggestionsDropdown.style.position = 'absolute';
  
  // Make search input container relative
  const searchContainer = searchInput.closest('.relative') || searchInput.parentElement;
  
  // Check if container has overflow-hidden (desktop search case)
  const hasOverflowHidden = searchContainer.classList.contains('overflow-hidden');
  
  if (hasOverflowHidden) {
    // For desktop search with overflow-hidden, append to body instead
    suggestionsDropdown.style.position = 'fixed';
    suggestionsDropdown.style.zIndex = '99999';
    document.body.appendChild(suggestionsDropdown);
    
    // Position dropdown relative to search input
    const updateDropdownPosition = () => {
      const rect = searchInput.getBoundingClientRect();
      suggestionsDropdown.style.left = rect.left + 'px';
      suggestionsDropdown.style.top = (rect.bottom + 5) + 'px';
      suggestionsDropdown.style.width = rect.width + 'px';
    };
    
    // Store position update function for later use
    suggestionsDropdown.updatePosition = updateDropdownPosition;
  } else {
    // Normal case - append to container
    searchContainer.style.position = 'relative';
    searchContainer.appendChild(suggestionsDropdown);
  }
  
  // Handle input events
  searchInput.addEventListener('input', function() {
    const searchTerm = this.value.trim();
    
    // Clear previous timeout
    clearTimeout(searchTimeout);
    
    if (searchTerm.length < 2) {
      suggestionsDropdown.style.display = 'none';
      return;
    }
    
    // Debounce search requests
    searchTimeout = setTimeout(() => {
      fetchSearchSuggestions(searchTerm, suggestionsDropdown);
    }, 300);
  });
  
  // Handle Enter key
  searchInput.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
      const searchTerm = this.value.trim();
      if (searchTerm) {
        suggestionsDropdown.style.display = 'none';
        performSearch(searchTerm);
      }
    }
  });
  
  // Hide suggestions when clicking outside
  document.addEventListener('click', function(e) {
    if (!searchContainer.contains(e.target) && !suggestionsDropdown.contains(e.target)) {
      suggestionsDropdown.style.display = 'none';
    }
  });
  
  // Handle escape key
  searchInput.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      suggestionsDropdown.style.display = 'none';
    }
  });
  
  // Handle window resize for fixed positioned dropdowns
  if (hasOverflowHidden) {
    window.addEventListener('resize', function() {
      if (suggestionsDropdown.updatePosition) {
        suggestionsDropdown.updatePosition();
      }
    });
  }
}

// Fetch search suggestions from API
async function fetchSearchSuggestions(searchTerm, dropdown) {
  try {
    const response = await fetch(`api/search_suggestions.php?q=${encodeURIComponent(searchTerm)}`);
    const data = await response.json();
    
    if (data.success) {
      displaySuggestions(data.suggestions, dropdown);
    } else {
      console.error('Search suggestions error:', data.error);
      dropdown.style.display = 'none';
    }
  } catch (error) {
    console.error('Error fetching search suggestions:', error);
    dropdown.style.display = 'none';
  }
}

// Display suggestions in dropdown
function displaySuggestions(suggestions, dropdown) {
  if (suggestions.length === 0) {
    dropdown.innerHTML = '<div class="p-3 text-gray-500 text-sm">No campsites found</div>';
    dropdown.style.display = 'block';
    return;
  }
  
  dropdown.innerHTML = suggestions.map(suggestion => `
    <div class="suggestion-item p-3 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0" 
         onclick="selectSuggestion('${suggestion.url}')">
      <div class="font-medium text-gray-900">${suggestion.name}</div>
      <div class="text-sm text-gray-600">${suggestion.location} • ${suggestion.type}</div>
    </div>
  `).join('');
  
  dropdown.style.display = 'block';
  
  // Update position if dropdown is fixed positioned
  if (dropdown.updatePosition) {
    dropdown.updatePosition();
  }
}

// Handle suggestion selection
function selectSuggestion(url) {
  window.location.href = url;
}

// Perform search across campsites
function performSearch(searchTerm) {
  console.log('Searching for:', searchTerm);
  
  // Redirect to Reserve.html with search parameter
  const searchUrl = `Reserve.html?search=${encodeURIComponent(searchTerm)}`;
  window.location.href = searchUrl;
}

// Show role notification when admin/owner logs in
function showRoleNotification(role) {
  const notification = document.getElementById('role-notification');
  if (notification) {
    const roleText = role === 'admin' ? 'Admin' : 'Owner';
    notification.querySelector('strong').textContent = `${roleText} Interface Opened:`;
    notification.querySelector('.text-sm').textContent = `${roleText} interface opened in new tab! You can now manage multiple roles simultaneously.`;
    notification.classList.remove('hidden');
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
      notification.classList.add('hidden');
    }, 5000);
  }
}