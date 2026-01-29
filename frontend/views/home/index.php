<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventHub - Your Event Management Platform</title>
    <link rel="stylesheet" href="../assets/css/home.css">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">EventHub</a>
            <div class="navbar-links">
                <a href="#features" class="nav-link">Features</a>
                <a href="#about" class="nav-link">About</a>
                <?php if (!empty($userName)): ?>
                    <a href="<?php echo htmlspecialchars($dashboardPath ?? 'profile.php'); ?>" class="nav-link user-name">
                        <?php echo htmlspecialchars($userName); ?>
                    </a>
                    <a href="logout.php" class="btn-nav">Log out</a>
                <?php else: ?>
                    <a href="login.php" class="nav-link">Sign In</a>
                    <a href="register.php" class="btn-nav">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title">Discover Events That <span class="gradient-text">Move You</span></h1>
                <p class="hero-subtitle">Join thousands of events, from concerts to tech conferences. Your premier platform for discovering and managing amazing experiences.</p>
                <div class="hero-actions">
                    <?php if (!empty($userName)): ?>
                        <a href="<?php echo htmlspecialchars($dashboardPath ?? 'profile.php'); ?>" class="btn-hero-primary">Go to Dashboard</a>
                        <a href="#features" class="btn-hero-secondary">Explore Features</a>
                    <?php else: ?>
                        <a href="register.php" class="btn-hero-primary">Get Started Free</a>
                        <a href="#features" class="btn-hero-secondary">Explore Features</a>
                    <?php endif; ?>
                </div>
                <div class="hero-stats">
                    <div class="stat">
                        <div class="stat-number">10K+</div>
                        <div class="stat-label">Events</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">50K+</div>
                        <div class="stat-label">Users</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Cities</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="features-container">
            <div class="section-header">
                <h2 class="section-title">Everything You Need</h2>
                <p class="section-subtitle">Powerful features to help you discover, join, and manage events effortlessly</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🎫</div>
                    <h3 class="feature-title">Easy Ticket Booking</h3>
                    <p class="feature-description">Purchase tickets for paid events or join free events with just a few clicks. Secure payment processing with PayPal integration.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <h3 class="feature-title">Event Management</h3>
                    <p class="feature-description">Keep track of all your registered events. View upcoming events and past events you've attended, all in one place.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3 class="feature-title">Secure & Reliable</h3>
                    <p class="feature-description">Your data is safe with us. Secure authentication, encrypted payments, and reliable event management platform.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3 class="feature-title">Instant Updates</h3>
                    <p class="feature-description">Get real-time notifications and email confirmations for all your event registrations and ticket purchases.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3 class="feature-title">Smart Filtering</h3>
                    <p class="feature-description">Find the perfect events with advanced filtering by category, date, location, and price range.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3 class="feature-title">Mobile Friendly</h3>
                    <p class="feature-description">Access EventHub from any device. Our responsive design works seamlessly on desktop, tablet, and mobile.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="about-container">
            <div class="about-content">
                <h2 class="section-title">About EventHub</h2>
                <p class="about-text">
                    EventHub is a modern event management platform designed to bring people together through unforgettable experiences.
                    Whether you're looking for concerts, tech conferences, workshops, or social gatherings, we make it easy to discover
                    and join events that matter to you.
                </p>
                <p class="about-text">
                    Our mission is to simplify event discovery and registration, providing a seamless experience for both event organizers
                    and attendees. With secure payment processing, real-time updates, and intuitive event management tools, EventHub is
                    your one-stop solution for all your event needs.
                </p>
                <div class="about-stats">
                    <div class="about-stat">
                        <div class="about-stat-number">50K+</div>
                        <div class="about-stat-label">Active Users</div>
                    </div>
                    <div class="about-stat">
                        <div class="about-stat-number">10K+</div>
                        <div class="about-stat-label">Events Hosted</div>
                    </div>
                    <div class="about-stat">
                        <div class="about-stat-number">500+</div>
                        <div class="about-stat-label">Cities Covered</div>
                    </div>
                    <div class="about-stat">
                        <div class="about-stat-number">99.9%</div>
                        <div class="about-stat-label">Uptime</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-container">
            <h2 class="cta-title">Ready to Start Your Event Journey?</h2>
            <p class="cta-subtitle">Join thousands of users discovering amazing events every day</p>
            <a href="register.php" class="btn-cta">Create Free Account</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3 class="footer-brand">EventHub</h3>
                    <p class="footer-description">Your premier platform for discovering and managing amazing events.</p>
                </div>
                <div class="footer-col">
                    <h4 class="footer-title">Platform</h4>
                    <ul class="footer-links">
                        <li><a href="#features">Features</a></li>
                        <li><a href="login.php">Sign In</a></li>
                        <li><a href="register.php">Sign Up</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4 class="footer-title">Resources</h4>
                    <ul class="footer-links">
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4 class="footer-title">Legal</h4>
                    <ul class="footer-links">
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> EventHub. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html>