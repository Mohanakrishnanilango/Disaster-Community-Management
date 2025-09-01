<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disaster Impact Map</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Navigation Bar Styles */
        .navbar {
            background-color: #2a4365;
            padding: 1rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .nav-links {
            display: flex;
            gap: 1.5rem;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            padding: 0.5rem 0;
            position: relative;
        }
        
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #f6ad55;
            transition: width 0.3s;
        }
        
        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%;
        }
        
        .nav-links a:hover {
            color: #f6ad55;
        }

        /* Main Content Styles */
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Map Styles */
        #map { 
            height: 500px; 
            width: 100%; 
            border: 1px solid #ddd;
            border-radius: 8px;
            margin: 20px 0;
        }
        
        h2 {
            color: #d9534f;
            margin-top: 1rem;
        }
        
        /* Form Styles */
        .form-container {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        label { 
            display: block; 
            margin: 15px 0 5px;
            font-weight: bold;
        }
        
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }
        
        button {
            background-color: #d9534f;
            color: white;
            border: none;
            padding: 12px 20px;
            margin-top: 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        
        button:hover {
            background-color: #c9302c;
        }

        /* Remove Disaster Section */
        .remove-disaster {
            margin-top: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .disaster-list {
            max-height: 200px;
            overflow-y: auto;
            margin: 15px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px;
        }

        .disaster-item {
            padding: 8px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .disaster-item:last-child {
            border-bottom: none;
        }

        .remove-btn {
            background-color: #d9534f;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .remove-btn:hover {
            background-color: #c9302c;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 1rem 0.5rem;
            }
            
            .nav-links {
                margin-top: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .container {
                padding: 10px;
            }
            
            #map {
                height: 400px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <a href="index.php" class="brand">
            <i class="fas fa-people-carry"></i>
            Disaster Network
        </a>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <h2>🛑 Disaster Impact Map</h2>
        
        <div id="map"></div>

        <div class="form-container">
            <h3>Add Disaster Report</h3>
            <form id="disasterForm">
                <label for="lat">Latitude:</label>
                <input type="text" id="lat" required placeholder="e.g. 20.5937">
                
                <label for="lng">Longitude:</label>
                <input type="text" id="lng" required placeholder="e.g. 78.9629">
                
                <label for="type">Disaster Type:</label>
                <select id="type" required>
                    <option value="" disabled selected>Select disaster type</option>
                    <option value="Flood">Flood</option>
                    <option value="Fire">Fire</option>
                    <option value="Earthquake">Earthquake</option>
                    <option value="Landslide">Landslide</option>
                </select>
                
                <button type="submit">Submit Report</button>
            </form>
        </div>

        <div class="remove-disaster">
            <h3>Remove Disaster Reports</h3>
            <div class="disaster-list" id="disasterList">
                <!-- Disaster items will be loaded here -->
            </div>
            <button id="refreshList" class="remove-btn">
                <i class="fas fa-sync-alt"></i> Refresh List
            </button>
        </div>
    </div>

    <script>
        let map;
        let markers = [];

        function initMap() {
            // Initialize map centered on India
            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: 20.5937, lng: 78.9629 },
                zoom: 5,
                mapTypeControl: true,
                streetViewControl: false,
                styles: [
                    {
                        featureType: "poi",
                        elementType: "labels",
                        stylers: [{ visibility: "off" }]
                    }
                ]
            });

            // Load existing disasters
            loadDisasters();
            loadDisasterList();
            
            // Add click event to add markers
            map.addListener('click', (event) => {
                document.getElementById('lat').value = event.latLng.lat();
                document.getElementById('lng').value = event.latLng.lng();
            });
        }

        function loadDisasters() {
            // Clear existing markers
            markers.forEach(marker => marker.setMap(null));
            markers = [];
            
            fetch("get_disasters.php")
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    data.forEach(disaster => {
                        const marker = new google.maps.Marker({
                            position: { 
                                lat: parseFloat(disaster.latitude), 
                                lng: parseFloat(disaster.longitude) 
                            },
                            map: map,
                            title: disaster.disaster_type,
                            icon: {
                                url: "http://maps.google.com/mapfiles/ms/icons/red-dot.png",
                                scaledSize: new google.maps.Size(32, 32)
                            },
                            id: disaster.id // Store the ID for removal
                        });
                        markers.push(marker);
                    });
                })
                .catch(err => {
                    console.error("Error loading disasters:", err);
                    alert("Error loading disaster data. Please try again.");
                });
        }

        function loadDisasterList() {
            fetch("get_disasters.php")
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    const listContainer = document.getElementById('disasterList');
                    listContainer.innerHTML = '';
                    
                    if (data.length === 0) {
                        listContainer.innerHTML = '<p>No disaster reports found.</p>';
                        return;
                    }
                    
                    data.forEach(disaster => {
                        const item = document.createElement('div');
                        item.className = 'disaster-item';
                        item.innerHTML = `
                            <span>
                                ${disaster.disaster_type} at 
                                (${parseFloat(disaster.latitude).toFixed(4)}, 
                                ${parseFloat(disaster.longitude).toFixed(4)})
                            </span>
                            <button class="remove-btn" data-id="${disaster.id}">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        `;
                        listContainer.appendChild(item);
                    });
                    
                    // Add event listeners to all remove buttons
                    document.querySelectorAll('.remove-btn').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const id = this.getAttribute('data-id');
                            removeDisaster(id);
                        });
                    });
                })
                .catch(err => {
                    console.error("Error loading disaster list:", err);
                    document.getElementById('disasterList').innerHTML = 
                        '<p>Error loading disaster reports.</p>';
                });
        }

        function removeDisaster(id) {
            if (!confirm('Are you sure you want to remove this disaster report?')) {
                return;
            }
            
            fetch(`remove_disaster.php?id=${id}`, {
                method: 'DELETE'
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                alert(data.message);
                loadDisasters();
                loadDisasterList();
            })
            .catch(err => {
                console.error("Error removing disaster:", err);
                alert("Failed to remove disaster report.");
            });
        }

        // Form submission handler
        document.getElementById("disasterForm").addEventListener("submit", async (e) => {
            e.preventDefault();
            
            const lat = document.getElementById("lat").value;
            const lng = document.getElementById("lng").value;
            const type = document.getElementById("type").value;

            if (!lat || !lng || !type) {
                alert("Please fill all fields");
                return;
            }

            const formData = new URLSearchParams();
            formData.append("lat", lat);
            formData.append("lng", lng);
            formData.append("type", type);

            try {
                const response = await fetch("add_disaster.php", {
                    method: "POST",
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData
                });
                
                if (!response.ok) throw new Error('Network response was not ok');
                
                const result = await response.json();
                alert(result.message);
                loadDisasters();
                loadDisasterList();
                document.getElementById("disasterForm").reset();
            } catch (err) {
                console.error("Submission error:", err);
                alert("Failed to submit report. Please check console for details.");
            }
        });

        // Refresh list button
        document.getElementById('refreshList').addEventListener('click', loadDisasterList);

        // Try to get user's current location
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    map.setCenter({
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    });
                    map.setZoom(12);
                },
                (error) => {
                    console.warn("Geolocation error:", error);
                }
            );
        }
    </script>

    <!-- Google Maps API with your key -->
    <script 
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD-cVF7cb-pD24N6RP4PKB777loGHqvcHk&callback=initMap"
        async defer>
    </script>
</body>
</html>