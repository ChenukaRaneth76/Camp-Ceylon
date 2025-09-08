function initMap() {
    var sriLanka = { lat: 7.8731, lng: 80.7718 };
    var map = new google.maps.Map(document.getElementById("map"), {
        zoom: 7,
        center: sriLanka
    });

    var campsites = [
        { lat: 6.9511, lng: 80.7891, name: "Horton Plains" },
        { lat: 6.3659, lng: 81.4691, name: "Yala National Park" },
        { lat: 8.3833, lng: 80.7333, name: "Minneriya National Park" }
    ];

    campsites.forEach(function (site) {
        var marker = new google.maps.Marker({
            position: { lat: site.lat, lng: site.lng },
            map: map,
            title: site.name
        });
    });
}


