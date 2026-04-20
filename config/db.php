<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'carbon_tracker');

// Create connection function
function getConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        // Check connection
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        // Set charset
        $conn->set_charset("utf8mb4");
        
        return $conn;
    } catch (Exception $e) {
        die("Database Connection Error: " . $e->getMessage());
    }
}

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Require login for protected pages
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Get current user ID
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Get current user data
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT id, name, email, created_at FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    
    return $user;
}

// Get user stats
function getUserStats($user_id) {
    $conn = getConnection();
    $currentMonth = date('m');
    $currentYear = date('Y');
    
    // Monthly total
    $stmt = $conn->prepare("SELECT COALESCE(SUM(emission), 0) as total FROM carbon_logs WHERE user_id = ? AND MONTH(log_date) = ? AND YEAR(log_date) = ?");
    $stmt->bind_param("iii", $user_id, $currentMonth, $currentYear);
    $stmt->execute();
    $monthlyTotal = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();
    
    // Total all time
    $stmt = $conn->prepare("SELECT COALESCE(SUM(emission), 0) as total FROM carbon_logs WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $allTimeTotal = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();
    
    $conn->close();
    
    return [
        'monthly_total' => $monthlyTotal,
        'all_time_total' => $allTimeTotal
    ];
}
?>