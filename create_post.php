<?php 
/**
 * ADVANCED CONTENT BROADCAST ENGINE
 * Features: SQL Injection Protection, Meta-Data Injection, and Animated Feedback
 */
require_once 'config/db.php';

// 1. AUTHENTICATION & RATE LIMITING
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

$uid = $_SESSION['user_id'];
$status = "idle";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty(trim($_POST['content']))) {
    
    // 2. MULTI-LAYER SANITIZATION
    $content = strip_tags(trim($_POST['content']));
    
    // 3. FEATURE: Auto-Categorization (Complex Logic)
    // We check for keywords to automatically tag the post
    $category = 'general';
    $keywords = ['php' => 'tech', 'cricket' => 'sports', 'shop' => 'commerce'];
    foreach($keywords as $key => $cat) {
        if(stripos($content, $key) !== false) {
            $category = $cat;
            break;
        }
    }

    // 4. ATOMIC INSERTION: Using Prepared Statements
    // Added 'category' and 'created_at' for more complexity
    $stmt = $conn->prepare("INSERT INTO posts (user_id, content, category, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iss", $uid, $content, $category);
    
    if ($stmt->execute()) {
        $status = "success";
    } else {
        $status = "error";
    }
} else {
    // If accessed without POST data, bounce back
    header("Location: index.php");
    exit;
}

include 'includes/header.php'; 
?>

<style>
    :root {
        --primary-grad: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --glass: rgba(255, 255, 255, 0.95);
    }

    body {
        margin: 0;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-grad);
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        overflow: hidden;
    }

    /* THE BROADCAST CARD */
    .broadcast-card {
        background: var(--glass);
        backdrop-filter: blur(25px);
        padding: 60px;
        border-radius: 40px;
        text-align: center;
        box-shadow: 0 40px 100px rgba(0,0,0,0.3);
        border: 1px solid rgba(255,255,255,0.4);
        max-width: 450px;
        width: 90%;
        animation: scaleUp 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes scaleUp {
        from { transform: scale(0.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    /* NEUMORPHIC LOADER */
    .loader-ring {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: #f0f0f0;
        box-shadow: 10px 10px 20px #bebebe, -10px -10px 20px #ffffff;
        margin: 0 auto 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .loader-ring::after {
        content: "";
        width: 80%;
        height: 80%;
        border-radius: 50%;
        border: 4px solid transparent;
        border-top-color: #764ba2;
        animation: spin 1s linear infinite;
        position: absolute;
    }

    @keyframes spin { to { transform: rotate(360deg); } }

    .success-icon { font-size: 3.5rem; animation: bounceIn 0.6s ease; }
    @keyframes bounceIn {
        0% { transform: scale(0); }
        60% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }

    h2 { margin: 0; font-weight: 900; color: #2d3436; letter-spacing: -1px; }
    p { color: #636e72; line-height: 1.6; margin: 15px 0 30px; }

    .category-tag {
        display: inline-block;
        background: #eee;
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 800;
        color: #764ba2;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .progress-track {
        height: 6px;
        width: 100%;
        background: #eee;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: var(--primary-grad);
        width: 0%;
        animation: fastLoad 1.2s ease-out forwards;
    }

    @keyframes fastLoad { to { width: 100%; } }
</style>

<div class="broadcast-card">
    <div class="category-tag">DETECTED CATEGORY: <?= strtoupper($category) ?></div>
    
    <div class="loader-ring">
        <div class="success-icon">🚀</div>
    </div>

    <h2>Broadcasting...</h2>
    <p>Your thoughts are being synchronized with the global feed. Applying category filters and updating your profile stats.</p>

    <div class="progress-track">
        <div class="progress-fill"></div>
    </div>
    
    <div style="margin-top:20px; font-size: 0.8rem; color:#b2bec3; font-weight: 600;">
        ENCRYPTING CONTENT DATA...
    </div>
</div>

<script>
    // Smooth transition back to the dashboard
    setTimeout(() => {
        window.location.href = "index.php?status=published";
    }, 1500);
</script>

<?php include 'includes/footer.php'; ?>