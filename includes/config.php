<?php
// 1. Database Credentials
$db_host = "localhost";
$db_user = "root";      // Default XAMPP user
$db_pass = "";          // Default XAMPP password is empty
$db_name = "task1"; // Replace with your actual database name

// 2. Establish Connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. Start Session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 4. Security Helper: Prevents Cross-Site Scripting (XSS)
// This is the "e()" function used in your index.php
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// 5. Authentication Guard
function protect_page() {
    if (!isset($_SESSION['user_id'])) {
        // Redirect to login if user isn't logged in
        header("Location: login.php");
        exit();
    }
}
?>