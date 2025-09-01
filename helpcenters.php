<!DOCTYPE html>
<html>
<head>
    <title>Hospital Route Finder</title>
    <style>
        #map {
            height: 500px;
            width: 100%;
        }
        #controls {
            padding: 10px;
            background: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5;
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div id="controls">
        <input id="hospitalSearch" type="text" placeholder="Search hospital..." />
        <button onclick="findRoute()">Find Safe Route</button>
    </div>
    <div id="map"></div>

    <script>
        let map, directionsService, directionsRenderer;

        function initMap() {
            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: 20.5937, lng: 78.9629 }, // India center
                zoom: 5
            });

            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer();
            directionsRenderer.setMap(map);

            const input = document.getElementById("hospitalSearch");
            const autocomplete = new google.maps.places.Autocomplete(input, {
                types: ["establishment"],
                componentRestrictions: { country: "in" }
            });
        }

        function findRoute() {
            const hospital = document.getElementById("hospitalSearch").value;
            if (!hospital) {
                alert("Enter hospital name");
                return;
            }

            navigator.geolocation.getCurrentPosition((position) => {
                const origin = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };

                directionsService.route({
                    origin: origin,
                    destination: hospital,
                    travelMode: "DRIVING"
                }, (response, status) => {
                    if (status === "OK") {
                        // Here you could filter routes based on flood zones
                        directionsRenderer.setDirections(response);
                    } else {
                        alert("Directions request failed: " + status);
                    }
                });
            });
        }
    </script>

    <script async
        src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places&callback=initMap">
    </script>
</body>
</html>
