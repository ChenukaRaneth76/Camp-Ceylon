<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Camp Ceylon - Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <script src="JS/Home.js" defer></script>
  <link rel="stylesheet" href="CSS/Home.css">
  
</head>
<body class="font-[Roboto] bg-[#FBFFF1] text-[#333333] scroll-smooth" x-data="{ loginModal: false, signupModal: false }">
  

  <!-- Navbar -->
  <nav class="bg-[#4DAF4A] text-[#F0FFF4] fixed w-full top-0 z-50 transition-all duration-300" x-data="{ showNav: true, lastScrollPosition: 0 }" x-init="window.addEventListener('scroll', () => {
    if (window.pageYOffset > lastScrollPosition && window.pageYOffset > 80) {
      showNav = false;
    } else {
      showNav = true;
    }
    lastScrollPosition = window.pageYOffset;
  })" :class="{ '-translate-y-full': !showNav }">
    <div class="max-w-7xl mx-auto px-4 py-3">
      <div class="flex items-center justify-between">
        <!-- Logo -->
        <div class="flex items-center space-x-3">
          <img src="IMG/lg.png" alt="Camp Ceylon" class="w-12 h-12 rounded-full shadow-lg object-cover" />
          <span class="text-2xl font-extrabold bg-gradient-to-r from-white to-yellow-200 bg-clip-text text-transparent">
            Camp Ceylon
          </span>
        </div>

        <!-- Desktop Navigation -->
        <div class="hidden md:flex items-center space-x-8 font-['SriLankan']">
          <a href="Home.html" class="hover:text-[#F4FFC3] transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-0 hover:after:w-full after:bg-[#F4FFC3] after:transition-all after:duration-300">Home</a>
          <!-- Campsites Dropdown -->
          <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
            <button @click="open = !open" class="hover:text-[#F4FFC3] transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-0 group-hover:after:w-full after:bg-[#F4FFC3] after:transition-all after:duration-300 flex items-center gap-1">
              Campsites
              <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg py-2 z-50 border border-gray-100" @click.away="open = false">
              <a href="Campsites.html" class="block px-5 py-3 text-gray-800 hover:bg-primary/10 hover:text-primary transition-colors duration-150">Campsite Map</a>
              <a href="Reserve.html" class="block px-5 py-3 text-gray-800 hover:bg-primary/10 hover:text-primary transition-colors duration-150">All Campsites</a>
            </div>
          </div>
          <a href="About.html" class="hover:text-[#F4FFC3] transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-0 hover:after:w-full after:bg-[#F4FFC3] after:transition-all after:duration-300">About Us</a>
          <a href="Contact.html" class="hover:text-[#F4FFC3] transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-0 hover:after:w-full after:bg-[#F4FFC3] after:transition-all after:duration-300">Contact</a>
          <a href="route.html" class="hover:text-[#F4FFC3] transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-0 hover:after:w-full after:bg-[#F4FFC3] after:transition-all after:duration-300">Track Route</a>
        </div>

        <!-- Right Section -->
        <div class="hidden md:flex items-center space-x-4">
          <!-- Search -->
          <div class="relative w-10 h-10 bg-gray-100 rounded-full overflow-hidden transition-all duration-300 hover:w-64 focus-within:w-64 hidden md:block">
            <input 
              type="search" 
              placeholder="Search..." 
              class="absolute inset-0 w-full h-full pl-12 pr-4 bg-transparent focus:outline-none text-gray-800"
            >
            <div class="absolute top-0 left-0 w-10 h-10 flex items-center justify-center">
              <svg class="h-5 w-5 text-gray-600" xmlns="http://www.w3.org/2000/svg"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1116.65 5.65a7.5 7.5 0 010 10.6z" />
              </svg>
            </div>
          </div>

          <!-- Auth Icons -->
          <div class="flex items-center space-x-3">
            <?php if (isset($_SESSION['username'])): ?>
              <button id="userProfileBtn" class="flex items-center gap-2 focus:outline-none group relative">
                <img src="<?php echo isset($_SESSION['profile_image']) && $_SESSION['profile_image'] ? htmlspecialchars($_SESSION['profile_image']) : 'IMG/default-user.png'; ?>" alt="User" class="w-9 h-9 rounded-full object-cover border-2 border-white shadow group-hover:ring-2 group-hover:ring-primary transition-all duration-200" />
                <span class="text-white font-semibold hidden md:inline-block"> <?php echo htmlspecialchars($_SESSION['username']); ?> </span>
              </button>
              <a href="logout.php" class="ml-2 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white text-primary font-semibold shadow hover:bg-primary hover:text-white transition-all duration-200" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
                Logout
              </a>
            <?php else: ?>
              <button @click="loginModal = true" class="text-white hover:text-secondary transition-colors duration-300 p-2" title="Login or Register">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
              </button>
            <?php endif; ?>
          </div>
        </div>

        <!-- Mobile Menu Button -->
        <button class="md:hidden text-white p-2 focus:outline-none">
          <i class="fas fa-bars text-2xl"></i>
        </button>
      </div>

      <!-- Mobile Menu -->
      <div class="md:hidden hidden">
        <div class="pt-4 pb-3 space-y-3">
          <a href="#" class="block px-4 py-2 hover:bg-secondary hover:text-dark rounded-lg transition-colors duration-200">Home</a>
          <a href="Campsites.html" class="block px-4 py-2 hover:bg-secondary hover:text-dark rounded-lg transition-colors duration-200">Campsites</a>
          <a href="About.html" class="block px-4 py-2 hover:bg-secondary hover:text-dark rounded-lg transition-colors duration-200">About Us</a>
          <a href="#contact" class="block px-4 py-2 hover:bg-secondary hover:text-dark rounded-lg transition-colors duration-200">Contact</a>
          
          <!-- Mobile Search -->
          <div class="px-4 py-2">
            <div class="relative">
              <input type="search" 
                     placeholder="Search campsites..." 
                     class="w-full px-4 py-2 rounded-lg bg-secondary/50 placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-primary">
              <button class="absolute right-3 top-1/2 -translate-y-1/2">
                <i class="fas fa-search text-primary"></i>
              </button>
            </div>
          </div>

          <!-- Mobile Auth Buttons -->
          <div class="px-4 py-2 space-y-2">
            <a href="#" class="block px-4 py-2 text-center bg-white text-primary rounded-lg hover:bg-primary hover:text-white transition-colors duration-300 font-medium">
              Login
            </a>
            <a href="#" class="block px-4 py-2 text-center bg-secondary text-primary rounded-lg hover:bg-primary hover:text-white transition-colors duration-300 font-medium">
              Register Campsite
            </a>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <div class="relative h-screen mt-16">
    <div class="absolute top-0 right-0 z-10 flex flex-col items-end text-right px-8 pt-12 w-full max-w-2xl ml-auto">
      <h1 class="text-4xl md:text-6xl font-bold mb-2 drop-shadow-lg typing-animation font-['SriLankan'] text-[#00b818]">
        Discover<br />Sri Lanka's<br />Top Campsites
      </h1>
      <p class="text-xl md:text-2xl drop-shadow-md typing-animation-delay font-['Pacifico'] text-[#007f13]">
        Adventure, nature & wildlife – all in one place
      </p>
    </div>
    <div class="absolute inset-0 z-0">
      <img src="IMG/main.jpg" class="w-full h-full object-cover rounded-b-[10px]" />
    </div>
  </div>


  <!-- Campsite Cards -->
  <section class="py-20 px-4 md:px-8 bg-white">
    <div class="max-w-7xl mx-auto">
      <h2 class="text-4xl font-bold text-center mb-12 text-gray-800 font-['SriLankan']" data-aos="fade-up">Popular Campsites</h2>
      <div class="flex justify-end mb-4">
        <a href="Campsites.html" class="inline-flex items-center gap-2 text-primary font-semibold hover:underline hover:text-dark transition-colors duration-200 text-lg group">
          View all campsites
          <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-200"></i>
        </a>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <!-- Horton Plains Card -->
        <div class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden" data-aos="fade-up" x-data="{ showWeather: false }">
          <div class="relative h-64 overflow-hidden">
            <img src="IMG/hp.jpg" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="Horton Plains" />
            <!-- Cloud Icon Button -->
            <button @click="showWeather = !showWeather; if(showWeather) fetchWeather($event)" data-city="Nuwara Eliya" class="cloud-btn absolute top-3 right-3 bg-white/80 hover:bg-white text-blue-400 hover:text-blue-600 rounded-full p-2 shadow transition-all duration-200 focus:outline-none">
              <i class="fas fa-cloud text-2xl animate-pulse"></i>
            </button>
            <!-- Weather Panel -->
            <div x-show="showWeather" @click.away="showWeather = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90" class="weather-panel absolute top-14 right-3 bg-white border border-blue-200 rounded-xl shadow-lg p-4 w-56 z-20">
              <div class="weather-content">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fas fa-cloud-sun text-blue-400 text-3xl animate-spin-slow"></i>
                  <div>
                    <div class="text-2xl font-bold text-blue-600">--°C</div>
                    <div class="text-xs text-gray-500">Horton Plains</div>
                  </div>
                </div>
                <div class="flex justify-between text-sm text-gray-600 mt-2">
                  <div class="flex flex-col items-center">
                    <i class="fas fa-tint text-blue-300"></i>
                    <span>Humidity</span>
                    <span class="font-semibold text-gray-800">--%</span>
                  </div>
                  <div class="flex flex-col items-center">
                    <i class="fas fa-wind text-blue-300"></i>
                    <span>Wind</span>
                    <span class="font-semibold text-gray-800">-- km/h</span>
                  </div>
                  <div class="flex flex-col items-center">
                    <i class="fas fa-sun text-yellow-400"></i>
                    <span>UV</span>
                    <span class="font-semibold text-gray-800">--</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-2xl font-bold mb-3 text-gray-800 font-['SriLankan']">Horton Plains</h3>
            <p class="text-gray-600 mb-4">Breathtaking views and lush trails in the highlands.</p>
            <div class="flex items-center mb-4">
              <div class="flex text-yellow-400">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
              <span class="text-sm text-gray-500 ml-2">(5/5)</span>
            </div>
            <button onclick="handleBookingClick(event, 'Booking.html')" class="relative w-[180px] h-[50px] rounded-md bg-primary hover:bg-dark text-white font-semibold text-xl flex items-center overflow-hidden group/btn transition-all duration-500">
              <span class="absolute h-10 w-[70px] flex justify-center items-center transition-all duration-500 group-hover/btn:w-[175px]">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 0 0 .495-7.468 5.99 5.99 0 0 0-1.925 3.547 5.975 5.975 0 0 1-2.133-1.001A3.75 3.75 0 0 0 12 18Z" />
                </svg>
              </span>
              <span class="translate-x-[55px] transition-all duration-500 group-hover/btn:opacity-0">Book Now</span>
            </button>
          </div>
        </div>

        <!-- Yala Card -->
        <div class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden" data-aos="fade-up" data-aos-delay="100" x-data="{ showWeather: false }">
          <div class="relative h-64 overflow-hidden">
            <img src="IMG/yala.jpg" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="Yala National Park" />
            <!-- Cloud Icon Button -->
            <button @click="showWeather = !showWeather; if(showWeather) fetchWeather($event)" data-city="Yala National Park" class="cloud-btn absolute top-3 right-3 bg-white/80 hover:bg-white text-blue-400 hover:text-blue-600 rounded-full p-2 shadow transition-all duration-200 focus:outline-none">
              <i class="fas fa-cloud text-2xl animate-pulse"></i>
            </button>
            <!-- Weather Panel -->
            <div x-show="showWeather" @click.away="showWeather = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90" class="weather-panel absolute top-14 right-3 bg-white border border-blue-200 rounded-xl shadow-lg p-4 w-56 z-20">
              <div class="weather-content">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fas fa-cloud-sun text-blue-400 text-3xl animate-spin-slow"></i>
                  <div>
                    <div class="text-2xl font-bold text-blue-600">--°C</div>
                    <div class="text-xs text-gray-500">Yala National Park</div>
                  </div>
                </div>
                <div class="flex justify-between text-sm text-gray-600 mt-2">
                  <div class="flex flex-col items-center">
                    <i class="fas fa-tint text-blue-300"></i>
                    <span>Humidity</span>
                    <span class="font-semibold text-gray-800">--%</span>
                  </div>
                  <div class="flex flex-col items-center">
                    <i class="fas fa-wind text-blue-300"></i>
                    <span>Wind</span>
                    <span class="font-semibold text-gray-800">-- km/h</span>
                  </div>
                  <div class="flex flex-col items-center">
                    <i class="fas fa-sun text-yellow-400"></i>
                    <span>UV</span>
                    <span class="font-semibold text-gray-800">--</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-2xl font-bold mb-3 text-gray-800 font-['SriLankan']">Yala National Park</h3>
            <p class="text-gray-600 mb-4">Explore wildlife and safari experiences like no other.</p>
            <div class="flex items-center mb-4">
              <div class="flex text-yellow-400">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
              </div>
              <span class="text-sm text-gray-500 ml-2">(4.5/5)</span>
            </div>
            <button onclick="handleBookingClick(event, 'Booking.html')" class="relative w-[180px] h-[50px] rounded-md bg-primary hover:bg-dark text-white font-semibold text-xl flex items-center overflow-hidden group/btn transition-all duration-500">
              <span class="absolute h-10 w-[70px] flex justify-center items-center transition-all duration-500 group-hover/btn:w-[175px]">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 0 0 .495-7.468 5.99 5.99 0 0 0-1.925 3.547 5.975 5.975 0 0 1-2.133-1.001A3.75 3.75 0 0 0 12 18Z" />
                </svg>
              </span>
              <span class="translate-x-[55px] transition-all duration-500 group-hover/btn:opacity-0">Book Now</span>
            </button>
          </div>
        </div>

        <!-- Minneriya Card -->
        <div class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden" data-aos="fade-up" data-aos-delay="200" x-data="{ showWeather: false }">
          <div class="relative h-64 overflow-hidden">
            <img src="IMG/mnn.jpeg" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="Minneriya" />
            <!-- Cloud Icon Button -->
            <button @click="showWeather = !showWeather; if(showWeather) fetchWeather($event)" data-city="Habarana" class="cloud-btn absolute top-3 right-3 bg-white/80 hover:bg-white text-blue-400 hover:text-blue-600 rounded-full p-2 shadow transition-all duration-200 focus:outline-none">
              <i class="fas fa-cloud text-2xl animate-pulse"></i>
            </button>
            <!-- Weather Panel -->
            <div x-show="showWeather" @click.away="showWeather = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90" class="weather-panel absolute top-14 right-3 bg-white border border-blue-200 rounded-xl shadow-lg p-4 w-56 z-20">
              <div class="weather-content">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fas fa-cloud-sun text-blue-400 text-3xl animate-spin-slow"></i>
                  <div>
                    <div class="text-2xl font-bold text-blue-600">--°C</div>
                    <div class="text-xs text-gray-500">Minneriya</div>
                  </div>
                </div>
                <div class="flex justify-between text-sm text-gray-600 mt-2">
                  <div class="flex flex-col items-center">
                    <i class="fas fa-tint text-blue-300"></i>
                    <span>Humidity</span>
                    <span class="font-semibold text-gray-800">--%</span>
                  </div>
                  <div class="flex flex-col items-center">
                    <i class="fas fa-wind text-blue-300"></i>
                    <span>Wind</span>
                    <span class="font-semibold text-gray-800">-- km/h</span>
                  </div>
                  <div class="flex flex-col items-center">
                    <i class="fas fa-sun text-yellow-400"></i>
                    <span>UV</span>
                    <span class="font-semibold text-gray-800">--</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-2xl font-bold mb-3 text-gray-800 font-['SriLankan']">Minneriya</h3>
            <p class="text-gray-600 mb-4">Home to the iconic elephant gathering and stunning lakes.</p>
            <div class="flex items-center mb-4">
              <div class="flex text-yellow-400">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
              <span class="text-sm text-gray-500 ml-2">(5/5)</span>
            </div>
            <button onclick="handleBookingClick(event, 'Booking.html')" class="relative w-[180px] h-[50px] rounded-md bg-primary hover:bg-dark text-white font-semibold text-xl flex items-center overflow-hidden group/btn transition-all duration-500">
              <span class="absolute h-10 w-[70px] flex justify-center items-center transition-all duration-500 group-hover/btn:w-[175px]">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 0 0 .495-7.468 5.99 5.99 0 0 0-1.925 3.547 5.975 5.975 0 0 1-2.133-1.001A3.75 3.75 0 0 0 12 18Z" />
                </svg>
              </span>
              <span class="translate-x-[55px] transition-all duration-500 group-hover/btn:opacity-0">Book Now</span>
            </button>
          </div>
        </div>

      </div>
    </div>
  </section>

    <!-- About Us Section -->
  <section id="about" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div class="space-y-6" data-aos="fade-right">
          <h2 class="text-4xl font-bold text-gray-800 font-['SriLankan']">About Camp Ceylon</h2>
          <p class="text-gray-600 leading-relaxed">
            Camp Ceylon is your premier gateway to Sri Lanka's most breathtaking camping experiences. We connect nature enthusiasts with carefully curated campsites across the island, ensuring unforgettable adventures in the heart of nature.
          </p>
          <p class="text-gray-600 leading-relaxed">
            Our platform brings together camping enthusiasts and campsite owners, creating a community dedicated to sustainable tourism and authentic outdoor experiences.
          </p>
          <div class="flex gap-4">
            <div class="text-center">
              <h3 class="text-3xl font-bold text-green-600">50+</h3>
              <p class="text-gray-600">Campsites</p>
            </div>
            <div class="text-center">
              <h3 class="text-3xl font-bold text-green-600">1000+</h3>
              <p class="text-gray-600">Happy Campers</p>
            </div>
            <div class="text-center">
              <h3 class="text-3xl font-bold text-green-600">4.8/5</h3>
              <p class="text-gray-600">Rating</p>
            </div>
          </div>
        </div>
        <div class="relative" data-aos="fade-left">
          <img src="IMG/banner.jpg" alt="Camping Experience" class="rounded-lg shadow-xl">
          <div class="absolute -bottom-6 -right-6 bg-green-600 text-white p-6 rounded-lg shadow-lg">
            <p class="text-xl font-bold font-['SriLankan']">Discover Nature</p>
            <p>Experience the best of Sri Lanka</p>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- Services Section -->
  <section class="py-20 px-4 md:px-8 bg-gray-50">
    <div class="max-w-7xl mx-auto">
      <h2 class="text-4xl font-bold text-center mb-16 text-gray-800 font-['SriLankan']" data-aos="fade-up">Our Services</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Booking System -->
        <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1" data-aos="fade-up">
          <div class="w-16 h-16 bg-secondary rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <i class="fas fa-calendar-check text-2xl text-dark"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-800 mb-4 text-center font-['SriLankan']">Smart Booking</h3>
          <p class="text-gray-600 text-center">Easily check availability and book your preferred campsite online with real-time updates.</p>
        </div>

        <!-- Permission Generation -->
        <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1" data-aos="fade-up" data-aos-delay="100">
          <div class="w-16 h-16 bg-secondary rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <i class="fas fa-file-alt text-2xl text-dark"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-800 mb-4 text-center font-['SriLankan']">Permission Documents</h3>
          <p class="text-gray-600 text-center">Get automatic PDF permission documents after booking — hassle-free and instant.</p>
        </div>

        <!-- Offline Map -->
        <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1" data-aos="fade-up" data-aos-delay="200">
          <div class="w-16 h-16 bg-secondary rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <i class="fas fa-map text-2xl text-dark"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-800 mb-4 text-center font-['SriLankan']">Offline Map Access</h3>
          <p class="text-gray-600 text-center">Navigate even in remote areas with our downloadable offline maps powered by Leaflet.js.</p>
        </div>

      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="py-20 px-4 md:px-8 bg-white">
    <div class="max-w-7xl mx-auto">
      <h2 class="text-4xl font-bold text-center mb-16 text-gray-800 font-['SriLankan']" data-aos="fade-up">What Our Campers Say</h2>
      <!-- Testimonials Swiper: Remove arrows, keep only dots, add Find More button to each card -->
      <div class="swiper testimonialSwiper" data-aos="fade-up">
        <div class="swiper-wrapper">
          <!-- Testimonial 1 -->
          <div class="swiper-slide flex flex-col md:flex-row items-center bg-white rounded-2xl shadow-lg p-8 relative overflow-hidden">
            <svg class="absolute left-0 bottom-0 w-32 h-32 opacity-10 text-green-700" fill="none" viewBox="0 0 100 100">
              <ellipse cx="50" cy="80" rx="40" ry="15" fill="currentColor"/>
              <rect x="45" y="60" width="10" height="30" fill="currentColor"/>
              <polygon points="50,20 30,60 70,60" fill="currentColor"/>
            </svg>
            <div class="flex-1 z-10 text-left flex flex-col justify-between">
              <div>
                <div class="text-sm text-green-700 font-semibold mb-2">/ FROM OUR CAMPERS</div>
                <div class="text-2xl md:text-3xl font-light text-gray-800 mb-6">
                  "මේ ලෝකයේ මට මුනගැසුනු හොදම දේ "ස්භාදහමයි" "
                </div>
                <div class="font-bold text-gray-700">DINESH PATHUM</div>
                <div class="text-gray-500 text-sm">Wildlife Hiker</div>
              </div>
              <div class="mt-4 flex justify-end">
                <a href="reviews.html#joshd" class="text-primary text-xs font-semibold px-3 py-1 rounded-full border border-primary hover:bg-primary hover:text-white transition-colors duration-200">Find More</a>
              </div>
            </div>
            <div class="relative ml-0 md:ml-12 mt-8 md:mt-0 z-10">
              <div class="absolute -top-4 -left-4 w-28 h-28 bg-green-200 rounded-lg -z-10"></div>
              <img src="IMG/DP.png" alt="Josh D." class="w-24 h-24 rounded-lg object-cover border-4 border-white shadow-lg relative z-10" />
              <svg class="absolute -bottom-4 -right-4 w-16 h-16" fill="none" viewBox="0 0 64 64">
                <rect x="8" y="8" width="48" height="48" stroke="#4DAF4A" stroke-width="2" />
                <line x1="0" y1="64" x2="64" y2="0" stroke="#A8D8B9" stroke-width="2"/>
              </svg>
            </div>
          </div>
          <!-- Testimonial 2 -->
          <div class="swiper-slide flex flex-col md:flex-row items-center bg-white rounded-2xl shadow-lg p-8 relative overflow-hidden">
            <svg class="absolute left-0 bottom-0 w-32 h-32 opacity-10 text-green-700" fill="none" viewBox="0 0 100 100">
              <ellipse cx="50" cy="80" rx="40" ry="15" fill="currentColor"/>
              <rect x="45" y="60" width="10" height="30" fill="currentColor"/>
              <polygon points="50,20 30,60 70,60" fill="currentColor"/>
            </svg>
            <div class="flex-1 z-10 text-left flex flex-col justify-between">
              <div>
                <div class="text-sm text-green-700 font-semibold mb-2">/ FROM OUR CAMPERS</div>
                <div class="text-2xl md:text-3xl font-light text-gray-800 mb-6 font-['SriLankan']">
                  "The best camping experience I've had in Sri Lanka. Highly recommended!"
                </div>
                <div class="font-bold text-gray-700">SAILOR</div>
                <div class="text-gray-500 text-sm">Nature Enthusiast</div>
              </div>
              <div class="mt-4 flex justify-end">
                <a href="reviews.html#sailor" class="text-primary text-xs font-semibold px-3 py-1 rounded-full border border-primary hover:bg-primary hover:text-white transition-colors duration-200">Find More</a>
              </div>
            </div>
            <div class="relative ml-0 md:ml-12 mt-8 md:mt-0 z-10">
              <div class="absolute -top-4 -left-4 w-28 h-28 bg-green-200 rounded-lg -z-10"></div>
              <img src="IMG/SAILOR.png" alt="Sailor" class="w-24 h-24 rounded-lg object-cover border-4 border-white shadow-lg relative z-10" />
              <svg class="absolute -bottom-4 -right-4 w-16 h-16" fill="none" viewBox="0 0 64 64">
                <rect x="8" y="8" width="48" height="48" stroke="#4DAF4A" stroke-width="2" />
                <line x1="0" y1="64" x2="64" y2="0" stroke="#A8D8B9" stroke-width="2"/>
              </svg>
            </div>
          </div>
          <!-- Testimonial 3 -->
          <div class="swiper-slide flex flex-col md:flex-row items-center bg-white rounded-2xl shadow-lg p-8 relative overflow-hidden">
            <svg class="absolute left-0 bottom-0 w-32 h-32 opacity-10 text-green-700" fill="none" viewBox="0 0 100 100">
              <ellipse cx="50" cy="80" rx="40" ry="15" fill="currentColor"/>
              <rect x="45" y="60" width="10" height="30" fill="currentColor"/>
              <polygon points="50,20 30,60 70,60" fill="currentColor"/>
            </svg>
            <div class="flex-1 z-10 text-left flex flex-col justify-between">
              <div>
                <div class="text-sm text-green-700 font-semibold mb-2">/ FROM OUR CAMPERS</div>
                <div class="text-2xl md:text-3xl font-light text-gray-800 mb-6 font-['SriLankan']">
                  "Amazing staff and beautiful locations. Will visit again!"
                </div>
                <div class="font-bold text-gray-700">HIMAL KARUN∆ARACHCHI.</div>
                <div class="text-gray-500 text-sm">Adventure Seeker</div>
              </div>
              <div class="mt-4 flex justify-end">
                <a href="reviews.html#nimalf" class="text-primary text-xs font-semibold px-3 py-1 rounded-full border border-primary hover:bg-primary hover:text-white transition-colors duration-200">Find More</a>
              </div>
            </div>
            <div class="relative ml-0 md:ml-12 mt-8 md:mt-0 z-10">
              <div class="absolute -top-4 -left-4 w-28 h-28 bg-green-200 rounded-lg -z-10"></div>
              <img src="IMG/HIMAL.png" alt="Nimal F." class="w-24 h-24 rounded-lg object-cover border-4 border-white shadow-lg relative z-10" />
              <svg class="absolute -bottom-4 -right-4 w-16 h-16" fill="none" viewBox="0 0 64 64">
                <rect x="8" y="8" width="48" height="48" stroke="#4DAF4A" stroke-width="2" />
                <line x1="0" y1="64" x2="64" y2="0" stroke="#A8D8B9" stroke-width="2"/>
              </svg>
            </div>
          </div>
          <!-- Testimonial 4 -->
          <div class="swiper-slide flex flex-col md:flex-row items-center bg-white rounded-2xl shadow-lg p-8 relative overflow-hidden">
            <svg class="absolute left-0 bottom-0 w-32 h-32 opacity-10 text-green-700" fill="none" viewBox="0 0 100 100">
              <ellipse cx="50" cy="80" rx="40" ry="15" fill="currentColor"/>
              <rect x="45" y="60" width="10" height="30" fill="currentColor"/>
              <polygon points="50,20 30,60 70,60" fill="currentColor"/>
            </svg>
            <div class="flex-1 z-10 text-left flex flex-col justify-between">
              <div>
                <div class="text-sm text-green-700 font-semibold mb-2">/ FROM OUR CAMPERS</div>
                <div class="text-2xl md:text-3xl font-light text-gray-800 mb-6 font-['SriLankan']">
                  "Perfect for families and solo travelers alike. Loved the forest vibes!"
                </div>
                <div class="font-bold text-gray-700">TRIP PISSO</div>
                <div class="text-gray-500 text-sm">Family Camper</div>
              </div>
              <div class="mt-4 flex justify-end">
                <a href="reviews.html#sandunip" class="text-primary text-xs font-semibold px-3 py-1 rounded-full border border-primary hover:bg-primary hover:text-white transition-colors duration-200">Find More</a>
              </div>
            </div>
            <div class="relative ml-0 md:ml-12 mt-8 md:mt-0 z-10">
              <div class="absolute -top-4 -left-4 w-28 h-28 bg-green-200 rounded-lg -z-10"></div>
              <img src="IMG/trippiiso.png" alt="Sanduni P." class="w-24 h-24 rounded-lg object-cover border-4 border-white shadow-lg relative z-10" />
              <svg class="absolute -bottom-4 -right-4 w-16 h-16" fill="none" viewBox="0 0 64 64">
                <rect x="8" y="8" width="48" height="48" stroke="#4DAF4A" stroke-width="2" />
                <line x1="0" y1="64" x2="64" y2="0" stroke="#A8D8B9" stroke-width="2"/>
              </svg>
            </div>
          </div>
        </div>
        <!-- Swiper Pagination Dots Only -->
        <div class="swiper-pagination !bottom-0"></div>
      </div>
    </div>
  </section>
  
  
  <!-- Contact Section -->
  <section id="contact" class="py-20 px-4 md:px-8 bg-gray-50">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-800 mb-4 font-['SriLankan']" data-aos="fade-up">Nature Is Calling — Contact Us</h2>
        <p class="text-gray-600 text-lg" data-aos="fade-up" data-aos-delay="100">We're here to answer all your questions about Sri Lanka's campsites, guides, and wildlife zones. Drop us a message, and we'll help you gear up for the wild.</p>
      </div>
      <div class="flex flex-col md:flex-row justify-center items-center gap-8 py-8">
        <!-- Contact Card -->
        <div class="relative bg-white/90 shadow-2xl rounded-2xl p-8 w-80 flex flex-col items-center hover:scale-105 transition-all duration-300">
          <div class="mb-4">
            <svg class="w-14 h-14 text-green-600" fill="currentColor" viewBox="0 0 512 512">
              <path d="M280 0C408.1 0 512 103.9 512 232c0 13.3-10.7 24-24 24s-24-10.7-24-24c0-101.6-82.4-184-184-184c-13.3 0-24-10.7-24-24s10.7-24 24-24zm8 192a32 32 0 1 1 0 64 32 32 0 1 1 0-64zm-32-72c0-13.3 10.7-24 24-24c75.1 0 136 60.9 136 136c0 13.3-10.7 24-24 24s-24-10.7-24-24c0-48.6-39.4-88-88-88c-13.3 0-24-10.7-24-24zM117.5 1.4c19.4-5.3 39.7 4.6 47.4 23.2l40 96c6.8 16.3 2.1 35.2-11.6 46.3L144 207.3c33.3 70.4 90.3 127.4 160.7 160.7L345 318.7c11.2-13.7 30-18.4 46.3-11.6l96 40c18.6 7.7 28.5 28 23.2 47.4l-24 88C481.8 499.9 466 512 448 512C200.6 512 0 311.4 0 64C0 46 12.1 30.2 29.5 25.4l88-24z"/>
            </svg>
          </div>
          <div class="text-2xl font-bold text-green-800 mb-2 font-['SriLankan']">Contact</div>
          <ul class="space-y-3 text-gray-700 text-lg mt-2">
            <li class="flex items-center gap-2">
              <svg class="w-6 h-6 text-green-500 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
              </svg>
              
              Tel: (+94) 71 234 5678
            </li>
            <li class="flex items-center gap-2">
              <svg class="w-6 h-6 text-green-500" fill="currentColor" viewBox="0 0 512 512">
                <path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176V384c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/>
              </svg>
              Email: info@campceylon.lk
            </li>
          </ul>
        </div>

         <!-- Team Card -->
         <div class="relative bg-white/90 shadow-2xl rounded-2xl p-8 w-80 flex flex-col items-center hover:scale-105 transition-all duration-300">
          <div class="mb-4 rounded-full bg-gradient-to-tr from-green-200 via-green-100 to-green-300 p-2">
            <svg class="w-14 h-14 text-green-700" fill="currentColor" viewBox="0 0 448 512">
              <path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z"/>
            </svg>
          </div>
          <div class="text-2xl font-bold text-green-800 mb-2 font-['SriLankan']">Our Team</div>
          <div class="text-gray-700 text-lg text-center">Friendly guides & support</div>
          <div class="flex justify-center gap-4 mt-4">
            <a href="#" class="hover:scale-125 transition-transform" aria-label="Facebook">
              <i class="fab fa-facebook-f text-green-500 text-2xl"></i>
            </a>
            <a href="#" class="hover:scale-125 transition-transform" aria-label="Instagram">
              <i class="fab fa-instagram text-green-500 text-2xl"></i>
            </a>
            <a href="#" class="hover:scale-125 transition-transform" aria-label="TikTok">
              <i class="fab fa-tiktok text-green-500 text-2xl"></i>
            </a>
          </div>
        </div>
        
        <!-- Address Card -->
        <div class="relative bg-white/90 shadow-2xl rounded-2xl p-8 w-80 flex flex-col items-center hover:scale-105 transition-all duration-300">
          <div class="mb-4">
            <svg class="w-14 h-14 text-green-600" fill="currentColor" viewBox="0 0 576 512">
              <path d="M575.8 255.5c0 18-15 32.1-32 32.1h-32l.7 160.2c0 2.7-.2 5.4-.5 8.1V472c0 22.1-17.9 40-40 40H456c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1H416 392c-22.1 0-40-17.9-40-40V448 384c0-17.7-14.3-32-32-32H256c-17.7 0-32 14.3-32 32v64 24c0 22.1-17.9 40-40 40H160 128.1c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2H104c-22.1 0-40-17.9-40-40V360c0-.9 0-1.9 .1-2.8V287.6H32c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z"/>
            </svg>
          </div>
          <div class="text-2xl font-bold text-green-800 mb-2 font-['SriLankan']">Address</div>
          <div class="text-gray-700 text-lg text-center">Colombo, Sri Lanka</div>
        </div>
       
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-primary text-white relative">
    <!-- Newsletter Section (Overlapping) -->
    <div class="absolute -top-20 left-1/2 transform -translate-x-1/2 w-full max-w-2xl px-4">
      <div class="bg-white rounded-2xl shadow-2xl p-8">
        <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center font-['SriLankan']">Subscribe to Our Newsletter</h3>
        <p class="text-gray-600 text-center mb-6">Stay updated with our latest camping adventures and exclusive offers!</p>
        <div class="flex gap-2">
          <input type="email" placeholder="Enter your email" 
                 class="flex-1 px-4 py-3 rounded-lg bg-gray-50 text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary border border-gray-200">
          <button class="px-6 py-3 bg-primary text-white font-medium rounded-lg hover:bg-dark transition-colors duration-200">
            Subscribe
          </button>
        </div>
      </div>
    </div>

    <!-- Footer Content -->
    <div class="max-w-7xl mx-auto px-4 pt-40 pb-12">
      <!-- Main Footer Grid -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
        <!-- Company Info -->
        <div class="space-y-4">
          <div class="flex items-center space-x-3">
            <img src="IMG/lg.png" alt="Camp Ceylon" class="w-16 h-16 rounded-full shadow-lg object-cover" />
            <span class="text-2xl font-extrabold bg-gradient-to-r from-white to-yellow-200 bg-clip-text text-transparent">
              Camp Ceylon
            </span>
          </div>
          <p class="text-gray-200 leading-relaxed">Your gateway to Sri Lanka's finest camping experiences. Discover nature's beauty with us.</p>
        </div>

        <!-- Quick Links -->
        <div class="space-y-4">
          <h3 class="text-xl font-bold text-white">Quick Links</h3>
          <ul class="grid grid-cols-2 gap-2">
            <li><a href="Home.html" class="text-gray-200 hover:text-secondary transition-colors duration-200">Home</a></li>
            <li><a href="About.html" class="text-gray-200 hover:text-secondary transition-colors duration-200">About Us</a></li>
            <li><a href="Campsites.html" class="text-gray-200 hover:text-secondary transition-colors duration-200">Campsites</a></li>
            <li><a href="Contact.html" class="text-gray-200 hover:text-secondary transition-colors duration-200">Contact</a></li>
            <li><a href="#" class="text-gray-200 hover:text-secondary transition-colors duration-200">Privacy Policy</a></li>
            <li><a href="#" class="text-gray-200 hover:text-secondary transition-colors duration-200">Terms of Service</a></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div class="space-y-4">
          <h3 class="text-xl font-bold text-white">Contact Us</h3>
          <div class="space-y-3">
            <p class="text-gray-200 flex items-center gap-2">
              <i class="fas fa-phone-alt"></i>
              (+94) 71 234 5678
            </p>
            <p class="text-gray-200 flex items-center gap-2">
              <i class="fas fa-envelope"></i>
              info@campceylon.lk
            </p>
            <p class="text-gray-200 flex items-center gap-2">
              <i class="fas fa-map-marker-alt"></i>
              Colombo, Sri Lanka
            </p>
          </div>
        </div>
      </div>

      <!-- Social Media Icons -->
      <div class="flex justify-end space-x-4 mb-8">
        <a href="#" class="w-10 h-10 rounded-full bg-[#1877F2] flex items-center justify-center hover:scale-110 transition-transform duration-200">
          <i class="fab fa-facebook-f text-white text-xl"></i>
        </a>
        <a href="#" class="w-10 h-10 rounded-full bg-gradient-to-tr from-[#833AB4] via-[#FD1D1D] to-[#F77737] flex items-center justify-center hover:scale-110 transition-transform duration-200">
          <i class="fab fa-instagram text-white text-xl"></i>
        </a>
        <a href="#" class="w-10 h-10 rounded-full bg-[#1DA1F2] flex items-center justify-center hover:scale-110 transition-transform duration-200">
          <i class="fab fa-twitter text-white text-xl"></i>
        </a>
        <a href="#" class="w-10 h-10 rounded-full bg-black flex items-center justify-center hover:scale-110 transition-transform duration-200">
          <i class="fab fa-tiktok text-white text-xl"></i>
        </a>
      </div>

      <!-- Bottom Bar -->
      <div class="pt-8 border-t border-green-600">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
          <p class="text-gray-200">&copy; 2025 Camp Ceylon. All rights reserved.</p>
          <div class="flex gap-6">
            <a href="#" class="text-gray-200 hover:text-secondary transition-colors duration-200 text-sm">Privacy Policy</a>
            <a href="#" class="text-gray-200 hover:text-secondary transition-colors duration-200 text-sm">Terms of Service</a>
            <a href="#" class="text-gray-200 hover:text-secondary transition-colors duration-200 text-sm">Cookie Policy</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- Fixed Buttons -->
  <!-- WhatsApp Floating Button -->
<a href="https://wa.me/94719950942" target="_blank"
class="fixed bottom-6 right-6 bg-primary text-white p-4 rounded-full shadow-lg hover:bg-dark transition transform hover:scale-110 z-50">
<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
  <path d="M12 0C5.373 0 0 5.373 0 12a11.94 11.94 0 001.671 6.005L0 24l6.292-1.654A11.944 11.944 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zM6.545 17.455l.34-.2c.882-.52 1.843-.946 2.87-1.276.285-.09.523-.17.814-.245.331-.084.7-.127 1.075-.127.648 0 1.253.11 1.815.33.507.2.993.454 1.457.76.383.242.73.516 1.04.83.308.31.58.658.81 1.04.22.387.333.8.333 1.23 0 .374-.043.743-.127 1.075a11.667 11.667 0 01-.245.814c-.33 1.026-.756 1.987-1.276 2.87l-.2.34-4.58 1.2-1.2-4.58zm10.91-4.91c-.333.167-.767.083-1.09-.25l-1.83-1.83c-.367-.367-.9-.45-1.36-.2l-2.63 1.36c-.183.093-.37.14-.56.14-.22 0-.433-.053-.63-.16a5.055 5.055 0 01-2.34-2.34c-.106-.2-.16-.41-.16-.63 0-.19.046-.377.14-.56l1.36-2.63c.25-.467.167-1-.2-1.36l-1.83-1.83c-.333-.333-.417-.767-.25-1.09A9.972 9.972 0 0112 2c5.523 0 10 4.477 10 10 0 2.078-.636 4.002-1.725 5.59z"/>
</svg>
</a>


 <!-- 🔝 Scroll to Top Button (Bottom-Left Corner) -->
<button 
  x-data="{ showButton: false }"
  x-init="window.addEventListener('scroll', () => { showButton = window.pageYOffset > 300 })"
  x-show="showButton"
  @click="window.scrollTo({top: 0, behavior: 'smooth'})"
  class="fixed bottom-6 left-6 z-50 bg-white border border-primary text-primary hover:bg-primary hover:text-white rounded-full p-3 shadow-lg transition-all duration-300 transform hover:scale-110"
  style="display: none;"
>
  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
  </svg>
</button>


  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Initialize AOS
      AOS.init();

      // Initialize Swiper
      const testimonialSwiper = new Swiper('.testimonialSwiper', {
        // Optional parameters
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },
        // Responsive breakpoints
        breakpoints: {
          640: {
            slidesPerView: 1,
          },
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
        // Effect
        effect: 'slide',
        speed: 800,
      });
    });
  </script>

  <!-- Place just before </body> -->
  <div @keydown.escape.window="loginModal = false; signupModal = false">
    <!-- Login Modal -->
    <div x-show="loginModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
      <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md relative" @click.away="loginModal = false">
        <button class="absolute top-3 right-3 text-gray-400 hover:text-gray-700" @click="loginModal = false">
          <i class="fas fa-times text-xl"></i>
        </button>
        <h2 class="text-2xl font-bold mb-6 text-center text-green-700 font-['SriLankan']">Login to Camp Ceylon</h2>
        <form id="login-form" action="login.php" method="POST" class="space-y-4">
          <div id="login-message" class="mb-2 text-center text-sm font-semibold"></div>
          <input type="text" name="username" placeholder="Username or Email" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
          <input type="password" name="password" placeholder="Password" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
          <button type="submit" class="w-full py-3 bg-primary text-white rounded-lg font-semibold hover:bg-dark transition-colors duration-200">Login</button>
        </form>
        <div class="text-center mt-4 text-gray-600">
          Don't have an account?
          <button class="text-primary font-semibold hover:underline ml-1" @click="loginModal = false; signupModal = true">Sign up</button>
        </div>
      </div>
    </div>
    <!-- Signup Modal -->
    <div x-show="signupModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
      <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md relative" @click.away="signupModal = false">
        <button class="absolute top-3 right-3 text-gray-400 hover:text-gray-700" @click="signupModal = false">
          <i class="fas fa-times text-xl"></i>
        </button>
        <h2 class="text-2xl font-bold mb-6 text-center text-green-700 font-['SriLankan']">Sign Up for Camp Ceylon</h2>
        <form id="signup-form" action="signup.php" method="POST" class="space-y-4">
          <div id="signup-message" class="mb-2 text-center text-sm font-semibold"></div>
          <input type="text" name="full_name" placeholder="Full Name" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
          <input type="text" name="username" placeholder="Username" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
          <input type="email" name="email" placeholder="Email" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
          <input type="password" name="password" placeholder="Password" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
          <div>
            <label class="block mb-1 font-semibold text-gray-700">Register as:</label>
            <select name="role" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary">
              <option value="user">User</option>
              <option value="owner">Campsite Owner</option>
            </select>
          </div>
          <button type="submit" class="w-full py-3 bg-primary text-white rounded-lg font-semibold hover:bg-dark transition-colors duration-200">Sign Up</button>
        </form>
        <div class="text-center mt-4 text-gray-600">
          Already have an account?
          <button class="text-primary font-semibold hover:underline ml-1" @click="signupModal = false; loginModal = true">Login</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Signup & Login AJAX logic
    document.addEventListener('DOMContentLoaded', function() {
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
                // Switch to login modal
                document.body.__x.$data.loginModal = true;
                document.body.__x.$data.signupModal = false;
                // Optionally clear form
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
              messageDiv.textContent = 'Login successful! Redirecting...';
              messageDiv.classList.add('text-green-600');
              setTimeout(() => {
                if (data.is_admin) {
                  window.location.href = 'Admin/admin.php';
                } else if (data.is_owner) {
                  window.location.href = 'Owner/campsiteowner.php';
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
    });
  </script>

  <!-- User Profile Modal -->
  <div id="profileModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md relative">
      <button class="absolute top-3 right-3 text-gray-400 hover:text-gray-700" onclick="closeProfileModal()">
        <i class="fas fa-times text-xl"></i>
      </button>
      <h2 class="text-2xl font-bold mb-6 text-center text-green-700 font-['SriLankan']">Edit Profile</h2>
      <form id="profileForm" enctype="multipart/form-data" class="space-y-4">
        <div class="flex flex-col items-center gap-2">
          <img id="profilePreview" src="<?php echo isset($_SESSION['profile_image']) && $_SESSION['profile_image'] ? htmlspecialchars($_SESSION['profile_image']) : 'IMG/default-user.png'; ?>" alt="Profile" class="w-20 h-20 rounded-full object-cover border-2 border-primary shadow mb-2" />
          <input type="file" name="profile_image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20" onchange="previewProfileImage(event)" />
        </div>
        <input type="text" name="username" id="profileUsername" placeholder="Username" value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
        <div id="profile-message" class="text-center text-sm font-semibold"></div>
        <button type="submit" class="w-full py-3 bg-primary text-white rounded-lg font-semibold hover:bg-dark transition-colors duration-200">Save Changes</button>
      </form>
    </div>
  </div>

  <script>
    // Profile Modal Logic
    const userProfileBtn = document.getElementById('userProfileBtn');
    const profileModal = document.getElementById('profileModal');
    function closeProfileModal() { profileModal.classList.add('hidden'); }
    if (userProfileBtn && profileModal) {
      userProfileBtn.addEventListener('click', () => profileModal.classList.remove('hidden'));
    }
    // Preview profile image
    function previewProfileImage(event) {
      const reader = new FileReader();
      reader.onload = function(){ document.getElementById('profilePreview').src = reader.result; };
      reader.readAsDataURL(event.target.files[0]);
    }
    // Profile AJAX
    document.getElementById('profileForm')?.addEventListener('submit', async function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      const msg = document.getElementById('profile-message');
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
    });
  </script>

  <script>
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
    // ... existing code ...
  </script>

</body>
</html>
