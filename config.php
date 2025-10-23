<?php
// --- Application Configuration ---

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database Credentials
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'animesea');
define('DB_USER', 'root');
define('DB_PASS', 'root'); // Your DB Password

// Site Information
define('SITE_NAME', 'AnimeSea');
define('BASE_URL', 'http://localhost/AnimeSea'); // Change this to your domain

// Consumet API Endpoint
define('CONSUMET_API_URL', 'https://consumet-api-f933.onrender.com');

// PDO Database Connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // On connection error, display a user-friendly message.
    // In a real production environment, you'd log this error instead of showing it.
    die("Error: Could not connect to the database. Please check your configuration or run the installer.");
}

// Helper function to check if a user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}
?>