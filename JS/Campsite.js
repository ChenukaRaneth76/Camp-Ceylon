// Initialize map centered on Sri Lanka with zoom bounds
const map = L.map('map', {
  maxBounds: [
    [5.7, 79.5], // Southwest corner
    [10.0, 82.0] // Northeast corner
  ],
  maxBoundsViscosity: 1.0
}).setView([7.8731, 80.7718], 7);

// Load base map tiles
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Campsite data will be loaded from database
let campsites = [];

// Function to load campsites from database
async function loadCampsites() {
  try {
    const response = await fetch('../get_campsites.php');
    const data = await response.json();
    if (data.success) {
      campsites = data.campsites.map(site => {
        // Add coordinates based on campsite name (you can add these to database later)
        let coords = [7.8731, 80.7718]; // Default to center of Sri Lanka
        
        // Map known campsites to coordinates
        const name_lower = site.name.toLowerCase();
        if (name_lower.includes('horton')) coords = [6.8004, 80.8020];
        else if (name_lower.includes('yala')) coords = [6.4746, 81.5128];
        else if (name_lower.includes('minneriya')) coords = [8.0167, 80.8333];
        else if (name_lower.includes('great western')) coords = [6.96667, 80.69389];
        else if (name_lower.includes('knuckles')) coords = [7.4333, 80.8000];
        else if (name_lower.includes('hulangala')) coords = [7.5333, 80.6167];
        else if (name_lower.includes('wangedigala')) coords = [6.7641, 80.8463];
        else if (name_lower.includes('wali wanguwa')) coords = [6.7650, 80.8500];
        else if (name_lower.includes('bambaragala')) coords = [6.9333, 81.0667];
        else if (name_lower.includes('idalgashinna')) coords = [6.7833, 80.9000];
        else if (name_lower.includes('chariotpath')) coords = [7.0844, 80.7239];
        else if (name_lower.includes('kabaragala')) coords = [6.0500, 80.7000];
        else if (name_lower.includes('narangala')) coords = [7.0289, 80.9968];
        else if (name_lower.includes('haritha kanda')) coords = [6.9000, 80.7000];
        else if (name_lower.includes('blue beach')) coords = [5.9667, 80.7000];
        else if (name_lower.includes('usangoda')) coords = [6.2500, 81.3667];
        else if (name_lower.includes('jungle beach')) coords = [6.0250, 80.2167];
        else if (name_lower.includes('ohiya')) coords = [6.8185, 80.8368];
        else if (name_lower.includes('danigala')) coords = [7.6167, 81.2000];
        else if (name_lower.includes('rakshagala')) coords = [7.5000, 80.5000];
        else if (name_lower.includes('punagala')) coords = [6.8000, 81.0000];
        
        return {
          ...site,
          coords: coords,
          link: `../Booking/Booking.html?site_id=${site.id}`
        };
      });
      
      // Add markers after loading campsites
      addCampsiteMarkers();
    } else {
      console.error('Failed to load campsites:', data.error);
    }
  } catch (error) {
    console.error('Error loading campsites:', error);
  }
}

// Function to add markers to the map
function addCampsiteMarkers() {
  // Clear existing markers first
  map.eachLayer((layer) => {
    if (layer instanceof L.Marker) {
      map.removeLayer(layer);
    }
  });
  
  // Add new markers
campsites.forEach(site => {
  L.marker(site.coords).addTo(map)
    .bindPopup(`
      <div class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden w-[270px]" x-data="{ showWeather: false }">
        <div class="relative h-48 overflow-hidden">
            <img src='../${site.img}' class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt='${site.name}' />
          <!-- Cloud Icon Button -->
          <button @click="showWeather = !showWeather" class="absolute top-3 right-3 bg-white/80 hover:bg-white text-blue-400 hover:text-blue-600 rounded-full p-2 shadow transition-all duration-200 focus:outline-none">
            <i class="fas fa-cloud text-2xl animate-pulse"></i>
          </button>
          <!-- Weather Panel -->
          <div x-show="showWeather" @click.away="showWeather = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90" class="absolute top-14 right-3 bg-white border border-blue-200 rounded-xl shadow-lg p-4 w-56 z-20">
            <div class="flex items-center gap-3 mb-2">
              <i class="fas fa-cloud-sun text-blue-400 text-3xl animate-spin-slow"></i>
              <div>
                <div class="text-2xl font-bold text-blue-600">${Math.floor(20 + Math.random()*10)}°C</div>
                <div class="text-xs text-gray-500">${site.name}</div>
              </div>
            </div>
            <div class="flex justify-between text-sm text-gray-600 mt-2">
              <div class="flex flex-col items-center">
                <i class="fas fa-tint text-blue-300"></i>
                <span>Humidity</span>
                <span class="font-semibold text-gray-800">${60 + Math.floor(Math.random()*30)}%</span>
              </div>
              <div class="flex flex-col items-center">
                <i class="fas fa-wind text-blue-300"></i>
                <span>Wind</span>
                <span class="font-semibold text-gray-800">${8 + Math.floor(Math.random()*12)} km/h</span>
              </div>
              <div class="flex flex-col items-center">
                <i class="fas fa-sun text-yellow-400"></i>
                <span>UV</span>
                <span class="font-semibold text-gray-800">${4 + Math.floor(Math.random()*6)}</span>
              </div>
            </div>
          </div>
        </div>
        <div class="p-6">
          <h3 class="text-2xl font-bold mb-3 text-gray-800 font-['SriLankan']">${site.name}</h3>
            <div class="mb-2 text-sm text-gray-600">Type: <span class="font-semibold">${site.type}</span></div>
            <p class="text-sm text-gray-600 mb-4">${site.desc}</p>
          <a href='${site.link}' class="inline-block w-full">
            <button class="relative w-[180px] h-[50px] rounded-md bg-primary hover:bg-dark text-white font-semibold text-xl flex items-center overflow-hidden group/btn transition-all duration-500">
              <span class="absolute h-10 w-[70px] flex justify-center items-center transition-all duration-500 group-hover/btn:w-[175px]">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 0 0 .495-7.468 5.99 5.99 0 0 0-1.925 3.547 5.975 5.975 0 0 1-2.133-1.001A3.75 3.75 0 0 0 12 18Z" />
                </svg>
              </span>
              <span class="translate-x-[55px] transition-all duration-500 group-hover/btn:opacity-0">Book Now</span>
            </button>
          </a>
        </div>
      </div>
    `, { closeButton: false });
  });
}

// Load campsites when the page loads
document.addEventListener('DOMContentLoaded', function() {
  loadCampsites();
});

// Add this CSS to make the Leaflet popup background and border transparent
if (!document.getElementById('leaflet-popup-custom-style')) {
  const style = document.createElement('style');
  style.id = 'leaflet-popup-custom-style';
  style.innerHTML = `
    .leaflet-popup-content-wrapper, .leaflet-popup-tip {
      background: transparent !important;
      box-shadow: none !important;
      border: none !important;
    }
    .leaflet-popup-content {
      margin: 0 !important;
      width: auto !important;
      padding: 0 !important;
    }
  `;
  document.head.appendChild(style);
}