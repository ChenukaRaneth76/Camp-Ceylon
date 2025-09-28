<?php
/**
 * Google Maps Configuration
 * Add your Google Maps API key here
 */

// Google Maps API Configuration
define('GOOGLE_MAPS_API_KEY', 'AIzaSyDxbmtOCSNiJVaKlcdoy6SqzQXFF78pNbM');

// Map Configuration
define('DEFAULT_MAP_CENTER_LAT', 7.8731);
define('DEFAULT_MAP_CENTER_LNG', 80.7718);
define('DEFAULT_MAP_ZOOM', 7);

// Map Styles
define('MAP_STYLES', [
    'satellite' => 'HYBRID',
    'terrain' => 'TERRAIN', 
    'roadmap' => 'ROADMAP'
]);

// Marker Configuration
define('MARKER_ICONS', [
    'Government' => 'data:image/svg+xml;charset=UTF-8,' . urlencode('<svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg"><circle cx="20" cy="20" r="18" fill="#4DAF4A" stroke="#fff" stroke-width="2"/><path d="M20 8l4 12h-8l4-12z" fill="#fff"/><rect x="16" y="20" width="8" height="12" fill="#fff"/></svg>'),
    'Private' => 'data:image/svg+xml;charset=UTF-8,' . urlencode('<svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg"><circle cx="20" cy="20" r="18" fill="#FF6B35" stroke="#fff" stroke-width="2"/><path d="M20 8l4 12h-8l4-12z" fill="#fff"/><rect x="16" y="20" width="8" height="12" fill="#fff"/></svg>'),
    'Eco' => 'data:image/svg+xml;charset=UTF-8,' . urlencode('<svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg"><circle cx="20" cy="20" r="18" fill="#2ECC71" stroke="#fff" stroke-width="2"/><path d="M20 8l4 12h-8l4-12z" fill="#fff"/><rect x="16" y="20" width="8" height="12" fill="#fff"/></svg>')
]);

// Street View Configuration
define('STREET_VIEW_DEFAULT_POV', [
    'heading' => 0,
    'pitch' => 0
]);

// Animation Configuration
define('ANIMATION_DURATION', 1000); // milliseconds
define('MARKER_ANIMATION', 'DROP');
define('ZOOM_LEVEL_DETAIL', 12);
define('ZOOM_LEVEL_OVERVIEW', 7);
?>
