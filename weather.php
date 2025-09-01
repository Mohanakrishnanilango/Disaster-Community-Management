<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Disaster Network - Weather Detection</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="index.css">
    <style>
        :root {
            --primary: #2a4365;
            --primary-dark: #1e365b;
            --primary-light: #3c6cb0;
            --secondary: #e53e3e;
            --secondary-dark: #c53030;
            --accent: #f6ad55;
            --accent-dark: #dd6b20;
            --light: #f7fafc;
            --dark: #1a202c;
            --gray: #718096;
            --gray-light: #e2e8f0;
            --success: #48bb78;
            --warning: #ed8936;
            --danger: #f56565;
            --info: #4299e1;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --radius-sm: 0.125rem;
            --radius: 0.25rem;
            --radius-md: 0.375rem;
            --radius-lg: 0.5rem;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            background-color: var(--light);
            line-height: 1.6;
        }

        /* ========== NAVBAR ========== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.98);
            box-shadow: var(--shadow-sm);
            z-index: 1000;
            transition: var(--transition);
        }

        .navbar.scrolled {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: var(--shadow);
        }

        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .brand {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .brand i {
            color: var(--secondary);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
        }

        .nav-links a {
            font-weight: 500;
            color: var(--dark);
            position: relative;
            padding: 0.5rem 0;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--secondary);
            transition: var(--transition);
        }

        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%;
        }

        .nav-links a:hover {
            color: var(--secondary);
        }

        .nav-actions {
            display: flex;
            gap: 1rem;
        }

        .toggle-btn {
            display: none;
            font-size: 1.5rem;
            color: var(--primary);
            cursor: pointer;
        }

        /* ========== WEATHER CONTAINER ========== */
        .weather-container {
            width: 100%;
            max-width: 1200px;
            margin: 80px auto 0;
            padding: 2rem;
        }

        .weather-section {
            background-color: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 2rem;
            margin-top: 2rem;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -0.5rem;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--secondary);
            border-radius: var(--radius-full);
        }

        /* Weather search and display styles */
        .search-box {
            display: flex;
            margin-bottom: 1.5rem;
        }
        
        #location-input {
            flex: 1;
            padding: 0.75rem 1rem;
            border: 1px solid var(--gray-light);
            border-radius: var(--radius) 0 0 var(--radius);
            font-size: 1rem;
            outline: none;
            transition: var(--transition);
        }
        
        #location-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(42, 67, 101, 0.1);
        }
        
        #search-btn {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0 1.5rem;
            border-radius: 0 var(--radius) var(--radius) 0;
            cursor: pointer;
            font-size: 1rem;
            transition: var(--transition);
        }
        
        #search-btn:hover {
            background-color: var(--primary-dark);
        }
        
        .weather-display {
            display: none;
            padding: 1.5rem 0;
        }
        
        .weather-main {
            display: flex;
            align-items: center;
            justify-content: space-around;
            margin-bottom: 1.5rem;
        }
        
        .weather-icon {
            width: 100px;
            height: 100px;
        }
        
        .temperature {
            font-size: 3rem;
            font-weight: bold;
            color: var(--primary);
        }
        
        .description {
            font-size: 1.25rem;
            color: var(--gray);
            text-transform: capitalize;
        }
        
        .details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }
        
        .detail-item {
            background-color: var(--gray-light);
            padding: 1rem;
            border-radius: var(--radius);
            text-align: center;
        }
        
        .detail-label {
            font-size: 0.875rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
        }
        
        .detail-value {
            font-size: 1.25rem;
            font-weight: bold;
            color: var(--primary);
        }
        
        .error-message {
            color: var(--danger);
            text-align: center;
            margin: 1.5rem 0;
            font-weight: 500;
        }
        
        .loading {
            display: none;
            text-align: center;
            margin: 1.5rem 0;
        }
        
        .spinner {
            border: 4px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            border-top: 4px solid var(--primary);
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive styles */
        @media (max-width: 768px) {
            .navbar .container {
                flex-wrap: wrap;
            }
            
            .nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                gap: 0;
                margin-top: 1rem;
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .nav-links a {
                padding: 0.75rem 0;
                border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            }
            
            .toggle-btn {
                display: block;
            }

            .weather-main {
                flex-direction: column;
                text-align: center;
            }

            .weather-container {
                padding: 1rem;
                margin-top: 70px;
            }
        }
    </style>
</head>
<body>
    <!-- ========== NAVBAR ========== -->
    <nav class="navbar">
        <div class="container">
            <a href="index.html" class="brand">
                <i class="fas fa-people-carry"></i>
                Disaster Network
            </a>
            
            <button class="toggle-btn" id="toggleBtn">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="weather.php">Weather</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="alerts.php">Alerts</a></li>
            </ul>
            
            <div class="nav-actions">
                <a href="profile.php" class="btn btn-primary">Profile</a>
            </div>
        </div>
    </nav>

    <!-- ========== WEATHER SECTION ========== -->
    <div class="weather-container">
        <div class="weather-section">
            <h2 class="section-title">Weather Detection</h2>
            
            <div class="search-box">
                <input type="text" id="location-input" placeholder="Enter city or zip code...">
                <button id="search-btn">Search</button>
            </div>
            
            <div class="loading">
                <div class="spinner"></div>
                <p>Fetching weather data...</p>
            </div>
            
            <div class="weather-display" id="weather-display">
                <div class="weather-main">
                    <img src="" alt="Weather Icon" class="weather-icon" id="weather-icon">
                    <div>
                        <div class="temperature" id="temperature">--°C</div>
                        <div class="description" id="weather-description">Weather Description</div>
                    </div>
                </div>
                
                <div class="details">
                    <div class="detail-item">
                        <div class="detail-label">Humidity</div>
                        <div class="detail-value" id="humidity">--%</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Wind Speed</div>
                        <div class="detail-value" id="wind-speed">-- km/h</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Pressure</div>
                        <div class="detail-value" id="pressure">-- hPa</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Feels Like</div>
                        <div class="detail-value" id="feels-like">--°C</div>
                    </div>
                </div>
            </div>
            
            <div class="error-message" id="error-message" style="display: none;"></div>
        </div>
    </div>

    <script>
        // API Configuration
        const API_KEY = 'cf624cbc09dcd880639f916c5b6b8a16'; // Replace with your valid API key
        const BASE_URL = 'https://api.openweathermap.org/data/2.5/weather';
        
        // DOM Elements
        const locationInput = document.getElementById('location-input');
        const searchBtn = document.getElementById('search-btn');
        const weatherDisplay = document.getElementById('weather-display');
        const errorMessage = document.getElementById('error-message');
        const loading = document.querySelector('.loading');
        
        // Weather display elements
        const weatherIcon = document.getElementById('weather-icon');
        const temperature = document.getElementById('temperature');
        const weatherDescription = document.getElementById('weather-description');
        const humidity = document.getElementById('humidity');
        const windSpeed = document.getElementById('wind-speed');
        const pressure = document.getElementById('pressure');
        const feelsLike = document.getElementById('feels-like');
        
        // Navbar elements
        const toggleBtn = document.getElementById('toggleBtn');
        const navLinks = document.getElementById('navLinks');
        
        // Event Listeners
        searchBtn.addEventListener('click', fetchWeather);
        locationInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') fetchWeather();
        });
        
        toggleBtn.addEventListener('click', function() {
            navLinks.classList.toggle('active');
            toggleBtn.innerHTML = navLinks.classList.contains('active') ? 
                '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
        });
        
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Fetch weather data
        async function fetchWeather() {
            const location = locationInput.value.trim();
            
            if (!location) {
                showError('Please enter a location');
                return;
            }
            
            loading.style.display = 'block';
            weatherDisplay.style.display = 'none';
            errorMessage.style.display = 'none';
            
            try {
                const response = await fetch(`${BASE_URL}?q=${location}&units=metric&appid=${API_KEY}`);
                const data = await response.json();
                
                if (data.cod === 401) {
                    throw new Error('Invalid API Key - Please check your OpenWeatherMap account');
                }
                if (!response.ok) {
                    throw new Error(data.message || 'Failed to fetch weather data');
                }
                
                displayWeather(data);
            } catch (error) {
                console.error('Error:', error);
                showError(error.message);
            } finally {
                loading.style.display = 'none';
            }
        }
        
        // Display weather data
        function displayWeather(data) {
            const iconCode = data.weather[0].icon;
            weatherIcon.src = `https://openweathermap.org/img/wn/${iconCode}@2x.png`;
            weatherIcon.alt = data.weather[0].description;
            
            temperature.textContent = `${Math.round(data.main.temp)}°C`;
            weatherDescription.textContent = data.weather[0].description;
            
            humidity.textContent = `${data.main.humidity}%`;
            windSpeed.textContent = `${(data.wind.speed * 3.6).toFixed(1)} km/h`;
            pressure.textContent = `${data.main.pressure} hPa`;
            feelsLike.textContent = `${Math.round(data.main.feels_like)}°C`;
            
            weatherDisplay.style.display = 'block';
        }
        
        function showError(message) {
            errorMessage.textContent = message;
            errorMessage.style.display = 'block';
        }
        
        // Initialize with current location
        window.addEventListener('load', () => {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const { latitude, longitude } = position.coords;
                        fetchWeatherByCoords(latitude, longitude);
                    },
                    (error) => {
                        console.log('Geolocation error:', error);
                        locationInput.value = 'New York';
                    }
                );
            } else {
                locationInput.value = 'New York';
            }
        });
        
        async function fetchWeatherByCoords(lat, lon) {
            loading.style.display = 'block';
            
            try {
                const response = await fetch(`${BASE_URL}?lat=${lat}&lon=${lon}&units=metric&appid=${API_KEY}`);
                const data = await response.json();
                
                if (data.cod && data.cod !== 200) {
                    throw new Error(data.message);
                }
                
                displayWeather(data);
                locationInput.value = data.name;
            } catch (error) {
                showError(error.message || 'Failed to get location weather');
            } finally {
                loading.style.display = 'none';
            }
        }
    </script>
</body>
</html>