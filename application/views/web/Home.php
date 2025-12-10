<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GeoVisor - Modern Web GIS Platform</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="<?=base_url()?>assets/web/assets/css/variables.css">
    <link rel="stylesheet" href="<?=base_url()?>assets/web/assets/css/style.css">
    <link rel="stylesheet" href="<?=base_url()?>assets/web/assets/css/responsive.css">
</head>
<body>

    <header class="main-header">
        <div class="container nav-container">
            <div class="logo">
                <i class="fa-solid fa-map-location-dot" style="color: var(--primary-color);"></i> GeoVisor
            </div>
            <nav>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#demo">Map Demo</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <a href="#demo" class="btn btn-primary">Get Started</a>
        </div>
    </header>
    <section class="hero-section text-center" id="home">
        <div class="container hero-content">
            <h1>Spatial Intelligence <br>for Modern Businesses</h1>
            <p>Analyze locations, discover trends, and manage facilities with our high-performance Web GIS platform. Designed for clarity and precision.</p>
            <div class="cta-group">
                <a href="#demo" class="btn btn-primary">Try Interactive Demo</a>
                <a href="#features" class="btn" style="background: white; border: 1px solid #ccc; margin-left: 10px;">Learn More</a>
            </div>
        </div>
    </section>
    <section class="section map-preview-section" id="demo">
        <div class="container">
            <div class="section-header text-center" style="margin-bottom: 40px;">
                <h2 style="color: var(--secondary-color);">Interactive Map Interface</h2>
                <p>Experience the clean, user-friendly dashboard.</p>
            </div>

        <div class="mockup-container">
            
            <iframe src="<?=base_url()?>/home" width="1140" height="650" style="border:none;"></iframe>
    </section>
    <section class="section" id="features">
        <div class="container">
            <div class="text-center" style="margin-bottom: 50px;">
                <h2 style="color: var(--secondary-color);">Powerful Features</h2>
                <p>Everything you need to analyze spatial data.</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="icon-box"><i class="fa-solid fa-layer-group"></i></div>
                    <h3>Real-time Layers</h3>
                    <p>Toggle between multiple data layers instantly to visualize complex datasets without reloading.</p>
                </div>
                <div class="feature-card">
                    <div class="icon-box"><i class="fa-solid fa-utensils"></i></div>
                    <h3>Halal Locator</h3>
                    <p>Specialized filtering to locate halal-certified restaurants and facilities with precision.</p>
                </div>
                <div class="feature-card">
                    <div class="icon-box"><i class="fa-solid fa-chart-pie"></i></div>
                    <h3>Data Analysis</h3>
                    <p>Integrated tools to calculate distances, buffer zones, and density directly on the map.</p>
                </div>
                 <div class="feature-card">
                    <div class="icon-box"><i class="fa-solid fa-mobile-screen"></i></div>
                    <h3>Fully Responsive</h3>
                    <p>Access your GIS data from any device. The interface adapts seamlessly to mobile and tablet.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="section" style="background-color: white; border-top: 1px solid var(--border-color);">
        <div class="container">
            <div class="features-grid" style="text-align: center;">
                <div>
                    <h4 style="color: var(--primary-color);">Scalable</h4>
                    <p>Built to handle millions of data points.</p>
                </div>
                <div>
                    <h4 style="color: var(--primary-color);">Secure</h4>
                    <p>Enterprise-grade encryption.</p>
                </div>
                <div>
                    <h4 style="color: var(--primary-color);">Customizable</h4>
                    <p>Easily brandable via CSS variables.</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container footer-content">
            <div class="footer-brand">
                <h2 style="color: white;">GeoVisor</h2>
                <p>&copy; 2024 Web GIS Platform. All rights reserved.</p>
            </div>
            <div class="footer-links">
                <a href="#" style="margin-left: 20px;">Privacy Policy</a>
                <a href="#" style="margin-left: 20px;">Terms of Service</a>
                <a href="#" style="margin-left: 20px;">Contact Support</a>
            </div>
        </div>
    </footer>
    <script src="<?=base_url()?>assets/web/assets/js/main.js"></script>
</body>
</html>