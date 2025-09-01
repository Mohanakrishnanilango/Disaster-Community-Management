<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preparedness Training - Community Disaster Network</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ========== GLOBAL STYLES ========== */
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
            --transition-slow: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            --radius-sm: 0.125rem;
            --radius: 0.25rem;
            --radius-md: 0.375rem;
            --radius-lg: 0.5rem;
            --radius-xl: 0.75rem;
            --radius-2xl: 1rem;
            --radius-3xl: 1.5rem;
            --radius-full: 9999px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            background-color: var(--light);
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition);
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        ul {
            list-style: none;
        }

        button {
            cursor: pointer;
            border: none;
            background: none;
            font-family: inherit;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .section {
            padding: 5rem 0;
        }

        .section-title {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            color: var(--primary);
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -0.75rem;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--secondary);
            border-radius: var(--radius-full);
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius);
            font-weight: 600;
            text-align: center;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn-secondary {
            background-color: var(--secondary);
            color: white;
        }

        .btn-secondary:hover {
            background-color: var(--secondary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn-accent {
            background-color: var(--accent);
            color: var(--dark);
        }

        .btn-accent:hover {
            background-color: var(--accent-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn-outline {
            background-color: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background-color: var(--primary);
            color: white;
        }

        .text-center {
            text-align: center;
        }

        .text-primary {
            color: var(--primary);
        }

        .text-secondary {
            color: var(--secondary);
        }

        .text-accent {
            color: var(--accent);
        }

        .bg-primary {
            background-color: var(--primary);
        }

        .bg-secondary {
            background-color: var(--secondary);
        }

        .bg-accent {
            background-color: var(--accent);
        }

        .bg-light {
            background-color: var(--light);
        }

        .bg-dark {
            background-color: var(--dark);
            color: white;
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
            transition: var(--transition-slow);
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

        /* ========== TRAINING PAGE STYLES ========== */
        .training-hero {
            background: linear-gradient(rgba(42, 67, 101, 0.8), rgba(42, 67, 101, 0.9)), url('https://images.unsplash.com/photo-1581093196277-1c6b338d17df?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') no-repeat center center/cover;
            height: 400px;
            display: flex;
            align-items: center;
            color: white;
            padding-top: 80px;
            text-align: center;
        }

        .training-hero-content {
            width: 100%;
        }

        .training-hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .training-hero p {
            font-size: 1.25rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            opacity: 0.9;
        }

        .training-categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .training-category {
            background-color: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .training-category:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .category-header {
            background-color: var(--primary);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }

        .category-header i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: block;
        }

        .category-header h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .training-list {
            padding: 1.5rem;
        }

        .training-item {
            padding: 1rem 0;
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .training-item:last-child {
            border-bottom: none;
        }

        .training-item-info h4 {
            font-size: 1.1rem;
            margin-bottom: 0.25rem;
        }

        .training-item-info p {
            font-size: 0.9rem;
            color: var(--gray);
        }

        .training-item-duration {
            background-color: var(--gray-light);
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-full);
            font-size: 0.8rem;
            font-weight: 600;
        }

        .video-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .video-card {
            background-color: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .video-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        .video-info {
            padding: 1.5rem;
        }

        .video-info h4 {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .video-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .training-resources {
            background-color: var(--gray-light);
            padding: 3rem;
            border-radius: var(--radius-xl);
            margin: 3rem 0;
        }

        .resources-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .resource-card {
            background-color: white;
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            text-align: center;
        }

        .resource-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        .resource-icon {
            width: 60px;
            height: 60px;
            background-color: var(--primary);
            color: white;
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
        }

        .resource-card h4 {
            margin-bottom: 0.5rem;
        }

        .resource-card p {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .training-signup {
            background-color: var(--primary);
            color: white;
            padding: 4rem 2rem;
            border-radius: var(--radius-xl);
            text-align: center;
            margin: 3rem 0;
        }

        .training-signup h2 {
            color: white;
            margin-bottom: 1.5rem;
        }

        .training-signup p {
            max-width: 600px;
            margin: 0 auto 2rem;
            opacity: 0.9;
        }

        /* ========== FOOTER ========== */
        .footer {
            background-color: var(--dark);
            color: white;
            padding: 4rem 0 2rem;
        }

        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-logo {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-logo i {
            color: var(--secondary);
        }

        .footer-description {
            margin-bottom: 1.5rem;
            color: var(--gray-light);
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-full);
            background-color: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .social-link:hover {
            background-color: var(--secondary);
            transform: translateY(-3px);
        }

        .footer-title {
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.75rem;
        }

        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background-color: var(--secondary);
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: var(--gray-light);
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--secondary);
            padding-left: 5px;
        }

        .footer-newsletter p {
            margin-bottom: 1.5rem;
            color: var(--gray-light);
        }

        .newsletter-form {
            display: flex;
        }

        .newsletter-input {
            flex: 1;
            padding: 0.75rem 1rem;
            border: none;
            border-radius: var(--radius) 0 0 var(--radius);
            font-family: inherit;
        }

        .newsletter-input:focus {
            outline: none;
        }

        .newsletter-btn {
            background-color: var(--secondary);
            color: white;
            padding: 0 1.5rem;
            border-radius: 0 var(--radius) var(--radius) 0;
            transition: var(--transition);
        }

        .newsletter-btn:hover {
            background-color: var(--secondary-dark);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
            text-align: center;
            color: var(--gray-light);
            font-size: 0.875rem;
        }

        /* ========== RESPONSIVE STYLES ========== */
        @media (max-width: 1024px) {
            .training-hero h1 {
                font-size: 2.5rem;
            }
        }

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
            
            .training-hero {
                height: auto;
                padding: 120px 0 60px;
            }
            
            .training-hero h1 {
                font-size: 2rem;
            }
            
            .training-hero p {
                font-size: 1rem;
            }
            
            .training-resources {
                padding: 2rem 1rem;
            }
            
            .training-signup {
                padding: 3rem 1rem;
            }
        }

        @media (max-width: 480px) {
            .section-title {
                font-size: 2rem;
            }
            
            .btn {
                padding: 0.6rem 1.2rem;
                font-size: 0.9rem;
            }
        }

        /* ========== UTILITY CLASSES ========== */
        .mt-1 { margin-top: 0.25rem; }
        .mt-2 { margin-top: 0.5rem; }
        .mt-3 { margin-top: 1rem; }
        .mt-4 { margin-top: 1.5rem; }
        .mt-5 { margin-top: 2rem; }
        .mt-6 { margin-top: 3rem; }
        .mt-8 { margin-top: 4rem; }
        .mt-10 { margin-top: 5rem; }

        .mb-1 { margin-bottom: 0.25rem; }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-3 { margin-bottom: 1rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mb-5 { margin-bottom: 2rem; }
        .mb-6 { margin-bottom: 3rem; }
        .mb-8 { margin-bottom: 4rem; }
        .mb-10 { margin-bottom: 5rem; }

        .py-1 { padding-top: 0.25rem; padding-bottom: 0.25rem; }
        .py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
        .py-3 { padding-top: 1rem; padding-bottom: 1rem; }
        .py-4 { padding-top: 1.5rem; padding-bottom: 1.5rem; }
        .py-5 { padding-top: 2rem; padding-bottom: 2rem; }
        .py-6 { padding-top: 3rem; padding-bottom: 3rem; }
        .py-8 { padding-top: 4rem; padding-bottom: 4rem; }
        .py-10 { padding-top: 5rem; padding-bottom: 5rem; }

        .hidden {
            display: none !important;
        }
    </style>
</head>
<body>
    <!-- ========== NAVBAR ========== -->
    <nav class="navbar">
        <div class="container">
            <a href="index.html" class="brand">
                <i class="fas fa-people-carry"></i>
                Disaster Management
            </a>
            
            <button class="toggle-btn" id="toggleBtn">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="services.php">Resources</a></li>
                <li><a href="news.php">Alerts</a></li>
                <li><a href="training.php" class="active">Training</a></li>
            </ul>
            
            <div class="nav-actions">
                <a href="profile.php" class="btn btn-primary">Profile</a>
            </div>
        </div>
    </nav>

    <!-- ========== TRAINING HERO SECTION ========== -->
    <section class="training-hero">
        <div class="container">
            <div class="training-hero-content">
                <h1>Disaster Preparedness Training</h1>
                <p>Empower yourself and your community with essential skills to prepare for, respond to, and recover from disasters and emergencies.</p>
                <a href="signup.php" class="btn btn-secondary">Sign Up for Training</a>
            </div>
        </div>
    </section>

    <!-- ========== TRAINING CATEGORIES ========== -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Our Training Programs</h2>
            <p class="text-center mb-6">Choose from our comprehensive training programs designed for individuals, families, and community leaders</p>
            
            <div class="training-categories">
                <div class="training-category">
                    <div class="category-header">
                        <i class="fas fa-home"></i>
                        <h3>Family Preparedness</h3>
                        <p>Protect your loved ones</p>
                    </div>
                    <div class="training-list">
                        <div class="training-item">
                            <div class="training-item-info">
                                <h4>Emergency Planning</h4>
                                <p>Create a family disaster plan</p>
                            </div>
                            <span class="training-item-duration">2 hrs</span>
                        </div>
                        <div class="training-item">
                            <div class="training-item-info">
                                <h4>First Aid Basics</h4>
                                <p>Essential medical response</p>
                            </div>
                            <span class="training-item-duration">3 hrs</span>
                        </div>
                        <div class="training-item">
                            <div class="training-item-info">
                                <h4>Emergency Kits</h4>
                                <p>Build comprehensive kits</p>
                            </div>
                            <span class="training-item-duration">1.5 hrs</span>
                        </div>
                        <div class="training-item">
                            <div class="training-item-info">
                                <h4>Home Safety</h4>
                                <p>Secure your living space</p>
                            </div>
                            <span class="training-item-duration">2 hrs</span>
                        </div>
                    </div>
                </div>
                
                <div class="training-category">
                    <div class="category-header">
                        <i class="fas fa-users"></i>
                        <h3>Community Response</h3>
                        <p>Help your neighborhood</p>
                    </div>
                    <div class="training-list">
                        <div class="training-item">
                            <div class="training-item-info">
                                <h4>CERT Training</h4>
                                <p>Community Emergency Response</p>
                            </div>
                            <span class="training-item-duration">20 hrs</span>
                        </div>
                        <div class="training-item">
                            <div class="training-item-info">
                                <h4>Search & Rescue</h4>
                                <p>Basic rescue techniques</p>
                            </div>
                            <span class="training-item-duration">4 hrs</span>
                        </div>
                        <div class="training-item">
                            <div class="training-item-info">
                                <h4>Shelter Operations</h4>
                                <p>Setting up emergency shelters</p>
                            </div>
                            <span class="training-item-duration">3 hrs</span>
                        </div>
                        <div class="training-item">
                            <div class="training-item-info">
                                <h4>Psychological First Aid</h4>
                                <p>Supporting emotional needs</p>
                            </div>
                            <span class="training-item-duration">3 hrs</span>
                        </div>
                    </div>
                </div>
                
                <div class="training-category">
                    <div class="category-header">
                        <i class="fas fa-fire"></i>
                        <h3>Specific Hazards</h3>
                        <p>Specialized training</p>
                    </div>
                    <div class="training-list">
                        <div class="training-item">
                            <div class="training-item-info">
                                <h4>Earthquake Preparedness</h4>
                                <p>Before, during, and after</p>
                            </div>
                            <span class="training-item-duration">2.5 hrs</span>
                        </div>
                        <div class="training-item">
                            <div class="training-item-info">
                                <h4>Flood Survival</h4>
                                <p>Water emergency response</p>
                            </div>
                            <span class="training-item-duration">2 hrs</span>
                        </div>
                        <div class="training-item">
                            <div class="training-item-info">
                                <h4>Wildfire Safety</h4>
                                <p>Protection and evacuation</p>
                            </div>
                            <span class="training-item-duration">3 hrs</span>
                        </div>
                        <div class="training-item">
                            <div class="training-item-info">
                                <h4>Extreme Weather</h4>
                                <p>Hurricanes, tornadoes, etc.</p>
                            </div>
                            <span class="training-item-duration">2.5 hrs</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== VIDEO TRAINING ========== -->
    <section class="section bg-gray-light">
        <div class="container">
            <h2 class="section-title">Free Video Training</h2>
            <p class="text-center mb-6">Get started with these free training videos from our experts</p>
            
            <div class="video-gallery">
                <div class="video-card">
                    <div class="video-container">
                        <iframe width="560" height="315" src="https://www.youtube.com/embed/kE3XAwR412I?si=c_GrDLaQ5wpW1UwO" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <div class="video-info">
                        <h4>Family Emergency Planning</h4>
                        <p>Learn how to create a comprehensive emergency plan for your family that covers all potential disasters.</p>
                        <a href="https://www.youtube.com/watch?v=kE3XAwR412I&t=2s" class="btn btn-outline mt-3">View Resources</a>
                    </div>
                </div>
                
                <div class="video-card">
                    <div class="video-container">
                        <iframe width="560" height="315" src="https://www.youtube.com/embed/LzpXL9JNe2I?si=fEVVngIdO9MHBSLt" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>                    </div>
                    <div class="video-info">
                        <h4>Basic First Aid Techniques</h4>
                        <p>Essential first aid skills everyone should know for emergency situations.</p>
                        <a href="https://www.youtube.com/watch?v=LzpXL9JNe2I" class="btn btn-outline mt-3">View Resources</a>
                    </div>
                </div>
                
                <div class="video-card">
                    <div class="video-container">
                        <iframe width="560" height="315" src="https://www.youtube.com/embed/KKN7Ewht1DQ?si=GCkaXGQTeUzUr3C9" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>                    </div>
                    <div class="video-info">
                        <h4>Building an Emergency Kit</h4>
                        <p>Step-by-step guide to assembling comprehensive emergency kits for home, work, and car.</p>
                        <a href="https://www.youtube.com/watch?v=KKN7Ewht1DQ" class="btn btn-outline mt-3">View Resources</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== TRAINING RESOURCES ========== -->
    <section class="section">
        <div class="container">
            <div class="training-resources">
                <h2 class="section-title">Additional Resources</h2>
                <p class="text-center">Download these free resources to enhance your preparedness training</p>
                
                <div class="resources-grid">
                    <div class="resource-card">
                        <div class="resource-icon">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <h4>Family Emergency Plan Template</h4>
                        <p>Printable template to create your family's emergency plan</p>
                        <a href="Untitled.pdf" class="btn btn-primary">Download</a>
                    </div>
                    
                    <div class="resource-card">
                        <div class="resource-icon">
                            <i class="fas fa-list-check"></i>
                        </div>
                        <h4>Emergency Kit Checklist</h4>
                        <p>Comprehensive checklist for building complete emergency kits</p>
                        <a href="w.pdf" class="btn btn-primary">Download</a>
                    </div>
                    
                    <div class="resource-card">
                        <div class="resource-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4>Disaster Preparedness Guide</h4>
                        <p>60-page guide covering all aspects of disaster preparedness</p>
                        <a href="#" class="btn btn-primary">Download</a>
                    </div>
                    
                    <div class="resource-card">
                        <div class="resource-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4>Emergency Contacts Sheet</h4>
                        <p>Template for recording important emergency contacts</p>
                        <a href="#" class="btn btn-primary">Download</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== TRAINING SIGNUP ========== -->
    <section class="section" id="signup">
        <div class="container">
            <div class="training-signup">
                <h2>Ready to Get Trained?</h2>
                <p>Join our next community training session and become certified in disaster preparedness and response. Our courses are taught by experienced emergency responders and are available both in-person and online.</p>
                <a href="#" class="btn btn-accent">View Upcoming Sessions</a>
            </div>
        </div>
    </section>

    <!-- ========== FOOTER ========== -->
    <footer class="footer">
        <div class="container">
            <div class="footer-container">
                <div class="footer-col">
                    <div class="footer-logo">
                        <i class="fas fa-people-carry"></i>
                        Community Disaster Network
                    </div>
                    <p class="footer-description">Building resilient communities through preparedness, connection, and mutual aid.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h3 class="footer-title">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.html">Home</a></li>
                        <li><a href="about.html">About Us</a></li>
                        <li><a href="services.html">Resources</a></li>
                        <li><a href="news.html">Disaster Alerts</a></li>
                        <li><a href="training.html">Training</a></li>
                        <li><a href="contact.html">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h3 class="footer-title">Training</h3>
                    <ul class="footer-links">
                        <li><a href="#">Family Preparedness</a></li>
                        <li><a href="#">Community Response</a></li>
                        <li><a href="#">Specific Hazards</a></li>
                        <li><a href="#">Upcoming Sessions</a></li>
                        <li><a href="#">Training Materials</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h3 class="footer-title">Newsletter</h3>
                    <p class="footer-description">Subscribe for monthly preparedness tips and training opportunities.</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your email" class="newsletter-input" required>
                        <button type="submit" class="newsletter-btn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2023 Community Disaster Network. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
            </div>
        </div>
    </footer>
</body>
</html>