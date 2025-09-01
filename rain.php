<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rainfall Alert System</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f0f5f9;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(to right, #3498db, #2c3e50);
            color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .dashboard {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }
        
        .map-container {
            height: 500px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        #map {
            height: 100%;
            width: 100%;
        }
        
        .alerts-panel {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
            max-height: 500px;
        }
        
        .alerts-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .alert-count {
            background-color: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .alert-item {
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 6px;
            background-color: #fff4f4;
            border-left: 4px solid #e74c3c;
            animation: pulse 2s infinite;
        }
        
        .alert-item h3 {
            color: #e74c3c;
            margin-bottom: 5px;
        }
        
        .alert-item p {
            margin-bottom: 5px;
        }
        
        .timestamp {
            font-size: 0.8rem;
            color: #777;
        }
        
        .no-alerts {
            text-align: center;
            padding: 20px;
            color: #777;
        }
        
        .controls {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding: 15px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        button {
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        button:hover {
            background-color: #2980b9;
        }
        
        .api-config {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 250px;
        }
        
        .last-update {
            display: flex;
            align-items: center;
            color: #777;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.8; }
            100% { opacity: 1; }
        }
        
        .legend {
            padding: 10px;
            background: white;
            border-radius: 4px;
            box-shadow: 0 1px 5px rgba(0,0,0,0.4);
        }
        
        .legend h4 {
            margin: 0 0 10px;
        }
        
        .legend div {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }
        
        .legend-color {
            width: 20px;
            height: 20px;
            margin-right: 5px;
            border-radius: 2px;
        }
        
        @media (max-width: 768px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
            
            .controls {
                flex-direction: column;
                gap: 15px;
            }
            
            .api-config {
                flex-direction: column;
                align-items: flex-start;
            }
            
            input {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Rainfall Monitoring System</h1>
            <p class="subtitle">Real-time rainfall tracking with alerts for heavy precipitation</p>
        </header>
        
        <div class="dashboard">
            <div class="map-container">
                <div id="map"></div>
            </div>
            
            <div class="alerts-panel">
                <div class="alerts-header">
                    <h2>Rainfall Alerts</h2>
                    <div class="alert-count">0</div>
                </div>
                <div id="alerts-container">
                    <div class="no-alerts">No current alerts. Rainfall is within normal limits.</div>
                </div>
            </div>
        </div>
        
        <div class="controls">
            <div class="api-config">
                <input type="text" id="api-key" placeholder="Enter your API key">
                <button id="save-key">Save Key</button>
            </div>
            <button id="update-btn">Update Rainfall Data</button>
            <div class="last-update">Last updated: <span id="update-time">Never</span></div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        // Initialize the map
        const map = L.map('map').setView([51.505, -0.09], 13);
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        
        // Define areas to monitor (example locations)
        const areas = [
            { id: 1, name: "Downtown", latlng: [51.505, -0.09], radius: 500 },
            { id: 2, name: "North District", latlng: [51.515, -0.1], radius: 600 },
            { id: 3, name: "South Park", latlng: [51.495, -0.083], radius: 550 },
            { id: 4, name: "East Side", latlng: [51.51, -0.07], radius: 450 },
            { id: 5, name: "West End", latlng: [51.51, -0.12], radius: 500 }
        ];
        
        // Create circle markers for each area
        const areaMarkers = [];
        areas.forEach(area => {
            const circle = L.circle(area.latlng, {
                color: '#3498db',
                fillColor: '#3498db',
                fillOpacity: 0.3,
                radius: area.radius
            }).addTo(map);
            
            circle.bindPopup(`<b>${area.name}</b><br>Rainfall (30min): <span id="rainfall-${area.id}">0</span> mm`);
            areaMarkers.push(circle);
        });
        
        // Add legend
        const legend = L.control({position: 'bottomright'});
        legend.onAdd = function(map) {
            const div = L.DomUtil.create('div', 'legend');
            div.innerHTML = `
                <h4>Rainfall Intensity</h4>
                <div><span class="legend-color" style="background:#2ecc71"></span> &lt; 50mm (Light)</div>
                <div><span class="legend-color" style="background:#f1c40f"></span> 50-100mm (Moderate)</div>
                <div><span class="legend-color" style="background:#e74c3c"></span> &gt; 100mm (Heavy)</div>
            `;
            return div;
        };
        legend.addTo(map);
        
        // API key management
        document.getElementById('save-key').addEventListener('click', function() {
            const apiKey = document.getElementById('api-key').value;
            if (apiKey) {
                localStorage.setItem('rainfallApiKey', apiKey);
                alert('API key saved successfully!');
            } else {
                alert('Please enter a valid API key');
            }
        });
        
        // Load saved API key if available
        window.addEventListener('DOMContentLoaded', function() {
            const savedKey = localStorage.getItem('rainfallApiKey');
            if (savedKey) {
                document.getElementById('api-key').value = savedKey;
            }
        });
        
        // Update rainfall data
        document.getElementById('update-btn').addEventListener('click', function() {
            const apiKey = localStorage.getItem('rainfallApiKey');
            if (!apiKey) {
                alert('Please enter and save your API key first');
                return;
            }
            
            updateRainfallData(apiKey);
        });
        
        // Function to fetch and update rainfall data
        async function updateRainfallData(apiKey) {
            try {
                // In a real implementation, you would use the API key to fetch actual data
                // For demonstration, we'll simulate API calls with random data
                
                // Simulate API request delay
                await new Promise(resolve => setTimeout(resolve, 1000));
                
                // Generate mock rainfall data for each area
                const rainfallData = areas.map(area => {
                    // Simulate rainfall between 0-150mm
                    const rainfall = Math.floor(Math.random() * 150);
                    return {
                        areaId: area.id,
                        rainfall: rainfall,
                        timestamp: new Date()
                    };
                });
                
                // Process the data
                processRainfallData(rainfallData);
                
                // Update last updated time
                document.getElementById('update-time').textContent = new Date().toLocaleTimeString();
                
            } catch (error) {
                console.error('Error fetching rainfall data:', error);
                alert('Failed to fetch rainfall data. Please check your API key and try again.');
            }
        }
        
        // Process rainfall data and update UI
        function processRainfallData(data) {
            let alertCount = 0;
            const alertsContainer = document.getElementById('alerts-container');
            alertsContainer.innerHTML = '';
            
            data.forEach(item => {
                const area = areas.find(a => a.id === item.areaId);
                const marker = areaMarkers.find(m => {
                    const latlng = m.getLatLng();
                    return latlng.lat === area.latlng[0] && latlng.lng === area.latlng[1];
                });
                
                // Update marker color based on rainfall intensity
                let color;
                if (item.rainfall < 50) {
                    color = '#2ecc71'; // Green for light rain
                } else if (item.rainfall < 100) {
                    color = '#f1c40f'; // Yellow for moderate rain
                } else {
                    color = '#e74c3c'; // Red for heavy rain
                    alertCount++;
                    
                    // Add alert message
                    const alertElement = document.createElement('div');
                    alertElement.className = 'alert-item';
                    alertElement.innerHTML = `
                        <h3>Heavy Rainfall Alert!</h3>
                        <p><strong>${area.name}</strong> has recorded <strong>${item.rainfall}mm</strong> of rainfall in the last 30 minutes.</p>
                        <p class="timestamp">${new Date().toLocaleTimeString()}</p>
                    `;
                    alertsContainer.appendChild(alertElement);
                }
                
                // Update marker style
                marker.setStyle({
                    color: color,
                    fillColor: color
                });
                
                // Update popup content
                const popupContent = `<b>${area.name}</b><br>Rainfall (30min): ${item.rainfall} mm`;
                marker.setPopupContent(popupContent);
            });
            
            // Update alert count
            document.querySelector('.alert-count').textContent = alertCount;
            
            // Show no alerts message if applicable
            if (alertCount === 0) {
                alertsContainer.innerHTML = '<div class="no-alerts">No current alerts. Rainfall is within normal limits.</div>';
            }
        }
        
        // Auto-update every 5 minutes (300000 ms)
        setInterval(() => {
            const apiKey = localStorage.getItem('rainfallApiKey');
            if (apiKey) {
                updateRainfallData(apiKey);
            }
        }, 300000);
    </script>
</body>
</html>