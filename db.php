<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'battery_recycling_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Time zone setting
date_default_timezone_set('Asia/Kolkata'); // Change as per your timezone

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    // Create PDO connection
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        )
    );
} catch(PDOException $e) {
    // Display user-friendly error message
    die("Database Connection Failed! Please check your XAMPP server is running and database exists. Error: " . $e->getMessage());
}

// Helper Functions

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

/**
 * Redirect if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Redirect if not admin
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: dashboard.php');
        exit();
    }
}

/**
 * Get user data by ID
 * @param int $user_id
 * @return array|false
 */
function getUserById($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

/**
 * Get total recycling count for a user
 * @param int $user_id
 * @return int
 */
function getUserRecyclingCount($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM recycling_records WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch()['total'];
}

/**
 * Get total batteries recycled by a user
 * @param int $user_id
 * @return int
 */
function getUserTotalBatteries($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total FROM recycling_records WHERE user_id = ? AND status = 'completed'");
    $stmt->execute([$user_id]);
    return $stmt->fetch()['total'] ?? 0;
}

/**
 * Get recent recycling records for a user
 * @param int $user_id
 * @param int $limit
 * @return array
 */
function getUserRecentRecycling($user_id, $limit = 5) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT r.*, a.area_name, bt.type_name 
        FROM recycling_records r
        LEFT JOIN recycling_areas a ON r.area_id = a.id
        LEFT JOIN battery_types bt ON r.battery_type_id = bt.id
        WHERE r.user_id = ?
        ORDER BY r.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$user_id, $limit]);
    return $stmt->fetchAll();
}

/**
 * Get all recycling areas
 * @param string $status
 * @return array
 */
function getRecyclingAreas($status = 'active') {
    global $pdo;
    if ($status === 'all') {
        $stmt = $pdo->query("SELECT * FROM recycling_areas ORDER BY area_name");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM recycling_areas WHERE status = ? ORDER BY area_name");
        $stmt->execute([$status]);
    }
    return $stmt->fetchAll();
}

/**
 * Get all battery types
 * @return array
 */
function getBatteryTypes() {
    global $pdo;
    return $pdo->query("SELECT * FROM battery_types ORDER BY type_name")->fetchAll();
}

/**
 * Add recycling record
 * @param array $data
 * @return bool
 */
function addRecyclingRecord($data) {
    global $pdo;
    $stmt = $pdo->prepare("
        INSERT INTO recycling_records (user_id, area_id, battery_type_id, quantity, weight_kg, recycling_date, notes) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    return $stmt->execute([
        $data['user_id'],
        $data['area_id'],
        $data['battery_type_id'],
        $data['quantity'],
        $data['weight_kg'],
        $data['recycling_date'],
        $data['notes']
    ]);
}

/**
 * Update recycling record status
 * @param int $record_id
 * @param string $status
 * @return bool
 */
function updateRecyclingStatus($record_id, $status) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE recycling_records SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $record_id]);
}

/**
 * Get dashboard statistics
 * @return array
 */
function getDashboardStats() {
    global $pdo;
    
    $stats = [];
    
    // Total users
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE user_type = 'user'");
    $stats['total_users'] = $stmt->fetch()['total'];
    
    // Total recycling records
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM recycling_records");
    $stats['total_records'] = $stmt->fetch()['total'];
    
    // Total batteries recycled
    $stmt = $pdo->query("SELECT SUM(quantity) as total FROM recycling_records WHERE status = 'completed'");
    $stats['total_batteries'] = $stmt->fetch()['total'] ?? 0;
    
    // Total wastage
    $stmt = $pdo->query("SELECT SUM(wastage_kg) as total FROM wastage_tracking");
    $stats['total_wastage'] = $stmt->fetch()['total'] ?? 0;
    
    // Active recycling areas
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM recycling_areas WHERE status = 'active'");
    $stats['active_areas'] = $stmt->fetch()['total'];
    
    return $stats;
}

/**
 * Sanitize input data
 * @param string $data
 * @return string
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Generate CSRF token
 * @return string
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * @param string $token
 * @return bool
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Log user activity
 * @param string $action
 * @param string $details
 */
function logActivity($action, $details = '') {
    global $pdo;
    $user_id = $_SESSION['user_id'] ?? null;
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    $stmt = $pdo->prepare("
        INSERT INTO activity_logs (user_id, action, details, ip_address, user_agent) 
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$user_id, $action, $details, $ip_address, $user_agent]);
}

/**
 * Get environmental impact calculation
 * @param int $battery_count
 * @return array
 */
function getEnvironmentalImpact($battery_count) {
    return [
        'water_saved' => $battery_count * 1000, // liters of water saved
        'co2_reduced' => $battery_count * 2.5,  // kg of CO2 reduced
        'resources_saved' => $battery_count * 0.5 // kg of resources saved
    ];
}

// Create activity_logs table if not exists (run this once)
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS activity_logs (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            user_id INT(11),
            action VARCHAR(100),
            details TEXT,
            ip_address VARCHAR(45),
            user_agent TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )
    ");
} catch(PDOException $e) {
    // Table might already exist
}

// Test database connection on page load (optional)
// Uncomment for debugging
/*
try {
    $pdo->query("SELECT 1");
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
*/
?>