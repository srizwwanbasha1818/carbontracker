<?php require_once 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carbon Tracker | Track Your Carbon Footprint</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-leaf"></i>
            <span>CarbonTracker</span>
        </div>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Home</a></li>
            <?php if (isLoggedIn()): ?>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="track.php">Track</a></li>
                <li><a href="reports.php">Reports</a></li>
            <?php endif; ?>
        </ul>
        <?php if (isLoggedIn()): ?>
            <div id="user-info">
                <span id="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        <?php else: ?>
            <div id="auth-links">
                <a href="login.php" class="btn-login">Login</a>
                <a href="signup.php" class="btn-signup">Sign Up</a>
            </div>
        <?php endif; ?>
        <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h1>Track, Reduce, <span class="highlight">Offset</span></h1>
                <p>Your personal carbon footprint tracker. Take action against climate change by monitoring and reducing your daily emissions.</p>
                <div class="hero-buttons">
                    <a href="<?php echo isLoggedIn() ? 'track.php' : 'signup.php'; ?>" class="btn btn-primary">Get Started <i class="fas fa-arrow-right"></i></a>
                    <a href="#features" class="btn btn-outline">Learn More</a>
                </div>
            </div>
            <div class="hero-image">
                <i class="fas fa-globe-asia fa-6x"></i>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="features">
            <h2>How It Works</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <i class="fas fa-pencil-alt fa-3x"></i>
                    <h3>Track Activities</h3>
                    <p>Log your daily transportation, energy use, and diet choices easily.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-chart-line fa-3x"></i>
                    <h3>Visualize Impact</h3>
                    <p>Get detailed charts and insights about your carbon footprint.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-bullseye fa-3x"></i>
                    <h3>Set Goals</h3>
                    <p>Create reduction targets and track your progress over time.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-trophy fa-3x"></i>
                    <h3>Compete</h3>
                    <p>Compare your progress and earn eco-friendly badges.</p>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats-section">
            <div class="stats-container">
                <div class="stat-box">
                    <i class="fas fa-users fa-2x"></i>
                    <h3>1,000+</h3>
                    <p>Active Users</p>
                </div>
                <div class="stat-box">
                    <i class="fas fa-tree fa-2x"></i>
                    <h3>5,000+</h3>
                    <p>Trees Saved</p>
                </div>
                <div class="stat-box">
                    <i class="fas fa-cloud fa-2x"></i>
                    <h3>10,000 kg</h3>
                    <p>CO₂ Reduced</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Carbon Tracker — Track your impact, change the future. 🌍</p>
    </footer>

    <script src="js/app.js"></script>
</body>
</html>