<?php
require_once 'config/db.php';
requireLogin();

$user_id = getCurrentUserId();
$period = $_GET['period'] ?? 'week';
$reportData = [];

$conn = getConnection();

if ($period === 'week') {
    // Last 7 days
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $label = date('D, M j', strtotime($date));
        $stmt = $conn->prepare("SELECT COALESCE(SUM(emission), 0) as total FROM carbon_logs WHERE user_id = ? AND log_date = ?");
        $stmt->bind_param("is", $user_id, $date);
        $stmt->execute();
        $total = $stmt->get_result()->fetch_assoc()['total'];
        $reportData[] = ['label' => $label, 'total' => $total];
        $stmt->close();
    }
} elseif ($period === 'month') {
    // Last 30 days
    for ($i = 29; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $label = date('M j', strtotime($date));
        $stmt = $conn->prepare("SELECT COALESCE(SUM(emission), 0) as total FROM carbon_logs WHERE user_id = ? AND log_date = ?");
        $stmt->bind_param("is", $user_id, $date);
        $stmt->execute();
        $total = $stmt->get_result()->fetch_assoc()['total'];
        if ($i % 5 === 0 || $i === 0) {
            $reportData[] = ['label' => $label, 'total' => $total];
        } else {
            $reportData[] = ['label' => '', 'total' => $total];
        }
        $stmt->close();
    }
} elseif ($period === 'year') {
    // Last 12 months
    for ($i = 11; $i >= 0; $i--) {
        $month = date('m', strtotime("-$i months"));
        $year = date('Y', strtotime("-$i months"));
        $label = date('M Y', strtotime("-$i months"));
        $stmt = $conn->prepare("SELECT COALESCE(SUM(emission), 0) as total FROM carbon_logs WHERE user_id = ? AND MONTH(log_date) = ? AND YEAR(log_date) = ?");
        $stmt->bind_param("iii", $user_id, $month, $year);
        $stmt->execute();
        $total = $stmt->get_result()->fetch_assoc()['total'];
        $reportData[] = ['label' => $label, 'total' => $total];
        $stmt->close();
    }
}

$totalEmissions = array_sum(array_column($reportData, 'total'));
$avgEmission = count($reportData) > 0 ? $totalEmissions / count($reportData) : 0;
$trend = 'stable';
if (count($reportData) >= 2) {
    $first = $reportData[0]['total'];
    $last = $reportData[count($reportData) - 1]['total'];
    $trend = $last > $first ? 'increasing' : ($last < $first ? 'decreasing' : 'stable');
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Carbon Tracker</title>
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
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="track.php">Track</a></li>
            <li><a href="reports.php" class="active">Reports</a></li>
        </ul>
        <div id="user-info">
            <span id="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
        <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <main class="reports-container">
        <h1><i class="fas fa-file-alt"></i> Emission Reports</h1>
        
        <div class="report-controls">
            <select id="report-period" class="period-select">
                <option value="week" <?php echo $period === 'week' ? 'selected' : ''; ?>>Last 7 Days</option>
                <option value="month" <?php echo $period === 'month' ? 'selected' : ''; ?>>Last 30 Days</option>
                <option value="year" <?php echo $period === 'year' ? 'selected' : ''; ?>>Last 12 Months</option>
            </select>
            <button id="generate-report" class="btn btn-secondary">
                <i class="fas fa-chart-line"></i> Generate Report
            </button>
            <button id="download-report" class="btn btn-outline">
                <i class="fas fa-download"></i> Download CSV
            </button>
        </div>

        <div class="report-summary">
            <div class="summary-card">
                <i class="fas fa-chart-simple"></i>
                <h4>Total Emissions</h4>
                <p><?php echo number_format($totalEmissions, 1); ?> kg</p>
            </div>
            <div class="summary-card">
                <i class="fas fa-calendar-day"></i>
                <h4>Average</h4>
                <p><?php echo number_format($avgEmission, 1); ?> kg</p>
            </div>
            <div class="summary-card">
                <i class="fas fa-arrow-trend-<?php echo $trend === 'increasing' ? 'up' : ($trend === 'decreasing' ? 'down' : 'right'); ?>"></i>
                <h4>Trend</h4>
                <p class="trend-<?php echo $trend; ?>"><?php echo ucfirst($trend); ?></p>
            </div>
        </div>

        <div class="chart-container">
            <canvas id="reportChart"></canvas>
        </div>

        <div class="insights-box">
            <h3><i class="fas fa-lightbulb"></i> Insights</h3>
            <p>
                <?php if ($totalEmissions == 0): ?>
                    No data available for this period. Start tracking your activities!
                <?php elseif ($trend === 'decreasing'): ?>
                    Great job! Your emissions are decreasing. Total: <?php echo number_format($totalEmissions, 1); ?> kg CO₂e.
                <?php elseif ($trend === 'increasing'): ?>
                    Your emissions are increasing. Consider using more eco-friendly transportation. Total: <?php echo number_format($totalEmissions, 1); ?> kg CO₂e.
                <?php else: ?>
                    Your emissions are stable. Total: <?php echo number_format($totalEmissions, 1); ?> kg CO₂e.
                <?php endif; ?>
            </p>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Carbon Tracker — Track your impact, change the future. 🌍</p>
    </footer>

    <script>
        const reportLabels = <?php echo json_encode(array_column($reportData, 'label')); ?>;
        const reportValues = <?php echo json_encode(array_column($reportData, 'total')); ?>;
        
        document.getElementById('generate-report').addEventListener('click', () => {
            const period = document.getElementById('report-period').value;
            window.location.href = `reports.php?period=${period}`;
        });
        
        document.getElementById('download-report').addEventListener('click', () => {
            let csv = "Period,Emissions (kg CO₂e)\n";
            reportLabels.forEach((label, i) => {
                if (label) csv += `${label},${reportValues[i].toFixed(2)}\n`;
            });
            const blob = new Blob([csv], {type: 'text/csv'});
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `carbon_report_<?php echo $period; ?>_<?php echo date('Y-m-d'); ?>.csv`;
            a.click();
            URL.revokeObjectURL(url);
        });
    </script>
    <script src="js/app.js"></script>
    <script src="js/charts.js"></script>
</body>
</html>