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

// Weather API Configuration
const OPENWEATHER_API_KEY = '15762bddf1d93a155462788a883b9822';

// Map campsite name to city for weather API
function getCityForCampsite(name) {
  const map = {
    'Horton Plains': 'Nuwara Eliya',
    'Yala National Park': 'Tissamaharama',
    'Minneriya': 'Habarana',
    'Great western mountain': 'Nuwara Eliya',
    'Knuckles Five peaks': 'Matale',
    'Hulangala': 'Balangoda',
    'Wangedigala': 'Kalupahana',
    'Wali wanguwa': 'Badulla',
    'Bambaragala pathana': 'Kandy',
    'Idalgashinna': 'Haputale',
    'Chariotpath': 'Nuwara Eliya',
    'Kabaragala': 'Nawalapitiya',
    'Narangala': 'Badulla',
    'Haritha Kanda': 'Balangoda',
    'Blue beach Island': 'Trincomalee',
    'Usangoda': 'Hambantota',
    'Jungle Beach': 'Galle',
    'Ohiya': 'Ohiya',
    'Danigala': 'Ampara',
    'Rakshagala': 'Kegalle',
    'Punagala': 'Haputale',
  };
  return map[name] || 'Colombo';
}

// Weather fetch function for Reserve page
async function fetchWeatherReserve(event, campsiteName) {
  const btn = event.currentTarget;
  const city = getCityForCampsite(campsiteName);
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
    let alertType = null;
    let alertMsg = '';
    let alertColor = '';
    
    if (windKmh > 30) {
      alertType = 'danger';
      alertMsg = 'High Wind Alert';
      alertColor = 'bg-red-600 text-white';
    } else if (rain1h > 2) {
      alertType = 'danger';
      alertMsg = 'Heavy Rain Alert';
      alertColor = 'bg-red-600 text-white';
    } else if (aqiValue >= 4) {
      alertType = 'danger';
      alertMsg = 'Air Quality Alert';
      alertColor = 'bg-red-600 text-white';
    } else {
      alertType = 'ok';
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
          <div class="text-xs text-gray-500">${campsiteName}</div>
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

// Authentication check function
async function handleBookingClick(event, bookingUrl) {
    event.preventDefault();
    
    // Check if user is authenticated using multiple methods
    const isAuthenticated = await checkUserAuthentication();
    
    if (isAuthenticated) {
        // User is logged in, proceed with booking
        window.open(bookingUrl, '_blank');
    } else {
        // User is not logged in, show login prompt
        showLoginPrompt(bookingUrl);
    }
}

// STRICT authentication check function - ONLY allow properly authenticated users
async function checkUserAuthentication() {
    console.log('=== AUTHENTICATION CHECK START ===');
    
    // Method 1: Check JWT authentication (PRIMARY METHOD)
    if (typeof jwtAuth !== 'undefined' && jwtAuth.isAuthenticated()) {
        console.log('✅ User authenticated via JWT');
        return true;
    }
    
    // Method 2: Check authentication via API call (SECONDARY METHOD)
    try {
        const response = await fetch('api/check_auth.php');
        const data = await response.json();
        console.log('API Auth Response:', data);
        if (data.authenticated && data.user) {
            console.log('✅ User authenticated via API check');
            return true;
        }
    } catch (error) {
        console.log('❌ API auth check failed:', error);
    }
    
    // Method 3: Check for JWT token cookie (TERTIARY METHOD)
    const jwtCookie = document.cookie.split(';').find(cookie => 
        cookie.trim().startsWith('jwt_token=')
    );
    
    if (jwtCookie) {
        console.log('✅ User authenticated via JWT cookie');
        return true;
    }
    
    console.log('❌ User NOT authenticated - ALL methods failed');
    console.log('Cookies:', document.cookie);
    console.log('JWT Auth available:', typeof jwtAuth !== 'undefined');
    console.log('JWT Auth authenticated:', typeof jwtAuth !== 'undefined' ? jwtAuth.isAuthenticated() : 'N/A');
    
    return false;
}

// Login prompt modal
function showLoginPrompt(bookingUrl) {
    // Create modal overlay
    const modal = document.createElement('div');
    modal.id = 'loginPromptModal';
    modal.style.cssText = `
        position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
        background: rgba(0,0,0,0.8); z-index: 10000; display: flex; 
        align-items: center; justify-content: center;
    `;
    
    modal.innerHTML = `
        <div style="background: white; border-radius: 12px; padding: 30px; max-width: 400px; width: 90%; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
            <div style="margin-bottom: 20px;">
                <i class="fas fa-lock" style="font-size: 48px; color: #4DAF4A; margin-bottom: 15px;"></i>
                <h2 style="font-size: 24px; font-weight: bold; color: #333; margin-bottom: 10px;">Login Required</h2>
                <p style="color: #666; font-size: 16px; line-height: 1.5;">You need to be logged in to book a campsite. Please login first to continue with your booking.</p>
            </div>
            
            <div style="display: flex; gap: 12px; justify-content: center; margin-top: 25px;">
                <button onclick="closeLoginPrompt()" 
                        style="background: #6B7280; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: background 0.3s;">
                    Cancel
                </button>
                <button onclick="redirectToLogin('${bookingUrl}')" 
                        style="background: #4DAF4A; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: background 0.3s;">
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>Login Now
                </button>
            </div>
            
            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #E5E7EB;">
                <p style="color: #9CA3AF; font-size: 14px;">Don't have an account?</p>
                <button onclick="redirectToSignup()" 
                        style="background: none; border: none; color: #4DAF4A; font-weight: bold; cursor: pointer; text-decoration: underline; margin-top: 5px;">
                    Sign up here
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Add animation
    modal.style.opacity = '0';
    modal.style.transform = 'scale(0.9)';
    setTimeout(() => {
        modal.style.transition = 'all 0.3s ease';
        modal.style.opacity = '1';
        modal.style.transform = 'scale(1)';
    }, 10);
}

// Close login prompt
function closeLoginPrompt() {
    const modal = document.getElementById('loginPromptModal');
    if (modal) {
        modal.style.transition = 'all 0.3s ease';
        modal.style.opacity = '0';
        modal.style.transform = 'scale(0.9)';
        setTimeout(() => {
            modal.remove();
        }, 300);
    }
}

// Redirect to login page
function redirectToLogin(bookingUrl) {
    // Store the booking URL in sessionStorage for after login
    sessionStorage.setItem('pendingBookingUrl', bookingUrl);
    window.location.href = 'login.php';
}

// Redirect to signup
function redirectToSignup() {
    window.location.href = 'signup.php';
}

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
  // Initialize AOS
  if (typeof AOS !== 'undefined') {
    AOS.init({
      duration: 800,
      easing: 'ease-in-out',
      once: true
    });
  }

  // Make functions globally available
  window.toggleMobileMenu = toggleMobileMenu;
  window.fetchWeatherReserve = fetchWeatherReserve;
  window.showLoginPrompt = showLoginPrompt;
  window.closeLoginPrompt = closeLoginPrompt;
  window.redirectToLogin = redirectToLogin;
  window.redirectToSignup = redirectToSignup;
  window.checkUserAuthentication = checkUserAuthentication;
  
  // Check for pending booking after login
  const pendingBookingUrl = sessionStorage.getItem('pendingBookingUrl');
  if (pendingBookingUrl && typeof jwtAuth !== 'undefined' && jwtAuth.isAuthenticated()) {
    // User just logged in and has a pending booking
    sessionStorage.removeItem('pendingBookingUrl');
    setTimeout(() => {
      window.location.href = pendingBookingUrl;
    }, 1000); // Small delay to ensure login is complete
  }
});

// Alpine.js initialization
document.addEventListener('alpine:init', () => {
  console.log('Alpine.js initialized');
});

// Debug function to check authentication status
function debugAuthStatus() {
    console.log('=== AUTHENTICATION DEBUG ===');
    console.log('JWT Auth available:', typeof jwtAuth !== 'undefined');
    console.log('JWT Auth authenticated:', typeof jwtAuth !== 'undefined' ? jwtAuth.isAuthenticated() : 'N/A');
    console.log('Cookies:', document.cookie);
    console.log('LocalStorage user:', localStorage.getItem('user'));
    console.log('SessionStorage user:', sessionStorage.getItem('user'));
    console.log('Current path:', window.location.pathname);
    
    // Test API check
    fetch('api/check_auth.php')
        .then(response => response.json())
        .then(data => {
            console.log('API Auth Check:', data);
        })
        .catch(error => {
            console.log('API Auth Check Error:', error);
        });
}

// Make debug function globally available
window.debugAuthStatus = debugAuthStatus;
