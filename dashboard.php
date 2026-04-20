<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Carbon Tracker</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-leaf"></i>
            <span>CarbonTracker</span>
        </div>
        <ul class="nav-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="dashboard.html" class="active">Dashboard</a></li>
            <li><a href="track.html">Track</a></li>
            <li><a href="reports.html">Reports</a></li>
        </ul>
        <div id="user-info">
            <span id="user-name"></span>
            <button id="logout-btn" class="logout-btn">Logout</button>
        </div>
        <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <main class="dashboard-container">
        <div class="dashboard-header">
            <h1><i class="fas fa-chalkboard-user"></i> Your Carbon Dashboard</h1>
            <p id="welcome-message">Welcome back! Here's your carbon footprint summary</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <i class="fas fa-cloud"></i>
                <h3>Total Footprint</h3>
                <p id="total-emissions">0</p>
                <span>kg CO₂e (This Month)</span>
            </div>
            <div class="stat-card">
                <i class="fas fa-chart-simple"></i>
                <h3>Daily Average</h3>
                <p id="daily-avg">0</p>
                <span>kg CO₂e / day</span>
            </div>
            <div class="stat-card">
                <i class="fas fa-tree"></i>
                <h3>Offset Needed</h3>
                <p id="offset-needed">0</p>
                <span>trees to plant</span>
            </div>
            <div class="stat-card">
                <i class="fas fa-flag-checkered"></i>
                <h3>Goal Progress</h3>
                <p id="goal-progress">0%</p>
                <span>toward reduction target</span>
            </div>
        </div>

        <!-- Charts -->
        <div class="chart-row">
            <div class="chart-card">
                <h3>Emissions by Category</h3>
                <canvas id="categoryChart"></canvas>
            </div>
            <div class="chart-card">
                <h3>Weekly Trend</h3>
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="recent-activities">
            <h3>Recent Activities</h3>
            <ul id="recent-list">
                <li>No activities logged yet. <a href="track.html">Track your first activity!</a></li>
            </ul>
        </div>

        <!-- Tips Section -->
        <div class="tips-section">
            <h3><i class="fas fa-lightbulb"></i> Eco Tips</h3>
            <div class="tips-grid">
                <div class="tip-card">
                    <i class="fas fa-bicycle"></i>
                    <p>Use bike for short distances</p>
                </div>
                <div class="tip-card">
                    <i class="fas fa-plug"></i>
                    <p>Unplug unused electronics</p>
                </div>
                <div class="tip-card">
                    <i class="fas fa-apple-alt"></i>
                    <p>Eat more plant-based meals</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Carbon Tracker — Track your impact, change the future. 🌍</p>
    </footer>

    <script src="js/auth.js"></script>
    <script src="js/calculator.js"></script>
    <script src="js/app.js"></script>
    <script>
        // Initialize dashboard when page loads
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof initDashboard === 'function') {
                initDashboard();
            }
        });
    </script>
</body>
</html>