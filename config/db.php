<?php
/**
 * SOCIALAPP KERNEL & DATABASE INTERFACE
 * Features: Absolute Path Mapping, Session Hardening, and Global Sanitization
 */

// 1. SECURITY: Initialize Session with Hardened Settings
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 86400, // 24 Hours
        'cookie_httponly' => true,  // Prevents JavaScript XSS from stealing sessions
        'use_strict_mode' => true
    ]);
}

// 2. GLOBAL SYSTEM CONSTANTS
define('APP_NAME', 'SocialApp');
define('BASE_URL', 'http://localhost/socialapp/');
date_default_timezone_set('Asia/Karachi'); 

// 3. DATABASE CONFIGURATION
$db_config = [
    'host' => 'localhost',
    'user' => 'root',
    'pass' => '',
    'name' => 'socialapp'
];

try {
    // Enable exception reporting for MySQL
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    
    $conn = new mysqli($db_config['host'], $db_config['user'], $db_config['pass'], $db_config['name']);
    
    // Set charset to support Emojis in SocialApp posts
    $conn->set_charset("utf8mb4");

} catch (Exception $e) {
    // 4. ATTRACTIVE MAINTENANCE UI: Triggered if DB fails
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <title>System Handshake Failed</title>
        <style>
            body { 
                background: #0f0c29; 
                color: #fff; 
                font-family: 'Segoe UI', sans-serif; 
                display: flex; 
                align-items: center; 
                justify-content: center; 
                height: 100vh; 
                margin: 0; 
                overflow: hidden;
            }
            .error-card { 
                background: rgba(255,255,255,0.05); 
                padding: 50px; 
                border-radius: 40px; 
                text-align: center; 
                border: 1px solid #764ba2; 
                backdrop-filter: blur(15px); 
                max-width: 450px; 
                box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            }
            .pulse { 
                font-size: 60px; 
                animation: pulse 2s infinite; 
                margin-bottom: 20px; 
            }
            @keyframes pulse { 
                0% { transform: scale(1); opacity: 1; } 
                50% { transform: scale(1.1); opacity: 0.7; } 
                100% { transform: scale(1); opacity: 1; } 
            }
            h2 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin: 0; font-weight: 800; }
            p { color: #8e9eab; line-height: 1.6; margin-top: 15px; }
            .tech-code { 
                background: #000; 
                padding: 10px; 
                border-radius: 12px; 
                font-family: 'Courier New', monospace; 
                font-size: 11px; 
                color: #ff7675; 
                margin-top: 25px; 
                display: block;
                border: 1px solid rgba(255,118,117,0.3);
            }
        </style>
    </head>
    <body>
        <div class="error-card">
            <div class="pulse">📡</div>
            <h2>Link Interrupted</h2>
            <p>The SocialApp kernel cannot establish a handshake with the database. Please ensure your local XAMPP MySQL service is active.</p>
            <span class="tech-code">ERR_CONNECTION_REFUSED: <?= $e->getMessage() ?></span>
        </div>
    </body>
    </html>
    <?php
    exit;
}

/**
 * 5. GLOBAL UTILITY FUNCTIONS
 * These make your whole website complex and easy to manage
 */

// XSS Protection: Use this for every echo/output
function e($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Global Auth Check: Use at the top of protected pages
function protect_page() {
    if(!isset($_SESSION['user_id'])) {
        header("Location: login.php?error=unauthorized");
        exit;
    }
}
?>