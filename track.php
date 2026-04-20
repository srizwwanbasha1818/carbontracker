<?php
require_once 'config/db.php';
requireLogin();

$user_id = getCurrentUserId();
$message = '';
$error = '';

// Emission factors
$emissionFactors = [
    'car' => 0.21,
    'bus' => 0.08,
    'train' => 0.05,
    'flight' => 0.25,
    'electricity' => 0.45,
    'diet_meat' => 6.0,
    'diet_veg' => 2.0
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $activity_type = $_POST['activity_type'];
    $quantity = floatval($_POST['quantity']);
    $log_date = $_POST['date'] ?: date('Y-m-d');
    
    // Calculate emission
    $emission = 0;
    switch($activity_type) {
        case 'car': $emission = $quantity * $emissionFactors['car']; break;
        case 'bus': $emission = $quantity * $emissionFactors['bus']; break;
        case 'train': $emission = $quantity * $emissionFactors['train']; break;
        case 'flight': $emission = $quantity * $emissionFactors['flight']; break;
        case 'electricity': $emission = $quantity * $emissionFactors['electricity']; break;
        case 'diet': $emission = $quantity * ($quantity > 1 ? $emissionFactors['diet_veg'] : $emissionFactors['diet_meat']); break;
        default: $emission = 0;
    }
    
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO carbon_logs (user_id, activity_type, quantity, emission, log_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isdds", $user_id, $activity_type, $quantity, $emission, $log_date);
    
    if ($stmt->execute()) {
        $message = "Activity saved! Emission: " . number_format($emission, 2) . " kg CO₂e";
        $calculated_emission = $emission;
        $show_result = true;
    } else {
        $error = "Error saving activity";
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Activity - Carbon Tracker</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
            <li><a href="track.php" class="active">Track</a></li>
            <li><a href="reports.php">Reports</a></li>
        </ul>
        <div id="user-info">
            <span id="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
        <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <main class="form-container">
        <h1><i class="fas fa-plus-circle"></i> Log New Activity</h1>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" id="emission-form">
            <div class="form-group">
                <label for="activity-type">Activity Type <span>*</span></label>
                <select id="activity-type" name="activity_type" required>
                    <option value="">Select activity type</option>
                    <option value="car">🚗 Car (per km)</option>
                    <option value="bus">🚌 Bus (per km)</option>
                    <option value="train">🚆 Train (per km)</option>
                    <option value="flight">✈️ Flight (per km)</option>
                    <option value="electricity">💡 Electricity (per kWh)</option>
                    <option value="diet">🍽️ Diet (per meal)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="quantity">Quantity <span>*</span></label>
                <input type="number" id="quantity" name="quantity" step="any" placeholder="Enter amount" required>
                <small id="unit-label">kilometers (km)</small>
            </div>
            
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" value="<?php echo date('Y-m-d'); ?>">
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-save"></i> Save Activity
            </button>
        </form>

        <div class="quick-tips">
            <h4><i class="fas fa-info-circle"></i> Emission Factors</h4>
            <ul>
                <li>🚗 Car: 0.21 kg CO₂e per km</li>
                <li>🚌 Bus: 0.08 kg CO₂e per km</li>
                <li>🚆 Train: 0.05 kg CO₂e per km</li>
                <li>✈️ Flight: 0.25 kg CO₂e per km</li>
                <li>💡 Electricity: 0.45 kg CO₂e per kWh</li>
                <li>🍽️ Meat meal: 6 kg | 🥗 Veg meal: 2 kg</li>
            </ul>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Carbon Tracker — Track your impact, change the future. 🌍</p>
    </footer>

    <script src="js/app.js"></script>
</body>
</html>