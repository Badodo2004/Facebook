<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Free Presentation Maker</title>
    
    <!-- Bootstrap CSS with Replit dark theme -->
    <link href="https://cdn.replit.com/agent/bootstrap-agent-dark-theme.min.css" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Custom styles for the Free Presentation Maker */

        /* Hero Section Styling */
        .hero-section {
            background: linear-gradient(135deg, var(--bs-dark) 0%, var(--bs-secondary) 100%);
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .hero-title {
            position: relative;
            z-index: 2;
            background: linear-gradient(135deg, var(--bs-primary), var(--bs-info));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* CTA Button Styling */
        .cta-button {
            position: relative;
            z-index: 2;
            font-size: 1.25rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(var(--bs-primary-rgb), 0.3);
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(var(--bs-primary-rgb), 0.4);
        }

        .cta-container {
            position: relative;
            z-index: 2;
        }

        /* Feature Items */
        .feature-item {
            padding: 2rem 1rem;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .feature-item:hover {
            transform: translateY(-5px);
        }

        .feature-item i {
            transition: color 0.3s ease;
        }

        .feature-item:hover i {
            color: var(--bs-info) !important;
        }

        /* Card Hover Effects */
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        /* Navigation Enhancements */
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(var(--bs-dark-rgb), 0.95) !important;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-size: 1.5rem;
            transition: color 0.3s ease;
        }

        .navbar-brand:hover {
            color: var(--bs-primary) !important;
        }

        /* Template Cards */
        .template-card {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .template-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        /* Demo Interface */
        .app-mockup {
            border: 2px solid var(--bs-primary);
            box-shadow: 0 15px 35px rgba(var(--bs-primary-rgb), 0.1);
        }

        .demo-interface {
            min-height: 300px;
        }

        .slide-thumb {
            min-height: 40px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .slide-thumb:hover {
            background: var(--bs-primary) !important;
        }

        .canvas-area {
            min-height: 250px;
            border: 1px dashed var(--bs-secondary);
        }

        /* Responsive Typography */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .cta-button {
                font-size: 1.1rem;
                padding: 0.75rem 2rem;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .display-4 {
                font-size: 2rem;
            }
            
            .display-5 {
                font-size: 1.75rem;
            }
        }

        /* Animation for feature icons */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }

        .feature-item i:hover {
            animation: pulse 1s infinite;
        }

        /* Footer Styling */
        footer {
            background: var(--bs-dark) !important;
            border-top: 1px solid var(--bs-secondary);
        }

        /* Smooth scrolling for anchor links */
        html {
            scroll-behavior: smooth;
        }

        /* Focus states for accessibility */
        .btn:focus,
        .nav-link:focus {
            box-shadow: 0 0 0 0.2rem rgba(var(--bs-primary-rgb), 0.25);
        }

        /* Loading animation for buttons */
        .btn.loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .btn.loading::after {
            content: '';
            display: inline-block;
            width: 1rem;
            height: 1rem;
            margin-left: 0.5rem;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Page sections */
        .section {
            display: none;
        }

        .section.active {
            display: block;
        }

        /* Error pages styling */
        .error-content {
            text-align: center;
        }

        .error-icon {
            opacity: 0.6;
        }

        /* Contact and mission styling */
        .mission-item, .contact-method, .feature-story {
            text-align: center;
            padding: 2rem 1rem;
        }

        .feature-highlight {
            text-align: center;
            padding: 1rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#" onclick="showSection('home')">
                <i class="fas fa-presentation-screen me-2"></i>
                Free Presentation Maker
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('home')">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('about')">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('try-app')">Try App</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Home Section -->
    <div id="home" class="section active">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="row min-vh-100 align-items-center" style="padding-top: 80px;">
                    <div class="col-lg-8 mx-auto text-center">
                        <!-- Main Title -->
                        <h1 class="display-1 fw-bold mb-4 hero-title">
                            Free Presentation Maker
                        </h1>
                        
                        <!-- Subtitle -->
                        <p class="lead mb-5 text-muted fs-4">
                            Create stunning, professional presentations in minutes. 
                            No design skills required.
                        </p>
                        
                        <!-- Central CTA Button -->
                        <div class="cta-container mb-5">
                            <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-lg px-5 py-3 cta-button">
    <i class="fas fa-rocket me-2"></i>
    Try This App
</a>

                        </div>
                        
                        <!-- Features Preview -->
                        <div class="row mt-5">
                            <div class="col-md-4 mb-4">
                                <div class="feature-item">
                                    <i class="fas fa-magic fa-3x text-primary mb-3"></i>
                                    <h5>Easy to Use</h5>
                                    <p class="text-muted">Intuitive drag-and-drop interface</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div class="feature-item">
                                    <i class="fas fa-palette fa-3x text-primary mb-3"></i>
                                    <h5>Beautiful Templates</h5>
                                    <p class="text-muted">Professional designs ready to use</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div class="feature-item">
                                    <i class="fas fa-download fa-3x text-primary mb-3"></i>
                                    <h5>Export Anywhere</h5>
                                    <p class="text-muted">Download as PDF, PNG, or share online</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-5 bg-dark">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mx-auto text-center mb-5">
                        <h2 class="display-4 fw-bold mb-4">Why Choose Our Presentation Maker?</h2>
                        <p class="lead text-muted">Everything you need to create impactful presentations</p>
                    </div>
                </div>
                
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 bg-secondary border-0">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-bolt fa-3x text-warning mb-3"></i>
                                <h5 class="card-title">Lightning Fast</h5>
                                <p class="card-text text-muted">Create presentations in minutes, not hours</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 bg-secondary border-0">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-mobile-alt fa-3x text-info mb-3"></i>
                                <h5 class="card-title">Mobile Friendly</h5>
                                <p class="card-text text-muted">Works perfectly on all devices</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 bg-secondary border-0">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-cloud fa-3x text-success mb-3"></i>
                                <h5 class="card-title">Cloud Sync</h5>
                                <p class="card-text text-muted">Access your presentations anywhere</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 bg-secondary border-0">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Collaboration</h5>
                                <p class="card-text text-muted">Work together with your team</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 bg-secondary border-0">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-chart-bar fa-3x text-danger mb-3"></i>
                                <h5 class="card-title">Rich Media</h5>
                                <p class="card-text text-muted">Add charts, images, and videos</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 bg-secondary border-0">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-shield-alt fa-3x text-secondary mb-3"></i>
                                <h5 class="card-title">Secure</h5>
                                <p class="card-text text-muted">Your data is always protected</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h2 class="display-5 fw-bold mb-4">About Our Platform</h2>
                        <p class="lead mb-4">
                            Our free presentation maker is designed to democratize great design. 
                            Whether you're a student, professional, or entrepreneur, creating 
                            beautiful presentations shouldn't be complicated or expensive.
                        </p>
                        <p class="mb-4">
                            With our intuitive tools and professional templates, you can focus 
                            on your content while we take care of the design. Join thousands 
                            of users who have already discovered the power of effortless presentation creation.
                        </p>
                        <button class="btn btn-outline-primary btn-lg" onclick="showSection('try-app')">
                            Get Started Now
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <div class="text-center">
                            <i class="fas fa-presentation-screen fa-10x text-primary opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Final CTA Section -->
        <section class="py-5 bg-primary">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mx-auto text-center">
                        <h2 class="display-5 fw-bold text-white mb-4">Ready to Create Amazing Presentations?</h2>
                        <p class="lead text-white mb-4">Join thousands of users who trust our platform</p>
                        <button class="btn btn-light btn-lg px-5 py-3" onclick="showSection('try-app')">
                            <i class="fas fa-arrow-right me-2"></i>
                            Start Creating Now
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Try App Section -->
    <div id="try-app" class="section">
        <section class="hero-section py-5">
            <div class="container">
                <div class="row min-vh-100 align-items-center justify-content-center" style="padding-top: 80px;">
                    <div class="col-lg-8 text-center">
                        <div class="app-demo-container">
                            <h1 class="display-3 fw-bold mb-4 text-primary">
                                <i class="fas fa-rocket me-3"></i>
                                Welcome to Our App!
                            </h1>
                            
                            <p class="lead mb-5 text-muted fs-4">
                                Start creating amazing presentations right now. 
                                Choose a template and let your creativity flow.
                            </p>
                            
                            <!-- App Interface Mockup -->
                            <div class="app-mockup bg-secondary rounded-3 p-4 mb-5">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="template-card bg-dark rounded p-3 text-center">
                                            <i class="fas fa-file-powerpoint fa-3x text-primary mb-2"></i>
                                            <h6>Business Template</h6>
                                            <small class="text-muted">Professional slides</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="template-card bg-dark rounded p-3 text-center">
                                            <i class="fas fa-graduation-cap fa-3x text-success mb-2"></i>
                                            <h6>Education Template</h6>
                                            <small class="text-muted">Academic presentations</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="template-card bg-dark rounded p-3 text-center">
                                            <i class="fas fa-chart-line fa-3x text-warning mb-2"></i>
                                            <h6>Analytics Template</h6>
                                            <small class="text-muted">Data visualization</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="d-flex gap-3 justify-content-center flex-wrap">
                                <button class="btn btn-primary btn-lg px-4 py-3" onclick="startCreating()">
                                    <i class="fas fa-plus me-2"></i>
                                    Create New Presentation
                                </button>
                                <button class="btn btn-outline-secondary btn-lg px-4 py-3" onclick="showTemplates()">
                                    <i class="fas fa-th-large me-2"></i>
                                    Browse Templates
                                </button>
                            </div>
                            
                            <!-- Features List -->
                            <div class="row mt-5 g-4">
                                <div class="col-md-3">
                                    <div class="feature-highlight text-center">
                                        <i class="fas fa-mouse-pointer fa-2x text-primary mb-3"></i>
                                        <h6>Drag & Drop</h6>
                                        <small class="text-muted">Easy element placement</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="feature-highlight text-center">
                                        <i class="fas fa-images fa-2x text-success mb-3"></i>
                                        <h6>Rich Media</h6>
                                        <small class="text-muted">Images, videos, charts</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="feature-highlight text-center">
                                        <i class="fas fa-share-alt fa-2x text-warning mb-3"></i>
                                        <h6>Easy Sharing</h6>
                                        <small class="text-muted">Export & collaborate</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="feature-highlight text-center">
                                        <i class="fas fa-mobile-alt fa-2x text-info mb-3"></i>
                                        <h6>Responsive</h6>
                                        <small class="text-muted">Works on all devices</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- About Section -->
    <div id="about" class="section">
        <!-- About Hero Section -->
        <section class="hero-section py-5">
            <div class="container">
                <div class="row align-items-center min-vh-75" style="padding-top: 80px;">
                    <div class="col-lg-6">
                        <h1 class="display-4 fw-bold mb-4">About Free Presentation Maker</h1>
                        <p class="lead mb-4">
                            We're on a mission to democratize great design and make professional 
                            presentation creation accessible to everyone, everywhere.
                        </p>
                        <button class="btn btn-primary btn-lg" onclick="showSection('try-app')">
                            <i class="fas fa-rocket me-2"></i>
                            Try Our Platform
                        </button>
                    </div>
                    <div class="col-lg-6 text-center">
                        <i class="fas fa-users fa-10x text-primary opacity-75"></i>
                    </div>
                </div>
            </div>
        </section>

        <!-- Mission Section -->
        <section class="py-5 bg-dark">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mx-auto text-center">
                        <h2 class="display-5 fw-bold mb-4">Our Mission</h2>
                        <p class="lead text-muted mb-5">
                            To empower individuals and organizations to create stunning presentations 
                            that communicate ideas effectively, without the need for design expertise 
                            or expensive software.
                        </p>
                        
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="mission-item">
                                    <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                                    <h5>Passion</h5>
                                    <p class="text-muted">We love what we do and it shows in every feature</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mission-item">
                                    <i class="fas fa-lightbulb fa-3x text-warning mb-3"></i>
                                    <h5>Innovation</h5>
                                    <p class="text-muted">Constantly improving and adding new capabilities</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mission-item">
                                    <i class="fas fa-handshake fa-3x text-success mb-3"></i>
                                    <h5>Community</h5>
                                    <p class="text-muted">Building a platform that serves our users' needs</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="py-5 bg-secondary">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mx-auto text-center">
                        <h2 class="display-6 fw-bold mb-4">Get In Touch</h2>
                        <p class="lead text-muted mb-4">
                            Have questions, feedback, or suggestions? We'd love to hear from you.
                        </p>
                        
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="contact-method">
                                    <i class="fas fa-envelope fa-2x text-primary mb-3"></i>
                                    <h6>Email Us</h6>
                                    <p class="text-muted small">hello@freepresentationmaker.com</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="contact-method">
                                    <i class="fas fa-comments fa-2x text-success mb-3"></i>
                                    <h6>Live Chat</h6>
                                    <p class="text-muted small">Available 9am-5pm EST</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="contact-method">
                                    <i class="fas fa-question-circle fa-2x text-warning mb-3"></i>
                                    <h6>Help Center</h6>
                                    <p class="text-muted small">Find answers to common questions</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-5">
                            <button class="btn btn-primary btn-lg px-5" onclick="showSection('try-app')">
                                Ready to Start? Try Our App
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Free Presentation Maker</h5>
                    <p class="text-muted">Create stunning presentations effortlessly</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted">&copy; 2025 Free Presentation Maker. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Demo Modal -->
    <div class="modal fade" id="demoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">
                        <i class="fas fa-play me-2"></i>
                        Presentation Editor Demo
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="demo-interface bg-secondary rounded p-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-file me-2"></i>
                            <span>My Amazing Presentation</span>
                            <div class="ms-auto">
                                <button class="btn btn-sm btn-outline-primary me-2">
                                    <i class="fas fa-save"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-share"></i>
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <div class="slides-panel bg-dark rounded p-2">
                                    <h6 class="small mb-2">Slides</h6>
                                    <div class="slide-thumb bg-primary rounded mb-2 p-2 text-center">
                                        <small>1</small>
                                    </div>
                                    <div class="slide-thumb bg-secondary rounded mb-2 p-2 text-center">
                                        <small>2</small>
                                    </div>
                                    <div class="slide-thumb bg-secondary rounded p-2 text-center">
                                        <small>3</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-9">
                                <div class="canvas-area bg-light rounded p-4 text-dark">
                                    <h4 class="text-center mb-4">Welcome to Our Product</h4>
                                    <div class="d-flex justify-content-center mb-3">
                                        <div class="bg-primary rounded" style="width: 200px; height: 100px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-chart-bar fa-3x text-white"></i>
                                        </div>
                                    </div>
                                    <p class="text-center">Your content goes here...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Start Editing</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Main JavaScript for Free Presentation Maker
        
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize the application
            initializeApp();
        });

        function initializeApp() {
            // Add smooth scrolling for navigation links
            setupSmoothScrolling();
            
            // Add interactive effects to CTA buttons
            setupCTAButtons();
            
            // Add hover effects to feature cards
            setupFeatureCards();
            
            // Add navbar scroll effects
            setupNavbarEffects();
            
            // Initialize tooltips and popovers
            setupBootstrapComponents();
            
            // Setup template cards
            setupTemplateCards();
        }

        // Section Navigation
        function showSection(sectionId) {
            // Hide all sections
            const sections = document.querySelectorAll('.section');
            sections.forEach(section => {
                section.classList.remove('active');
            });
            
            // Show target section
            const targetSection = document.getElementById(sectionId);
            if (targetSection) {
                targetSection.classList.add('active');
                
                // Scroll to top
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
            
            // Track navigation
            trackEvent('navigation', {
                section: sectionId
            });
        }

        // Smooth scrolling for anchor links
        function setupSmoothScrolling() {
            const navLinks = document.querySelectorAll('a[href^="#"]');
            
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        e.preventDefault();
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        }

        // CTA Button interactions
        function setupCTAButtons() {
            const ctaButtons = document.querySelectorAll('.cta-button');
            
            ctaButtons.forEach(button => {
                // Add click analytics tracking
                button.addEventListener('click', function(e) {
                    // Track CTA click
                    trackEvent('cta_click', {
                        button_text: this.textContent.trim(),
                        location: 'hero_section'
                    });
                    
                    // Add loading state
                    this.classList.add('loading');
                    
                    // Remove loading state after navigation
                    setTimeout(() => {
                        this.classList.remove('loading');
                    }, 1000);
                });
                
                // Add hover effect with enhancement
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px) scale(1.02)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        }

        // Feature card interactions
        function setupFeatureCards() {
            const featureCards = document.querySelectorAll('.card');
            
            featureCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    // Add subtle glow effect
                    this.style.boxShadow = '0 15px 40px rgba(var(--bs-primary-rgb), 0.2)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.boxShadow = '';
                });
            });
        }

        // Template card setup
        function setupTemplateCards() {
            const templateCards = document.querySelectorAll('.template-card');
            
            templateCards.forEach(card => {
                card.addEventListener('click', function() {
                    startCreating();
                });
            });
        }

        // Navbar scroll effects
        function setupNavbarEffects() {
            const navbar = document.querySelector('.navbar');
            let lastScrollTop = 0;
            
            window.addEventListener('scroll', function() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                
                // Add background when scrolling
                if (scrollTop > 50) {
                    navbar.style.background = 'rgba(var(--bs-dark-rgb), 0.98)';
                    navbar.style.backdropFilter = 'blur(15px)';
                } else {
                    navbar.style.background = 'rgba(var(--bs-dark-rgb), 0.95)';
                    navbar.style.backdropFilter = 'blur(10px)';
                }
                
                // Hide/show navbar on scroll
                if (scrollTop > lastScrollTop && scrollTop > 100) {
                    // Scrolling down
                    navbar.style.transform = 'translateY(-100%)';
                } else {
                    // Scrolling up
                    navbar.style.transform = 'translateY(0)';
                }
                
                lastScrollTop = scrollTop;
            });
        }

        // Initialize Bootstrap components
        function setupBootstrapComponents() {
            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Initialize popovers
            const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            popoverTriggerList.map(function(popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
        }

        // App-specific functions
        function startCreating() {
            // Show demo modal
            const modal = new bootstrap.Modal(document.getElementById('demoModal'));
            modal.show();
            
            // Track event
            trackEvent('start_creating', {
                source: 'try_app_page'
            });
        }

        function showTemplates() {
            // Simulate template browser
            showNotification('Template browser coming soon! For now, enjoy the demo.', 'info');
            
            // Track event
            trackEvent('browse_templates', {
                source: 'try_app_page'
            });
        }

        // Analytics tracking function
        function trackEvent(eventName, eventData) {
            // This would integrate with Google Analytics, Mixpanel, etc.
            console.log('Tracking event:', eventName, eventData);
            
            // Example: Google Analytics 4
            if (typeof gtag !== 'undefined') {
                gtag('event', eventName, eventData);
            }
        }

        // Notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 90px; right: 20px; z-index: 9999; max-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(notification);
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }

        // Utility function for debouncing
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Intersection Observer for animations
        function setupScrollAnimations() {
            const animatedElements = document.querySelectorAll('.feature-item, .card');
            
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
            
            animatedElements.forEach(element => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(element);
            });
        }

        // Call scroll animations after DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            setupScrollAnimations();
        });

        // Keyboard navigation enhancements
        document.addEventListener('keydown', function(e) {
            // ESC key to close modals
            if (e.key === 'Escape') {
                const openModal = document.querySelector('.modal.show');
                if (openModal) {
                    const modal = bootstrap.Modal.getInstance(openModal);
                    modal.hide();
                }
            }
            
            // Tab navigation improvements
            if (e.key === 'Tab') {
                const focusableElements = document.querySelectorAll(
                    'a[href], button, textarea, input[type="text"], input[type="radio"], input[type="checkbox"], select'
                );
                
                // Add visible focus styles
                focusableElements.forEach(element => {
                    element.addEventListener('focus', function() {
                        this.style.outline = '2px solid var(--bs-primary)';
                        this.style.outlineOffset = '2px';
                    });
                    
                    element.addEventListener('blur', function() {
                        this.style.outline = '';
                        this.style.outlineOffset = '';
                    });
                });
            }
        });
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\myLoginApp\resources\views/ai.blade.php ENDPATH**/ ?>