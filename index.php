
<?php
require_once 'includes/functions.php';
require_once 'config/db.php';

// Fetch latest published announcements
$announcements = [];

try {
    $stmt = $pdo->query("
        SELECT * FROM announcements
        ORDER BY created_at DESC
        LIMIT 3
    ");
    $announcements = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mattu University | Digital Campus Hub</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- NAVIGATION -->
<nav class="navbar">
    <div class="nav-container">

        <a href="index.php" class="nav-logo">
            <img src="assets/images/logo.png" alt="Mattu University Logo">
            <span>Digital Campus Hub</span>
        </a>

        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#announcements">Announcements</a>
            <a href="#services">Services</a>
            <a href="#about">About</a>

            <button id="theme-toggle" class="btn btn-outline">
                🌙 Theme
            </button>

            <a href="auth/login.php" class="btn btn-primary">
                Login
            </a>
        </div>

        <button class="mobile-menu-toggle" id="mobile-menu-toggle"
                aria-label="Open navigation menu" aria-expanded="false">
            ☰
        </button>

    </div>
</nav>

<!-- HERO SECTION -->
<section id="home" class="hero">

    <div class="hero-content reveal">

        <h1>
            Welcome to Mattu University's
            <br>
            Digital Campus Hub
        </h1>

        <p>
            A centralized digital platform connecting students,
            staff, and administration. Access campus announcements,
            discover services, and track your service requests
            in one convenient place.
        </p>

        <div>
            <a href="auth/login.php" class="btn btn-primary">
                Access Portal
            </a>

            <a href="#announcements" class="btn btn-outline">
                View Announcements
            </a>
        </div>

    </div>

</section>

<!-- ANNOUNCEMENTS SECTION -->
<section id="announcements" class="section">

    <h2 class="section-title reveal">
        Latest Announcements
    </h2>

    <p class="section-subtitle reveal">
        Stay informed with important campus news and updates.
    </p>

    <div class="grid-3">

        <?php if (!empty($announcements)): ?>

            <?php foreach ($announcements as $announcement): ?>

                <article class="card reveal">

                    <div class="card-icon">📢</div>

                    <h3>
                        <?= e($announcement['title'] ?? 'Announcement') ?>
                    </h3>

                    <p>
                        <?= e($announcement['content'] ?? '') ?>
                    </p>

                    <small>
                        <?= e($announcement['created_at'] ?? '') ?>
                    </small>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="card reveal">
                <div class="card-icon">📢</div>
                <h3>Welcome to Digital Campus Hub</h3>
                <p>
                    Important university announcements will appear here.
                </p>
            </div>

        <?php endif; ?>

    </div>

</section>

<!-- CAMPUS SERVICES -->
<section id="services" class="section">

    <h2 class="section-title reveal">
        Campus Services
    </h2>

    <p class="section-subtitle reveal">
        Digital services designed to make campus information
        and selected student services easier to access.
    </p>

    <div class="grid-3">

        <article class="card reveal stagger-1">
            <div class="card-icon">📄</div>
            <h3>Service Requests</h3>
            <p>
                Submit and track selected campus service requests
                online without repeatedly visiting offices.
            </p>
        </article>

        <article class="card reveal stagger-2">
            <div class="card-icon">📢</div>
            <h3>Announcements</h3>
            <p>
                Find important campus notices, updates,
                and information in one central location.
            </p>
        </article>

        <article class="card reveal stagger-3">
            <div class="card-icon">🏢</div>
            <h3>Office Directory</h3>
            <p>
                Find information about campus offices,
                their services, and available contact details.
            </p>
        </article>

    </div>

</section>

<!-- ABOUT SECTION -->
<section id="about" class="section"
         style="background: var(--bg-white);
                border-radius: var(--radius-lg);
                margin: 2rem auto;">

    <h2 class="section-title reveal">
        About Digital Campus Hub
    </h2>

    <p class="section-subtitle reveal">
        The Digital Campus Hub is designed to improve access
        to campus information and selected student services
        through a centralized, responsive web platform.
    </p>

    <h2 class="section-title reveal">
        How It Works
    </h2>

    <div class="grid-3" style="margin-top: 3rem;">

        <div class="reveal stagger-1" style="text-align: center;">
            <h3 style="color: var(--primary-green);
                       font-size: 3rem;">1</h3>

            <h4>Submit Request</h4>

            <p style="color: var(--text-muted);">
                Log in and submit a request for an available service.
            </p>
        </div>

        <div class="reveal stagger-2" style="text-align: center;">
            <h3 style="color: var(--primary-green);
                       font-size: 3rem;">2</h3>

            <h4>Track Progress</h4>

            <p style="color: var(--text-muted);">
                Monitor your request status through your dashboard.
            </p>
        </div>

        <div class="reveal stagger-3" style="text-align: center;">
            <h3 style="color: var(--primary-green);
                       font-size: 3rem;">3</h3>

            <h4>Receive Updates</h4>

            <p style="color: var(--text-muted);">
                Receive notifications when your request is updated.
            </p>
        </div>

    </div>

</section>

<!-- FOOTER -->
<footer>

    <div class="footer-content">

        <div>
            <h3 style="color: white; margin-bottom: 1rem;">
                Mattu University
            </h3>

            <p style="color: rgba(255,255,255,0.7);">
                Connecting the campus community through
                digital information and selected services.
            </p>
        </div>

        <div>
            <h4 style="color: white; margin-bottom: 1rem;">
                Quick Links
            </h4>

            <ul style="list-style: none;
                       color: rgba(255,255,255,0.7);">

                <li><a href="#home">Home</a></li>
                <li><a href="#announcements">Announcements</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="auth/login.php">Login</a></li>

            </ul>
        </div>

        <div>
            <h4 style="color: white; margin-bottom: 1rem;">
                Contact
            </h4>

            <p style="color: rgba(255,255,255,0.7);">
                Department of Computer Science<br>
                Mattu, Ethiopia
            </p>
        </div>

    </div>

    <div class="footer-bottom">
        &copy; 2026 Mattu University Digital Campus Hub.
        All Rights Reserved.
    </div>

</footer>

<script src="assets/js/script.js"></script>

</body>
</html>
