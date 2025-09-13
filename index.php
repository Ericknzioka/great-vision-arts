<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Great Vision Arts Production</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #2563eb;
            --light-blue: #dbeafe;
            --dark-blue: #1e40af;
            --accent-blue: #3b82f6;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ffffff;
            color: #333;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            box-shadow: 0 2px 10px rgba(37, 99, 235, 0.2);
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: bold;
            color: white !important;
        }

        .navbar-nav .nav-link {
            color: white !important;
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--light-blue) !important;
        }

        .navbar-logo {
            height: 64px;
            width: auto;
            margin-right: 10px;
            border-radius: 10px;
            object-fit: contain;
            background: #fff;
            padding: 4px 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="10" cy="50" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="90" cy="30" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .section-padding {
            padding: 80px 0;
        }

        .section-title {
            color: var(--primary-blue);
            font-weight: bold;
            margin-bottom: 40px;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
            border-radius: 2px;
        }

        .card {
            border: none;
            box-shadow: 0 5px 20px rgba(37, 99, 235, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 15px;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(37, 99, 235, 0.2);
        }

        .card-header {
            background: linear-gradient(135deg, var(--light-blue), #f0f9ff);
            border-bottom: 2px solid var(--primary-blue);
            font-weight: bold;
            color: var(--dark-blue);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px;
        }

        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--primary-blue);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
            padding-left: 40px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 0;
            width: 16px;
            height: 16px;
            background: var(--primary-blue);
            border-radius: 50%;
            border: 3px solid white;
        }

        .footer {
            background: linear-gradient(135deg, var(--dark-blue), var(--primary-blue));
            color: white;
            padding: 50px 0 20px;
        }

        .footer h5 {
            color: var(--light-blue);
            margin-bottom: 20px;
        }

        .footer a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: var(--light-blue);
        }

        .stats-section {
            background: var(--light-blue);
            padding: 60px 0;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: var(--primary-blue);
        }

        .team-img {
            height: 150px;
            width: 100%;
            object-fit: contain;
            background: #fff;
            padding: 10px;
            border-radius: 12px;
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 0;
            }
            
            .section-padding {
                padding: 50px 0;
            }
            
            .stat-number {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#home">
                <img src="images/logo.jpeg?v=<?php echo time(); ?>" class="navbar-logo" alt="Great Vision Arts Logo">
                <span>Great Vision Arts</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#capabilities">Capabilities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#team">Team</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 hero-content">
                    <h1 class="display-4 fw-bold mb-4">Great Vision Arts Production</h1>
                    <p class="lead mb-4">The creative powerhouse in Lower Eastern Kenya, voicing social issues through performing and visual arts for over 7 years.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#about" class="btn btn-primary btn-lg">
                            <i class="fas fa-users me-2"></i>Learn More
                        </a>
                        <a href="#contact" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-envelope me-2"></i>Get in Touch
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="feature-icon mx-auto" style="width: 200px; height: 200px; font-size: 4rem;">
                        <i class="fas fa-masks-theater"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="stat-number">7+</div>
                    <h5 class="text-muted">Years of Excellence</h5>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">100+</div>
                    <h5 class="text-muted">Productions</h5>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">50+</div>
                    <h5 class="text-muted">Artists Supported</h5>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">10+</div>
                    <h5 class="text-muted">Sectors Served</h5>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-title">Who We Are</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h4 class="mb-0"><i class="fas fa-flag me-2"></i>Our Mission</h4>
                        </div>
                        <div class="card-body">
                            <p>Great Vision Arts Production is a dynamic theatre company based in Machakos, Kenya. We are a creative powerhouse that voices social issues through the creation and presentation of performing and visual arts.</p>
                            <p>For over 7 years, we have been actively working in the Lower Eastern region, supporting the professional advancement of artists and triggering meaningful conversations that impact society positively.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h4 class="mb-0"><i class="fas fa-palette me-2"></i>Our Approach</h4>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                <div class="timeline-item">
                                    <h6>Community Theatre</h6>
                                    <p>Grassroots engagement through local performances</p>
                                </div>
                                <div class="timeline-item">
                                    <h6>Boardroom Theatre</h6>
                                    <p>Corporate and professional presentations</p>
                                </div>
                                <div class="timeline-item">
                                    <h6>Street Art Installations</h6>
                                    <p>Public art that speaks to social issues</p>
                                </div>
                                <div class="timeline-item">
                                    <h6>Artists' Hangouts</h6>
                                    <p>Collaborative spaces for creative development</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Capabilities Section -->
    <section id="capabilities" class="section-padding bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-title">Our Capabilities</h2>
                    <p class="lead mb-5">Innovation meets tradition in our comprehensive approach to performing arts</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="fas fa-laptop"></i>
                        </div>
                        <h4>Technology Integration</h4>
                        <p>We embrace cutting-edge technology to enhance our artistic reach and impact. Our seamless transition into virtual platforms enables global audiences to experience our art through live broadcast performances.</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4>Continuous Learning</h4>
                        <p>Our creative directors undergo rigorous training and participate in immersive workshops to stay at the forefront of industry advancements and contemporary theatre practices.</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h4>Global Reach</h4>
                        <p>We stay in sync with global trends while maintaining our local relevance, delivering efficiency and effectiveness that transcends geographical boundaries.</p>
                    </div>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body p-5">
                            <h4 class="text-center mb-4">Our Commitment to Excellence</h4>
                            <p class="text-center">In the dynamic landscape of today's world, Great Vision Arts Production remains at the forefront of innovation, constantly evolving to meet the ever-changing demands of the performing arts industry. Our journey is a testament to our unwavering dedication to the arts and our relentless pursuit of excellence.</p>
                            <p class="text-center">With every performance, we strive to inspire, provoke thought, and foster positive change in our society. As we navigate the ever-evolving landscape of performing arts, we stand firm in our commitment to innovation, creativity, and the timeless power of storytelling.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-title">Our Services</h2>
                    <p class="lead mb-5">Comprehensive solutions for awareness, education, and entertainment</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="feature-icon" style="width: 60px; height: 60px; font-size: 1.5rem; float: left; margin-right: 20px;">
                                <i class="fas fa-bullhorn"></i>
                            </div>
                            <h5>Awareness Campaigns</h5>
                            <p>We collaborate with multiple sectors to create impactful awareness campaigns that address social issues and promote positive change in communities.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="feature-icon" style="width: 60px; height: 60px; font-size: 1.5rem; float: left; margin-right: 20px;">
                                <i class="fas fa-comments"></i>
                            </div>
                            <h5>Conversation Starters</h5>
                            <p>Our performances and installations are designed to trigger meaningful conversations that lead to social awareness and community engagement.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="feature-icon" style="width: 60px; height: 60px; font-size: 1.5rem; float: left; margin-right: 20px;">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <h5>Educational Programs</h5>
                            <p>We develop and deliver educational content through artistic mediums, making learning engaging and memorable for diverse audiences.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="feature-icon" style="width: 60px; height: 60px; font-size: 1.5rem; float: left; margin-right: 20px;">
                                <i class="fas fa-smile"></i>
                            </div>
                            <h5>Entertainment</h5>
                            <p>Our productions provide high-quality entertainment that not only captivates audiences but also delivers meaningful messages and cultural value.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section id="team" class="section-padding bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-title">Meet the Team</h2>
                    <p class="lead mb-5">The passionate professionals behind Great Vision Arts Production</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 text-center">
                        <img src="images/producer.jpeg?v=<?php echo time(); ?>" class="card-img-top team-img" alt="Robert Musyoka Mutua">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Robert Musyoka Mutua</h5>
                            <p class="text-muted mb-0">Producer & Founder</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 text-center">
                        <img src="images/finance.jpeg?v=<?php echo time(); ?>" class="card-img-top team-img" alt="Faith Ngina">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Faith Ngina</h5>
                            <p class="text-muted mb-0">Finance & Administration Lead</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 text-center">
                        <img src="images/stagemanager.jpeg?v=<?php echo time(); ?>" class="card-img-top team-img" alt="Januaris Kyalo Mutiso">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Januaris Kyalo Mutiso</h5>
                            <p class="text-muted mb-0">Sound/Light Technician & Stage Manager</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 text-center">
                        <img src="images/communication.jpeg?v=<?php echo time(); ?>" class="card-img-top team-img" alt="Erick Nzioka">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Erick Nzioka</h5>
                            <p class="text-muted mb-0">Communication & Social Media Manager</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section-padding bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-title">Get In Touch</h2>
                    <p class="lead mb-5">Ready to collaborate? Let's create something amazing together.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card">
                        <div class="card-body p-5">
                            <form id="contactForm">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" id="name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="subject" required>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" rows="5" required></textarea>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5><i class="fas fa-theater-masks me-2"></i>Great Vision Arts</h5>
                    <p>A creative powerhouse voicing social issues through performing and visual arts in Lower Eastern Kenya.</p>
                    <div class="d-flex gap-3">
                        <a href="https://whatsapp.com/channel/0029VadpAvOEquiRXzpiGn1L" class="btn btn-outline-light btn-sm" target="_blank" title="WhatsApp Channel">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://www.facebook.com/share/15GmePohAp/" class="btn btn-outline-light btn-sm" target="_blank" title="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="https://www.instagram.com/greatvisionartsproduction?igsh=bHpmNTVvZmJxMDRx" class="btn btn-outline-light btn-sm" target="_blank" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://vm.tiktok.com/ZMSGy7wh4/" class="btn btn-outline-light btn-sm" target="_blank" title="TikTok">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#home">Home</a></li>
                        <li class="mb-2"><a href="#about">About Us</a></li>
                        <li class="mb-2"><a href="#capabilities">Capabilities</a></li>
                        <li class="mb-2"><a href="#services">Services</a></li>
                        <li class="mb-2"><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Kangundo Road, Machakos, Kenya
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            <a href="mailto:greatvisionartsproduction@gmail.com" class="text-light">greatvisionartsproduction@gmail.com</a>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            <a href="tel:+254707748984" class="text-light">+254707748984</a> / <a href="tel:+254750699644" class="text-light">+254750699644</a>
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2025 Great Vision Arts Production. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <small>Made with <i class="fas fa-heart text-danger"></i> for the arts community</small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offsetTop = target.offsetTop - 80;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.backgroundColor = 'rgba(37, 99, 235, 0.95)';
            } else {
                navbar.style.backgroundColor = 'transparent';
            }
        });

        // Contact form handler
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                subject: document.getElementById('subject').value,
                message: document.getElementById('message').value
            };
            
            // Here you would typically send the data to your PHP backend
            // For now, we'll show a success message
            alert('Thank you for your message! We will get back to you soon.');
            
            // Reset form
            this.reset();
        });

        // Add animation to cards on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all cards
        document.querySelectorAll('.card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });

        // Counter animation for stats
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            const speed = 200;

            counters.forEach(counter => {
                const target = parseInt(counter.textContent.replace('+', ''));
                const count = +counter.innerText.replace('+', '');
                const increment = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + increment) + '+';
                    setTimeout(() => animateCounters(), 1);
                } else {
                    counter.innerText = target + '+';
                }
            });
        }

        // Trigger counter animation when stats section is visible
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    statsObserver.unobserve(entry.target);
                }
            });
        });

        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            statsObserver.observe(statsSection);
        }
    </script>

    <?php
    // PHP code for handling form submissions (example)
    if ($_POST) {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $subject = htmlspecialchars($_POST['subject']);
        $message = htmlspecialchars($_POST['message']);
        
        // Here you would typically:
        // 1. Validate the data
        // 2. Save to database
        // 3. Send email notification
        // 4. Return JSON response
        
        $response = array(
            'status' => 'success',
            'message' => 'Thank you for your message! We will get back to you soon.'
        );
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    ?>
</body>
</html>