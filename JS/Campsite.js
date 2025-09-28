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

// Enhanced Campsite Map with Google Maps Integration
class CampsiteMap {
    constructor() {
        this.map = null;
        this.markers = [];
        this.campsites = [];
        this.infoWindow = null;
        this.searchBox = null;
        this.filteredCampsites = [];
        
        this.init();
    }

    async init() {
        // Initialize Google Map
        this.initMap();
        
        // Load campsites from database
        await this.loadCampsites();
        
        // Setup event listeners
        this.setupEventListeners();
        
        // Initialize search functionality
        this.initSearch();
    }

    initMap() {
        // Initialize map centered on Sri Lanka
        this.map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: 7.8731, lng: 80.7718 },
            zoom: 7,
            mapTypeId: google.maps.MapTypeId.HYBRID, // Satellite view with labels
            mapTypeControl: true,
            mapTypeControlOptions: {
                style: google.maps.MapTypeControlStyle.HORIZONTAL_BAR,
                position: google.maps.ControlPosition.TOP_CENTER,
            },
            streetViewControl: true,
            streetViewControlOptions: {
                position: google.maps.ControlPosition.RIGHT_TOP,
            },
            fullscreenControl: true,
            zoomControl: true,
            styles: [
                {
                    featureType: 'poi',
                    elementType: 'labels',
                    stylers: [{ visibility: 'off' }]
                }
            ]
        });

        // Initialize info window
        this.infoWindow = new google.maps.InfoWindow({
            maxWidth: 400,
            pixelOffset: new google.maps.Size(0, -10)
        });
    }

    async loadCampsites() {
        try {
            const response = await fetch('get_campsites.php');
            const data = await response.json();
            
            if (data.success) {
                // Process campsites and auto-geocode if needed
                this.campsites = await this.processCampsites(data.campsites);
                
                this.filteredCampsites = [...this.campsites];
                this.addCampsiteMarkers();
                this.updateCampsiteList();
    } else {
      console.error('Failed to load campsites:', data.error);
    }
  } catch (error) {
    console.error('Error loading campsites:', error);
  }
}

    async processCampsites(campsites) {
        const processedCampsites = [];
        
        for (const site of campsites) {
            let coords;
            
            // Check if campsite has coordinates from database
            if (site.latitude && site.longitude) {
                coords = { lat: parseFloat(site.latitude), lng: parseFloat(site.longitude) };
            } else {
                // Try to geocode the campsite automatically
                console.log(`Auto-geocoding: ${site.name}`);
                coords = await this.autoGeocodeCampsite(site);
                
                // If geocoding failed, use fallback coordinates
                if (!coords) {
                    coords = this.getCoordinatesForCampsite(site.name);
                }
            }
            
            processedCampsites.push({
                ...site,
                coords: coords,
                link: `Booking/Booking.html?site_id=${site.id}`
            });
        }
        
        return processedCampsites;
    }

    async autoGeocodeCampsite(site) {
        try {
            const formData = new FormData();
            formData.append('action', 'geocode_single');
            formData.append('campsite_id', site.id);
            formData.append('campsite_name', site.name);
            
            const response = await fetch('api/geocoding.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                console.log(`✅ Geocoded ${site.name}: ${result.formatted_address}`);
                return {
                    lat: result.latitude,
                    lng: result.longitude
                };
            } else {
                console.warn(`❌ Failed to geocode ${site.name}: ${result.error}`);
                return null;
            }
        } catch (error) {
            console.error(`Error geocoding ${site.name}:`, error);
            return null;
        }
    }

    getCoordinatesForCampsite(name) {
        const name_lower = name.toLowerCase();
        
        // Enhanced coordinate mapping with more precise locations
        const coordinates = {
            'horton': { lat: 6.8004, lng: 80.8020 },
            'yala': { lat: 6.4746, lng: 81.5128 },
            'minneriya': { lat: 8.0167, lng: 80.8333 },
            'great western': { lat: 6.96667, lng: 80.69389 },
            'knuckles': { lat: 7.4333, lng: 80.8000 },
            'hulangala': { lat: 7.5333, lng: 80.6167 },
            'wangedigala': { lat: 6.7641, lng: 80.8463 },
            'wali wanguwa': { lat: 6.7650, lng: 80.8500 },
            'bambaragala': { lat: 6.9333, lng: 81.0667 },
            'idalgashinna': { lat: 6.7833, lng: 80.9000 },
            'chariotpath': { lat: 7.0844, lng: 80.7239 },
            'kabaragala': { lat: 6.0500, lng: 80.7000 },
            'narangala': { lat: 7.0289, lng: 80.9968 },
            'haritha kanda': { lat: 6.9000, lng: 80.7000 },
            'blue beach': { lat: 5.9667, lng: 80.7000 },
            'usangoda': { lat: 6.2500, lng: 81.3667 },
            'jungle beach': { lat: 6.0250, lng: 80.2167 },
            'ohiya': { lat: 6.8185, lng: 80.8368 },
            'danigala': { lat: 7.6167, lng: 81.2000 },
            'rakshagala': { lat: 7.5000, lng: 80.5000 },
            'punagala': { lat: 6.8000, lng: 81.0000 }
        };

        // Find matching coordinates
        for (const [key, coords] of Object.entries(coordinates)) {
            if (name_lower.includes(key)) {
                return coords;
            }
        }

        // Default to center of Sri Lanka if no match found
        return { lat: 7.8731, lng: 80.7718 };
    }

    addCampsiteMarkers() {
        // Clear existing markers
        this.markers.forEach(marker => marker.setMap(null));
        this.markers = [];

        this.filteredCampsites.forEach(site => {
            const marker = new google.maps.Marker({
                position: site.coords,
                map: this.map,
                title: site.name,
                icon: {
                    url: this.getMarkerIcon(site.type),
                    scaledSize: new google.maps.Size(40, 40),
                    anchor: new google.maps.Point(20, 40)
                },
                animation: google.maps.Animation.DROP
            });

            // Add click event with smooth animation
            marker.addListener('click', () => {
                this.showCampsiteInfo(site, marker);
                this.animateToCampsite(site.coords);
            });

            this.markers.push(marker);
        });
    }

    getMarkerIcon(type) {
        const icons = {
            'Government': 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(`
                <svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="20" cy="20" r="18" fill="#4DAF4A" stroke="#fff" stroke-width="2"/>
                    <path d="M20 8l4 12h-8l4-12z" fill="#fff"/>
                    <rect x="16" y="20" width="8" height="12" fill="#fff"/>
                </svg>
            `),
            'Private': 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(`
                <svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="20" cy="20" r="18" fill="#FF6B35" stroke="#fff" stroke-width="2"/>
                    <path d="M20 8l4 12h-8l4-12z" fill="#fff"/>
                    <rect x="16" y="20" width="8" height="12" fill="#fff"/>
                </svg>
            `),
            'Eco': 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(`
                <svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="20" cy="20" r="18" fill="#2ECC71" stroke="#fff" stroke-width="2"/>
                    <path d="M20 8l4 12h-8l4-12z" fill="#fff"/>
                    <rect x="16" y="20" width="8" height="12" fill="#fff"/>
                </svg>
            `)
        };
        return icons[type] || icons['Government'];
    }

    showCampsiteInfo(site, marker) {
        const content = this.createInfoWindowContent(site);
        
        this.infoWindow.setContent(content);
        this.infoWindow.open(this.map, marker);

        // Add Street View integration
        this.addStreetView(site.coords);
    }

    createInfoWindowContent(site) {
        return `
            <div class="campsite-popup" style="width: 350px; font-family: 'Roboto', sans-serif;">
                <div class="relative">
                    <img src="${site.img}" alt="${site.name}" 
                         style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px 8px 0 0;">
                    <div class="absolute top-2 right-2 bg-white rounded-full p-2 shadow-lg">
                        <i class="fas fa-map-marker-alt text-green-600"></i>
                    </div>
                </div>
                
                <div style="padding: 16px;">
                    <h3 style="font-size: 20px; font-weight: bold; margin-bottom: 8px; color: #333;">
                        ${site.name}
                    </h3>
                    
                    <div style="margin-bottom: 8px;">
                        <span style="background: #4DAF4A; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                            ${site.type}
                        </span>
                    </div>
                    
                    <p style="color: #666; font-size: 14px; margin-bottom: 12px; line-height: 1.4;">
                        ${site.desc}
                    </p>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                        <div>
                            <span style="font-size: 12px; color: #999;">Capacity:</span>
                            <span style="font-weight: bold;">${site.max_capacity || 'N/A'}</span>
                        </div>
                        <div>
                            <span style="font-size: 12px; color: #999;">Price:</span>
                            <span style="font-weight: bold;">$${site.local_price || 'N/A'}</span>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 8px;">
                        <button onclick="handleBookingClick(event, '${site.link}')" 
                                style="flex: 1; background: #4DAF4A; color: white; border: none; padding: 10px; border-radius: 6px; font-weight: bold; cursor: pointer;">
                            Book Now
                        </button>
                        <button onclick="showStreetView(${site.coords.lat}, ${site.coords.lng})" 
                                style="background: #3498DB; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer;">
                            <i class="fas fa-street-view"></i>
          </button>
                    </div>
              </div>
            </div>
        `;
    }

    animateToCampsite(coords) {
        // Smooth animation to campsite location
        this.map.panTo(coords);
        
        // Add bounce animation to the marker
        setTimeout(() => {
            this.map.setZoom(Math.max(this.map.getZoom(), 12));
        }, 500);
    }

    addStreetView(coords) {
        // Create Street View panorama
        const panorama = new google.maps.StreetViewPanorama(
            document.getElementById('streetView'), {
                position: coords,
                pov: {
                    heading: 0,
                    pitch: 0
                },
                visible: false
            }
        );
    }

    initSearch() {
        // Create search box
        const searchInput = document.getElementById('searchInput');
        this.searchBox = new google.maps.places.SearchBox(searchInput);
        
        // Bias the SearchBox results towards current map's viewport
        this.map.addListener('bounds_changed', () => {
            this.searchBox.setBounds(this.map.getBounds());
        });

        // Listen for the event fired when the user selects a prediction
        this.searchBox.addListener('places_changed', () => {
            const places = this.searchBox.getPlaces();
            if (places.length === 0) return;

            // Clear out the old markers
            this.markers.forEach(marker => marker.setMap(null));
            this.markers = [];

            // For each place, get the icon, name and location
            const bounds = new google.maps.LatLngBounds();
            places.forEach(place => {
                if (!place.geometry || !place.geometry.location) {
                    console.log("Returned place contains no geometry");
                    return;
                }

                // Create a marker for each place
                const marker = new google.maps.Marker({
                    map: this.map,
                    title: place.name,
                    position: place.geometry.location
                });

                this.markers.push(marker);

                if (place.geometry.viewport) {
                    bounds.union(place.geometry.viewport);
                } else {
                    bounds.extend(place.geometry.location);
                }
            });
            this.map.fitBounds(bounds);
        });
    }

    setupEventListeners() {
        // Search input
        document.getElementById('searchInput').addEventListener('input', (e) => {
            this.filterCampsites(e.target.value);
        });

        // Type filter
        document.getElementById('typeFilter').addEventListener('change', (e) => {
            this.filterByType(e.target.value);
        });
        
        // Geocode all button
        document.getElementById('geocodeAllBtn').addEventListener('click', () => {
            this.geocodeAllCampsites();
        });
    }

    filterCampsites(searchTerm) {
        const term = searchTerm.toLowerCase();
        this.filteredCampsites = this.campsites.filter(site => 
            site.name.toLowerCase().includes(term) ||
            site.desc.toLowerCase().includes(term) ||
            site.type.toLowerCase().includes(term)
        );
        
        this.addCampsiteMarkers();
        this.updateCampsiteList();
        
        // Show search suggestions if there are results
        this.showSearchSuggestions(searchTerm);
    }
    
    showSearchSuggestions(searchTerm) {
        if (searchTerm.length < 2) {
            this.hideSearchSuggestions();
            return;
        }
        
        const suggestions = this.campsites.filter(site => 
            site.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
            site.desc.toLowerCase().includes(searchTerm.toLowerCase()) ||
            site.type.toLowerCase().includes(searchTerm.toLowerCase())
        ).slice(0, 5); // Show max 5 suggestions
        
        this.displaySearchSuggestions(suggestions);
    }
    
    displaySearchSuggestions(suggestions) {
        const searchInput = document.getElementById('searchInput');
        if (!searchInput) return;
        
        // Remove existing suggestions
        const existingSuggestions = document.getElementById('searchSuggestions');
        if (existingSuggestions) {
            existingSuggestions.remove();
        }
        
        if (suggestions.length === 0) {
            this.hideSearchSuggestions();
            return;
        }
        
        // Create suggestions dropdown
        const suggestionsDiv = document.createElement('div');
        suggestionsDiv.id = 'searchSuggestions';
        suggestionsDiv.className = 'absolute top-full left-0 w-full bg-white border border-gray-300 rounded-lg shadow-lg z-50 max-h-60 overflow-y-auto';
        suggestionsDiv.style.display = 'block';
        
        suggestionsDiv.innerHTML = suggestions.map(site => `
            <div class="suggestion-item p-3 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0" 
                 onclick="campsiteMap.focusOnCampsite('${site.id}')">
                <div class="font-medium text-gray-900">${site.name}</div>
                <div class="text-sm text-gray-600">${site.type} • ${site.desc.substring(0, 50)}...</div>
            </div>
        `).join('');
        
        // Make search input container relative and add suggestions
        const searchContainer = searchInput.parentElement;
        searchContainer.style.position = 'relative';
        searchContainer.appendChild(suggestionsDiv);
        
        // Hide suggestions when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchContainer.contains(e.target)) {
                suggestionsDiv.style.display = 'none';
            }
        });
    }
    
    hideSearchSuggestions() {
        const suggestionsDiv = document.getElementById('searchSuggestions');
        if (suggestionsDiv) {
            suggestionsDiv.style.display = 'none';
        }
    }

    filterByType(type) {
        if (!type) {
            this.filteredCampsites = [...this.campsites];
        } else {
            this.filteredCampsites = this.campsites.filter(site => site.type === type);
        }
        
        this.addCampsiteMarkers();
        this.updateCampsiteList();
    }

    updateCampsiteList() {
        const listContainer = document.getElementById('campsiteList');
        
        if (this.filteredCampsites.length === 0) {
            listContainer.innerHTML = '<p class="text-gray-500 text-sm">No campsites found</p>';
            return;
        }

        const listHTML = this.filteredCampsites.map(site => `
            <div class="campsite-item p-3 border-b border-gray-200 hover:bg-gray-50 cursor-pointer transition-colors"
                 onclick="campsiteMap.focusOnCampsite('${site.id}')">
                <div class="flex items-center space-x-3">
                    <img src="${site.img}" alt="${site.name}" 
                         class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-semibold text-gray-800 truncate">${site.name}</h4>
                        <p class="text-xs text-gray-600 truncate">${site.type}</p>
                        <p class="text-xs text-green-600 font-medium">Rs. ${site.local_price || 'N/A'}</p>
                        <p class="text-xs text-blue-600">${site.coords ? '📍 Has coordinates' : '❌ No coordinates'}</p>
                    </div>
                </div>
            </div>
        `).join('');

        listContainer.innerHTML = listHTML;
    }

    focusOnCampsite(siteId) {
        const site = this.filteredCampsites.find(s => s.id == siteId);
        if (site && site.coords) {
            this.animateToCampsite(site.coords);
            
            // Find and click the corresponding marker
            const marker = this.markers.find(m => m.title === site.name);
            if (marker) {
                google.maps.event.trigger(marker, 'click');
            }
        } else {
            console.warn(`Campsite ${siteId} not found or has no coordinates`);
        }
    }

    async geocodeAllCampsites() {
        const statusDiv = document.getElementById('geocodingStatus');
        const button = document.getElementById('geocodeAllBtn');
        
        // Show loading status
        statusDiv.style.display = 'block';
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Geocoding...';
        
        try {
            const formData = new FormData();
            formData.append('action', 'geocode_all');
            
            const response = await fetch('api/geocoding.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.geocoded && result.geocoded.length > 0) {
                statusDiv.innerHTML = `
                    <div class="text-green-700">
                        <i class="fas fa-check-circle mr-2"></i>
                        Successfully geocoded ${result.geocoded.length} campsites!
                    </div>
                `;
                
                // Reload campsites to get updated coordinates
                await this.loadCampsites();
            } else {
                statusDiv.innerHTML = `
                    <div class="text-yellow-700">
                        <i class="fas fa-info-circle mr-2"></i>
                        No campsites needed geocoding or all failed.
          </div>
                `;
            }
            
            if (result.failed && result.failed.length > 0) {
                console.warn('Failed to geocode:', result.failed);
            }
            
        } catch (error) {
            console.error('Error geocoding campsites:', error);
            statusDiv.innerHTML = `
                <div class="text-red-700">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    Error geocoding campsites. Check console for details.
        </div>
            `;
        } finally {
            // Reset button
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-map-marker-alt mr-2"></i>Auto-Geocode All Campsites';
            
            // Hide status after 5 seconds
            setTimeout(() => {
                statusDiv.style.display = 'none';
            }, 5000);
        }
    }
}

// Global functions for HTML onclick events
function showStreetView(lat, lng) {
    // Create a modal for Street View
    const modal = document.createElement('div');
    modal.style.cssText = `
        position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
        background: rgba(0,0,0,0.8); z-index: 1000; display: flex; 
        align-items: center; justify-content: center;
    `;
    
    modal.innerHTML = `
        <div style="width: 80%; height: 80%; background: white; border-radius: 8px; position: relative;">
            <button onclick="this.parentElement.parentElement.remove()" 
                    style="position: absolute; top: 10px; right: 10px; z-index: 1001; 
                           background: #ff4444; color: white; border: none; 
                           border-radius: 50%; width: 30px; height: 30px; cursor: pointer;">
                ×
            </button>
            <div id="streetView" style="width: 100%; height: 100%; border-radius: 8px;"></div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Initialize Street View
    const panorama = new google.maps.StreetViewPanorama(
        document.getElementById('streetView'), {
            position: { lat: lat, lng: lng },
            pov: { heading: 0, pitch: 0 },
            visible: true
        }
    );
}

// Authentication check function
async function handleBookingClick(event, bookingUrl) {
    event.preventDefault();
    
    console.log('🚨 BOOKING CLICK DETECTED - CHECKING AUTHENTICATION');
    
    // Check if user is authenticated using multiple methods
    const isAuthenticated = await checkUserAuthentication();
    
    console.log('🔐 Authentication result:', isAuthenticated);
    
    if (isAuthenticated) {
        // User is logged in, proceed with booking
        console.log('✅ User authenticated - proceeding to booking');
        window.open(bookingUrl, '_blank');
    } else {
        // User is not logged in, show login prompt
        console.log('❌ User NOT authenticated - showing login prompt');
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

// Initialize the map when the page loads
let campsiteMap;
document.addEventListener('DOMContentLoaded', function() {
    // Replace YOUR_GOOGLE_MAPS_API_KEY with your actual API key
    if (typeof google !== 'undefined') {
        campsiteMap = new CampsiteMap();
    } else {
        console.error('Google Maps API not loaded. Please check your API key.');
    }
    
    // Check for pending booking after login
    const pendingBookingUrl = sessionStorage.getItem('pendingBookingUrl');
    if (pendingBookingUrl && typeof jwtAuth !== 'undefined' && jwtAuth.isAuthenticated()) {
        // User just logged in and has a pending booking
        sessionStorage.removeItem('pendingBookingUrl');
        setTimeout(() => {
            window.open(pendingBookingUrl, '_blank');
        }, 1000); // Small delay to ensure login is complete
    }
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