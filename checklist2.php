<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disaster Preparedness Checklists</title>
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header Styles */
        header {
            background-color: #2c3e50;
            color: white;
            padding: 20px 0;
        }
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 30px;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: #3498db;
        }
        
        /* Hero Section */
        .hero {
            background-color: #3498db;
            color: white;
            text-align: center;
            padding: 80px 0;
        }
        
        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 20px;
            margin-bottom: 30px;
        }
        
        .btn {
            display: inline-block;
            background-color: #e74c3c;
            color: white;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: #c0392b;
        }
        
        /* Stats Section */
        .stats {
            background-color: #ecf0f1;
            padding: 60px 0;
            text-align: center;
        }
        
        .stats-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
        }
        
        .stat-item {
            margin: 20px;
        }
        
        .stat-number {
            font-size: 48px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 18px;
            color: #7f8c8d;
        }
        
        /* Checklists Section */
        .checklists {
            padding: 80px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h2 {
            font-size: 36px;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .section-title p {
            font-size: 18px;
            color: #7f8c8d;
            max-width: 700px;
            margin: 0 auto;
        }
        
        .checklist-categories {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-bottom: 50px;
        }
        
        .category-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            width: 350px;
            padding: 30px;
            transition: transform 0.3s;
        }
        
        .category-card:hover {
            transform: translateY(-10px);
        }
        
        .category-card h3 {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 20px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        
        .checklist-items {
            list-style: none;
        }
        
        .checklist-items li {
            margin-bottom: 15px;
            position: relative;
            padding-left: 30px;
        }
        
        .checklist-items li:before {
            content: "✓";
            color: #27ae60;
            font-weight: bold;
            position: absolute;
            left: 0;
        }
        
        .customize-section {
            background-color: #f9f9f9;
            padding: 60px 0;
            text-align: center;
        }
        
        .customize-form {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .form-group input[type="text"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .form-group textarea {
            height: 150px;
            resize: vertical;
        }
        
        /* Footer */
        footer {
            background-color: #2c3e50;
            color: white;
            padding: 40px 0;
            text-align: center;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            list-style: none;
            margin-bottom: 20px;
        }
        
        .footer-links li {
            margin: 0 15px;
        }
        
        .footer-links a {
            color: white;
            text-decoration: none;
        }
        
        .footer-links a:hover {
            text-decoration: underline;
        }
        
        .copyright {
            color: #bdc3c7;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .hero h1 {
                font-size: 36px;
            }
            
            .stats-container {
                flex-direction: column;
            }
            
            .category-card {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <div class="logo">Disaster Management</div>
                <ul class="nav-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Map</a></li>
                    <li><a href="#">Emergency route</a></li>
                    <li><a href="#">Report</a></li>
                    <li><a href="#">Sign Up</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Disaster Preparedness Checklists</h1>
            <p>Customizable checklists to help families and neighborhoods prepare for emergencies</p>
            <a href="#customize" class="btn">Create Your Custom Checklist</a>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-container">
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Communities Served</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">10,000+</div>
                    <div class="stat-label">Volunteers Mobilized</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Support Available</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Checklists Section -->
    <section class="checklists">
        <div class="container">
            <div class="section-title">
                <h2>Our Preparedness Checklists</h2>
                <p>Select from our comprehensive checklists or customize your own to meet your specific needs</p>
            </div>
            
            <div class="checklist-categories">
                <div class="category-card">
                    <h3>Family Emergency Kit</h3>
                    <ul class="checklist-items">
                        <li>Water (1 gallon per person per day for 3 days)</li>
                        <li>Non-perishable food (3-day supply)</li>
                        <li>Manual can opener</li>
                        <li>First aid kit</li>
                        <li>Flashlight with extra batteries</li>
                        <li>Whistle to signal for help</li>
                        <li>Dust masks</li>
                        <li>Moist towelettes and garbage bags</li>
                        <li>Local maps</li>
                        <li>Cell phone with chargers</li>
                    </ul>
                </div>
                
                <div class="category-card">
                    <h3>Home Preparedness</h3>
                    <ul class="checklist-items">
                        <li>Know how to shut off utilities (gas, water, electricity)</li>
                        <li>Secure heavy furniture to walls</li>
                        <li>Install smoke detectors on every level</li>
                        <li>Learn fire extinguisher use</li>
                        <li>Identify safe spots in each room</li>
                        <li>Practice evacuation routes</li>
                        <li>Store important documents in waterproof container</li>
                        <li>Keep emergency cash on hand</li>
                        <li>Maintain emergency contact list</li>
                        <li>Plan for pet needs</li>
                    </ul>
                </div>
                
                <div class="category-card">
                    <h3>Neighborhood Plan</h3>
                    <ul class="checklist-items">
                        <li>Identify neighborhood meeting point</li>
                        <li>Map residents with special needs</li>
                        <li>List neighbors with medical training</li>
                        <li>Identify who has emergency equipment</li>
                        <li>Establish communication plan (group text, etc.)</li>
                        <li>Plan for childcare if parents can't get home</li>
                        <li>Organize skill-sharing workshops</li>
                        <li>Create resource inventory (generators, tools)</li>
                        <li>Plan for elderly/disabled neighbors</li>
                        <li>Schedule regular preparedness meetings</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Customize Section -->
    <section class="customize-section" id="customize">
        <div class="container">
            <div class="customize-form">
                <h2>Create Your Custom Checklist</h2>
                <p>Fill out the form below to generate a personalized preparedness checklist for your family or neighborhood</p>
                
                <form>
                    <div class="form-group">
                        <label for="name">Checklist Name</label>
                        <input type="text" id="name" placeholder="e.g., Smith Family Emergency Plan">
                    </div>
                    
                    <div class="form-group">
                        <label for="type">Checklist Type</label>
                        <select id="type">
                            <option value="family">Family Preparedness</option>
                            <option value="neighborhood">Neighborhood Plan</option>
                            <option value="business">Business Continuity</option>
                            <option value="custom">Custom</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="disasters">Potential Disasters in Your Area</label>
                        <select id="disasters" multiple>
                            <option value="earthquake">Earthquake</option>
                            <option value="flood">Flood</option>
                            <option value="hurricane">Hurricane/Typhoon</option>
                            <option value="tornado">Tornado</option>
                            <option value="wildfire">Wildfire</option>
                            <option value="winter">Winter Storm</option>
                            <option value="power">Power Outage</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="special">Special Considerations</label>
                        <textarea id="special" placeholder="List any special needs like medical conditions, disabilities, pets, etc."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="items">Additional Items to Include</label>
                        <textarea id="items" placeholder="List any additional items you want to include in your checklist"></textarea>
                    </div>
                    
                    <button type="submit" class="btn">Generate My Checklist</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <ul class="footer-links">
                <li><a href="#">Home</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
            </ul>
            <p class="copyright">© 2023 Disaster Management Network. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>