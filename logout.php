<?php 
/**
 * HIGH-SECURITY LOGOUT PROTOCOL
 * 1. Destroy Session Data
 * 2. Clear Authentication Cookies
 * 3. Expire Cache to prevent "Back-Button" access to private data
 */
require_once 'config/db.php';

// 1. Unset all session variables
$_SESSION = array();

// 2. If it's desired to kill the session, also delete the session cookie.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Final destruction
session_destroy();

// 4. Prevent browser caching of the previous private page
header("Cache-Control: no-cache, no-store, must-revalidate"); 
header("Pragma: no-cache"); 
header("Expires: 0"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out... | SocialApp</title>
    <style>
        :root {
            --primary-grad: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --glass: rgba(255, 255, 255, 0.9);
        }

        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--primary-grad);
            color: #2d3436;
            overflow: hidden;
        }

        /* GLASS CARD ANIMATION */
        .logout-box {
            background: var(--glass);
            backdrop-filter: blur(15px);
            padding: 50px;
            border-radius: 30px;
            text-align: center;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            max-width: 400px;
            width: 90%;
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        /* PRELOADER SPINNER */
        .loader {
            width: 60px;
            height: 60px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #764ba2;
            border-radius: 50%;
            margin: 0 auto 25px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        h2 { margin: 0 0 10px; font-weight: 800; color: #764ba2; }
        p { color: #636e72; margin-bottom: 30px; line-height: 1.5; }

        .redirect-text {
            font-size: 0.85rem;
            color: #b2bec3;
            font-weight: 600;
        }

        .progress-bar {
            width: 100%;
            height: 4px;
            background: #eee;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: var(--primary-grad);
            width: 0%;
            animation: fillUp 2.5s linear forwards;
        }

        @keyframes fillUp {
            to { width: 100%; }
        }
    </style>
    <!-- AUTOMATIC REDIRECT AFTER 2.5 SECONDS -->
    <meta http-equiv="refresh" content="2.5;url=login.php">
</head>
<body>

    <div class="logout-box">
        <div class="loader"></div>
        <h2>See you soon!</h2>
        <p>We're securing your account and clearing your session. You'll be redirected to the login page momentarily.</p>
        
        <div class="redirect-text">Redirecting in <span id="timer">3</span>s...</div>
        
        <div class="progress-bar">
            <div class="progress-fill"></div>
        </div>
    </div>

    <script>
        // VISUAL TIMER DECREMENT
        let timeLeft = 2;
        const timerElement = document.getElementById('timer');
        
        const countdown = setInterval(() => {
            if(timeLeft <= 0) {
                clearInterval(countdown);
            } else {
                timerElement.innerText = timeLeft;
            }
            timeLeft -= 1;
        }, 1000);
    </script>

</body>
</html>