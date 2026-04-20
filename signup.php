<?php
require_once 'config/db.php';
requireLogin();

$user = getCurrentUser();
$user_id = getCurrentUserId();
$stats = getUserStats($user_id);

$conn = getConnection();
$currentMonth = date('m');
$currentYear = date('Y');

// Get weekly trend data
$weeklyData = [];
$weeklyLabels = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $weeklyLabels[] = date('D', strtotime($date));
    $stmt = $conn->prepare("SELECT COALESCE(SUM(emission), 0) as total FROM carbon_logs WHERE user_id = ? AND log_date = ?");
    $stmt->bind_param("is", $user_id, $date);
    $stmt->execute();
    $weeklyData[] = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();
}

// Get category data
$stmt = $conn->prepare("SELECT activity_type, COALESCE(SUM(emission), 0) as total FROM carbon_logs WHERE user_id = ? AND MONTH(log_date) = ? AND YEAR(log_date) = ? GROUP BY activity_type");
$stmt->bind_param("iii", $user_id, $currentMonth, $currentYear);
$stmt->execute();
$categoryData = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get recent activities
$stmt = $conn->prepare("SELECT * FROM carbon_logs WHERE user_id = ? ORDER BY log_date DESC LIMIT 5");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recentLogs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get goal progress
$stmt = $conn->prepare("SELECT target_amount FROM user_goals WHERE user_id = ? AND status = 'active' ORDER BY created_at DESC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$goal = $stmt->get_result()->fetch_assoc();
$goalProgress = 0;
if ($goal && $goal['target_amount'] > 0) {
    $goalProgress = min(100, ($stats['monthly_total'] / $goal['target_amount']) * 100);
}
$stmt->close();
$conn->close();

$dailyAvg = $stats['monthly_total'] / 30;
$offsetTrees = ceil($stats['monthly_total'] / 21);
?>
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
            <li><a href="index.php">Home</a></li>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="track.php">Track</a></li>
            <li><a href="reports.php">Reports</a></li>
        </ul>
        <div id="user-info">
            <span id="user-name"><?php echo htmlspecialchars($user['name']); ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
        <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <main class="dashboard-container">
        <div class="dashboard-header">
            <h1><i class="fas fa-chalkboard-user"></i> Your Carbon Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</p>
        </div>

        <div class="stats-cards">
            <div class="stat-card">
                <i class="fas fa-cloud"></i>
                <h3>Total Footprint</h3>
                <p><?php echo number_format($stats['monthly_total'], 1); ?></p>
                <span>kg CO₂e (This Month)</span>
            </div>
            <div class="stat-card">
                <i class="fas fa-chart-simple"></i>
                <h3>Daily Average</h3>
                <p><?php echo number_format($dailyAvg, 1); ?></p>
                <span>kg CO₂e / day</span>
            </div>
            <div class="stat-card">
                <i class="fas fa-tree"></i>
                <h3>Offset Needed</h3>
                <p><?php echo $offsetTrees; ?></p>
                <span>trees to plant</span>
            </div>
            <div class="stat-card">
                <i class="fas fa-flag-checkered"></i>
                <h3>Goal Progress</h3>
                <p><?php echo number_format($goalProgress, 0); ?>%</p>
                <span>toward reduction target</span>
            </div>
        </div>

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

        <div class="recent-activities">
            <h3>Recent Activities</h3>
            <ul>
                <?php if (empty($recentLogs)): ?>
                    <li>No activities logged yet. <a href="track.php">Track your first activity!</a></li>
                <?php else: ?>
                    <?php foreach ($recentLogs as $log): ?>
                        <li>
                            <strong><?php echo ucfirst($log['activity_type']); ?></strong>
                            : <?php echo $log['quantity']; ?> → <?php echo number_format($log['emission'], 1); ?> kg CO₂e
                            <small>(<?php echo $log['log_date']; ?>)</small>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Carbon Tracker — Track your impact, change the future. 🌍</p>
    </footer>

    <script>
        const categoryLabels = <?php echo json_encode(array_column($categoryData, 'activity_type')); ?>;
        const categoryValues = <?php echo json_encode(array_column($categoryData, 'total')); ?>;
        const weeklyLabels = <?php echo json_encode($weeklyLabels); ?>;
        const weeklyValues = <?php echo json_encode($weeklyData); ?>;
    </script>
    <script src="js/app.js"></script>
    <script src="js/charts.js"></script>
</body>
</html>