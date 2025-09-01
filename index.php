<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Disaster Network - Disaster Management Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="index.css">
    <link rel="manifest" href="manifest.json">
<script>
    if ("serviceWorker" in navigator) {
        navigatofr.serviceWorker.register("/sw.js");
    }
</script>
</head>
<body>
    <!-- ========== NAVBAR ========== -->
     <?php
session_start(); // This should be the very first line
?>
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
            <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
            <li><a href="about.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">About</a></li>
            <li><a href="#get-involved">Contact</a></li>
            <li><a href="disaster_map.html" class="<?php echo basename($_SERVER['PHP_SELF']) == 'disaster_map.html' ? 'active' : ''; ?>">Map</a></li>
                        <li><a href="raa.html" class="<?php echo basename($_SERVER['PHP_SELF']) == 'raa.html' ? 'active' : ''; ?>">Emergency route</a></li>
            <li><a href="checklist.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'news.php' ? 'active' : ''; ?>">Report</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="profile.php" class="btn btn-primary <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">Profile</a></li>
                 <form action="logout.php" method="post" class="logout-form">
                <button type="submit" class="logout-btn">Logout</button>
                </form>
            <?php else: ?>
                <li><a href="signup.php" class="btn btn-primary">Sign Up</a></li>
            <?php endif; ?>
        </ul>
            
        </div>
    </nav>

    <!-- ========== HERO SECTION ========== -->
    <section class="hero">
        <div class="container">
            <div class="hero-content animate-fadeIn">
                <h1 class="hero-title">Strengthening Communities Through Disaster Preparedness</h1>
                <p class="hero-subtitle">Empowering neighborhoods with tools and knowledge to prepare for, respond to, and recover from disasters together</p>
                <div class="hero-buttons">
                    <a href="member.php" class="btn btn-secondary animate-pulse">Join Our Network</a>
                    <a href="#services" class="btn btn-outline" style="color: white; border-color: white;">Learn More</a>
                </div>
                
                <div class="hero-stats">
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
        </div>
        
        
    </section>

    <!-- ========== SERVICES SECTION ========== -->
    <section class="section" id="services">
        <div class="container">
            <h2 class="section-title">Our Resources</h2>
            <p class="text-center mb-6">Tools and services to help communities prepare for and respond to disasters</p>
            
            <div class="services-grid">
                <div class="service-card animate-fadeIn delay-1">
                    <div class="service-img">
                        <img src="https://images.unsplash.com/photo-1605000797499-95a51c5269ae?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2071&q=80" alt="Community Preparedness">
                    </div>
                    <div class="service-content">
                        <div class="service-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="service-title">Preparedness Training</h3>
                        <p class="service-description">Learn essential skills through our community workshops and online courses to prepare for various disaster scenarios.</p>
                        <a href="training.php" class="btn btn-outline">Learn More</a>
                    </div>
                </div>
                
                <div class="service-card animate-fadeIn delay-2">
                    <div class="service-img">
                        <img src="https://tse2.mm.bing.net/th/id/OIP.QMPKuouxkmz_EJMJd7zX3QHaEK?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Response Coordination">
                    </div>
                    <div class="service-content">
                        <div class="service-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <h3 class="service-title">Weather Report</h3>
                        <p class="service-description">Our platform helps to detect the weather situation of any area from anywhere.</p>
                        <a href="weather.php" class="btn btn-outline">Learn More</a>
                    </div>
                </div>
                
                <div class="service-card animate-fadeIn delay-3">
                    <div class="service-img">
                        <img src="https://images.unsplash.com/photo-1527525443983-6e60c75fff46?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2065&q=80" alt="Recovery Support">
                    </div>
                    <div class="service-content">
                        <div class="service-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h3 class="service-title">Recovery Support</h3>
                        <p class="service-description">Access resources and connect with services to help your community rebuild after a disaster.</p>
                        <a href="#" class="btn btn-outline">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== FEATURES SECTION ========== -->
    <section class="section features">
        <div class="container">
            <h2 class="section-title">Key Features</h2>
            <p class="text-center mb-6">Our platform provides essential tools for community disaster resilience</p>
            
            <div class="features-container">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3 class="feature-title">Emergency Alerts</h3>
                    <p class="feature-description">Real-time notifications about disasters in your area with actionable guidance.</p>
                </div>
                
                <a href="mapping.php">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3 class="feature-title">Resource Mapping</h3>
                    <p class="feature-description">Interactive maps showing shelters, supplies, and hazards in your community.</p>
                </div>
                </a>

                <a href="chat.php">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3 class="feature-title">Community Forum</h3>
                    <p class="feature-description">Connect with neighbors to share information and coordinate assistance.</p>
                </div>
                </a>

                 <a href="checklist2.php">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="feature-title">Readiness Checklists</h3>
                    <p class="feature-description">Customizable preparedness checklists for families and neighborhoods.</p>
                </div>
                </a>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h3 class="feature-title">24/7 Support</h3>
                    <p class="feature-description">Access to trained disaster response specialists when you need help.</p>
                </div>
                 <a href="fund_raise.php">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="feature-title">Fundraising & Donations</h3>
                    <p class="feature-description">Collecting and managing funds to use for relief activities.</p>
                </div></a>

            </div>
        </div>
    </section>

    <!-- ========== ABOUT SECTION ========== -->
    <section class="section">
        <div class="container">
            <div class="about-container">
                <div class="about-img">
                    <img src="https://images.unsplash.com/photo-1527525443983-6e60c75fff46?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2065&q=80" alt="About Community Disaster Network">
                </div>
                
                <div class="about-content">
                    <h2 class="section-title text-left">About Our Network</h2>
                    <p>Community Disaster Network was founded in 2010 after a devastating hurricane showed the power of community organizing in disaster response. We believe that prepared, connected communities are more resilient in the face of disasters.</p>
                    <p>Our platform brings together neighbors, local organizations, and emergency responders to create a coordinated network of support before, during, and after disasters.</p>
                    
                    <ul class="about-list">
                        <li><i class="fas fa-check-circle"></i> Serving communities across all 50 states</li>
                        <li><i class="fas fa-check-circle"></i> Partnered with FEMA and Red Cross</li>
                        <li><i class="fas fa-check-circle"></i> 100+ certified disaster preparedness trainers</li>
                        <li><i class="fas fa-check-circle"></i> Multilingual resources available</li>
                    </ul>
                    
                    <a href="about.php" class="btn btn-primary">Learn More About Us</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== TESTIMONIALS SECTION ========== -->
    <section class="section testimonials">
        <div class="container">
            <h2 class="section-title">Community Stories</h2>
            <p class="text-center mb-6">Hear from communities that have strengthened their resilience</p>
            
            <div class="testimonials-container">
                <div class="testimonial-card">
                    <p class="testimonial-text">When the wildfires hit, our neighborhood was prepared because of Community Disaster Network. We had evacuation plans, knew who needed help, and could share real-time information that saved lives.</p>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="Maria Gonzalez">
                        </div>
                        <div class="author-info">
                            <h4>Maria Gonzalez</h4>
                            <p>Neighborhood Coordinator, California</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <p class="testimonial-text">The training we received helped our community center become a hub during the floods. We were able to organize volunteers, distribute supplies, and provide accurate information to hundreds of families.</p>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="James Wilson">
                        </div>
                        <div class="author-info">
                            <h4>James Wilson</h4>
                            <p>Community Center Director, Louisiana</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <p class="testimonial-text">After the tornado, our network helped us quickly identify who needed help and connect them with resources. The recovery would have taken much longer without these connections.</p>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Rev. Sarah Johnson">
                        </div>
                        <div class="author-info">
                            <h4>Rev. Sarah Johnson</h4>
                            <p>Faith Community Leader, Oklahoma</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== CONTACT SECTION ========== -->
    <section class="section" id="get-involved">
        <div class="container">
            <h2 class="section-title">Get Involved</h2>
            <p class="text-center mb-6">Connect with us to strengthen your community's resilience</p>
            
            <div class="contact-container">
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Our Office</h3>
                            <p>123 Disaster  finder,<br>India, DC 20005</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                           <div class="contact-details">
                            <h3>24/7 Support Line</h3>
                            <p><a href="tel:9443663439">+91 9443663439</a></p>
                             <p><a href="tel:9003456726">+91 9003456726</a></p>
                            <p>Emergency support available anytime</p>
                             </div>
                           </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Email</h3>
                            <p><a href="mailto:disastermanagementc@gmail.com">disastermanagementc@gmail.com</a></p>
                            <p>General inquiries and partnership requests</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Hours</h3>
                            <p>Monday-Friday:24/7</p>
                        </div>
                    </div>
                </div>
                
                <div class="contact-form">
                        <form action="submit_contact.php" method="POST">
                      <div class="form-group">
                      <label for="name" class="form-label">Your Name</label>
                  <input type="text" id="name" name="name" class="form-control" required>
                 </div>
        
                    <div class="form-group">
                      <label for="email" class="form-label">Email Address</label>
                     <input type="email" id="email" name="email" class="form-control" required>
                 </div>
        
                 <div class="form-group">
                     <label for="community" class="form-label">Community/Organization</label>
                      <input type="text" id="community" name="community" class="form-control" required>
                   </div>
        
               <div class="form-group">
                  <label for="message" class="form-label">How can we help?</label>
                   <textarea id="message" name="message" class="form-control" required></textarea>
                  </div>
        
                <button type="submit" class="btn btn-primary w-100">Send Message</button>
               </form>
                </div>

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
                        <li><a href="contact.html">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h3 class="footer-title">Resources</h3>
                    <ul class="footer-links">
                        <li><a href="#">Preparedness Guides</a></li>
                        <li><a href="#">Training Materials</a></li>
                        <li><a href="#">Volunteer Toolkit</a></li>
                        <li><a href="#">Recovery Resources</a></li>
                        <li><a href="#">Community Templates</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h3 class="footer-title">Newsletter</h3>
                    <p class="footer-description">Subscribe for monthly preparedness tips and community stories.</p>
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

    <script>
        
        // ========== NAVBAR SCROLL EFFECT ==========
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // ========== MOBILE MENU TOGGLE ==========
        const toggleBtn = document.getElementById('toggleBtn');
        const navLinks = document.getElementById('navLinks');
        
        toggleBtn.addEventListener('click', function() {
            navLinks.classList.toggle('active');
            toggleBtn.innerHTML = navLinks.classList.contains('active') ? 
                '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
        });

        // ========== SMOOTH SCROLLING ==========
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile menu if open
                    if (navLinks.classList.contains('active')) {
                        navLinks.classList.remove('active');
                        toggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
                    }
                }
            });
        });

        // ========== FORM SUBMISSION ==========
        document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('submit_contact.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(result => {
        if (result.trim() === 'success') {
            alert('Thank you for your message! We will get back to you soon.');
            contactForm.reset();
        } else {
            alert('Something went wrong. Please try again.');
        }
    })
    .catch(error => console.error('Error:', error));
});


        // ========== ANIMATION ON SCROLL ==========
        const animateOnScroll = function() {
            const elements = document.querySelectorAll('.animate-fadeIn');
            
            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (elementPosition < windowHeight - 100) {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }
            });
        };

        // Run once on page load
        animateOnScroll();
        
        // Run on scroll
        window.addEventListener('scroll', animateOnScroll);

        // ========== ACTIVE LINK HIGHLIGHTING ==========
        const sections = document.querySelectorAll('section');
        const navItems = document.querySelectorAll('.nav-links a');
        
        window.addEventListener('scroll', function() {
            let current = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                
                if (pageYOffset >= sectionTop - 200) {
                    current = section.getAttribute('id');
                }
            });
            
            navItems.forEach(item => {
                item.classList.remove('active');
                if (item.getAttribute('href').includes(current)) {
                    item.classList.add('active');
                }
            });
        });

        // ========== HERO BOXES ANIMATION ==========
        const heroBoxes = document.querySelectorAll('.hero-box');
        
        heroBoxes.forEach((box, index) => {
            box.style.transitionDelay = `${index * 0.1}s`;
        });

        // ========== PRELOADER ==========
        window.addEventListener('load', function() {
            const preloader = document.createElement('div');
            preloader.className = 'preloader';
            preloader.innerHTML = `
                <div class="spinner">
                    <i class="fas fa-people-carry fa-spin"></i>
                </div>
            `;
            
            document.body.prepend(preloader);
            
            setTimeout(() => {
                preloader.style.opacity = '0';
                setTimeout(() => {
                    preloader.remove();
                }, 500);
            }, 1500);
        });

        // ========== SERVICE CARD HOVER EFFECT ==========
        const serviceCards = document.querySelectorAll('.service-card');
        
        serviceCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.service-icon i');
                icon.classList.add('fa-bounce');
            });
            
            card.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.service-icon i');
                icon.classList.remove('fa-bounce');
            });
        });

        // ========== TESTIMONIAL AUTO ROTATE ==========
        let currentTestimonial = 0;
        const testimonials = document.querySelectorAll('.testimonial-card');
        
        function rotateTestimonials() {
            testimonials.forEach(testimonial => {
                testimonial.style.display = 'none';
            });
            
            currentTestimonial = (currentTestimonial + 1) % testimonials.length;
            testimonials[currentTestimonial].style.display = 'block';
        }
        
        // Set interval if there are testimonials
        if (testimonials.length > 0) {
            // Initially show first testimonial
            testimonials[0].style.display = 'block';
            
            // Rotate every 5 seconds
            setInterval(rotateTestimonials, 5000);
        }

        // ========== BACK TO TOP BUTTON ==========
        const backToTopBtn = document.createElement('button');
        backToTopBtn.className = 'back-to-top';
        backToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
        backToTopBtn.title = 'Back to top';
        document.body.appendChild(backToTopBtn);
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopBtn.style.opacity = '1';
                backToTopBtn.style.visibility = 'visible';
            } else {
                backToTopBtn.style.opacity = '0';
                backToTopBtn.style.visibility = 'hidden';
            }
        });
        
        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Style the back to top button
        backToTopBtn.style.position = 'fixed';
        backToTopBtn.style.bottom = '30px';
        backToTopBtn.style.right = '30px';
        backToTopBtn.style.width = '50px';
        backToTopBtn.style.height = '50px';
        backToTopBtn.style.backgroundColor = 'var(--primary)';
        backToTopBtn.style.color = 'white';
        backToTopBtn.style.borderRadius = '50%';
        backToTopBtn.style.border = 'none';
        backToTopBtn.style.cursor = 'pointer';
        backToTopBtn.style.display = 'flex';
        backToTopBtn.style.alignItems = 'center';
        backToTopBtn.style.justifyContent = 'center';
        backToTopBtn.style.fontSize = '1.25rem';
        backToTopBtn.style.boxShadow = 'var(--shadow-md)';
        backToTopBtn.style.transition = 'var(--transition)';
        backToTopBtn.style.opacity = '0';
        backToTopBtn.style.visibility = 'hidden';
        backToTopBtn.style.zIndex = '999';
        
        backToTopBtn.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'var(--secondary)';
            this.style.transform = 'translateY(-3px)';
        });
        
        backToTopBtn.addEventListener('mouseleave', function() {
            this.style.backgroundColor = 'var(--primary)';
            this.style.transform = 'translateY(0)';
        });
    </script>
</body>
</html>