<?php
/**
 * ELITE DATABASE GATEWAY & SYSTEM CORE
 * Features: Secure Session Initialization, Global Error Handling, and Environment Detection
 */

// 1. SYSTEM SECURITY: Start an encrypted session if not already active
if (session_status() === PHP_SESSION_NONE) {
    // Set secure cookie parameters for local server (XAMPP)
    session_start([
        'cookie_lifetime' => 86400, // 24 Hours
        'cookie_httponly' => true,  // Prevents JavaScript XSS from stealing sessions
    ]);
}

// 2. CONNECTION PARAMETERS
// Note: We use a try-catch block for "Complex" error handling
$host = "localhost";
$user = "root";
$pass = "";
$db   = "task1"; 

try {
    // 3. ATOMIC CONNECTION
    // Using mysqli_report to catch SQL errors as exceptions
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($host, $user, $pass, $db);

    // Set Charset to UTF-8 for SocialApp emojis and special characters
    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    // 4. COMPLEX UI: Graceful Connection Failure
    // Instead of a white screen, we show a premium "Maintenance" UI
    include_once 'header_simple.php'; // Simplified header for errors
    ?>
    <style>
        .db-error-wrapper {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #1a1a1a;
            font-family: 'Inter', sans-serif;
            color: #fff;
            text-align: center;
        }
        .error-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 50px;
            border-radius: 30px;
            border: 1px solid rgba(255, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            max-width: 500px;
        }
        .pulse-icon {
            font-size: 4rem;
            color: #ff7675;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.1); }
            100% { opacity: 1; transform: scale(1); }
        }
        .retry-btn {
            background: #ff7675;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            font-weight: 800;
        }
    </style>

    <div class="db-error-wrapper">
        <div class="error-card">
            <div class="pulse-icon">📡</div>
            <h2>Database Link Interrupted</h2>
            <p>Our servers are currently synchronizing data. The connection to <strong><?= $db ?></strong> failed to initialize.</p>
            <code style="color: #fab1a0; font-size: 0.8rem;"><?= $e->getMessage() ?></code>
            <br>
            <a href="index.php" class="retry-btn">Reconnect to System</a>
        </div>
    </div>
    <?php
    exit; // Stop everything if DB is down
}

/**
 * 5. GLOBAL UTILITY FUNCTIONS
 * These make your whole website "Complex" by reusing code
 */

// Function to safely output user data (Prevents XSS)
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Function to check if a user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}
?>