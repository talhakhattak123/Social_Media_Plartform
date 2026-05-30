<?php 
/**
 * ADVANCED SOCIAL GRAPH ENGINE
 * Features: Atomic Relationship Toggling, Mutual Follow Detection, and Influence Tracking
 */
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

$target = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$me = $_SESSION['user_id'];
$status = "error";
$is_mutual = false;

// COMPLEX LOGIC: Prevent self-following and validate target
if ($target > 0 && $target !== $me) {
    
    // 1. Check current relationship status
    $stmt = $conn->prepare("SELECT id FROM followers WHERE follower_id = ? AND following_id = ?");
    $stmt->bind_param("ii", $me, $target);
    $stmt->execute();
    $rel = $stmt->get_result();

    if ($rel->num_rows > 0) {
        // ACTION: Unfollow
        $op = $conn->prepare("DELETE FROM followers WHERE follower_id = ? AND following_id = ?");
        $op->bind_param("ii", $me, $target);
        if($op->execute()) $status = "unfollowed";
    } else {
        // ACTION: Follow
        $op = $conn->prepare("INSERT INTO followers (follower_id, following_id, created_at) VALUES (?, ?, NOW())");
        $op->bind_param("ii", $me, $target);
        
        if($op->execute()) {
            $status = "followed";
            
            // 2. COMPLEX FEATURE: Mutual Follow Detection
            // Check if the person you just followed is already following you back
            $check_mutual = $conn->prepare("SELECT id FROM followers WHERE follower_id = ? AND following_id = ?");
            $check_mutual->bind_param("ii", $target, $me);
            $check_mutual->execute();
            if($check_mutual->get_result()->num_rows > 0) {
                $is_mutual = true;
            }

            // 3. FEATURE: Notification & Activity Log
            $msg = $is_mutual ? "You and @target are now mutuals!" : "User @{$_SESSION['username']} started following you.";
            $conn->query("INSERT INTO notifications (user_id, message, type) VALUES ($target, '$msg', 'follow')");
        }
    }
}

include 'includes/header.php'; 
?>

<style>
    :root {
        --bg-grad: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --glass: rgba(255, 255, 255, 0.95);
    }

    body {
        margin: 0;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--bg-grad);
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }

    /* THE CONNECTION CARD */
    .connection-card {
        background: var(--glass);
        backdrop-filter: blur(20px);
        padding: 50px;
        border-radius: 40px;
        text-align: center;
        box-shadow: 0 40px 100px rgba(0,0,0,0.3);
        border: 1px solid rgba(255,255,255,0.3);
        max-width: 450px;
        width: 90%;
        animation: slideUp 0.6s cubic-bezier(0.23, 1, 0.32, 1);
    }

    @keyframes slideUp {
        from { transform: translateY(50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .status-icon {
        width: 100px;
        height: 100px;
        background: #f8f9fa;
        border-radius: 50%;
        margin: 0 auto 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        box-shadow: inset 0 5px 15px rgba(0,0,0,0.05);
    }

    .mutual-badge {
        display: inline-block;
        background: #00b894;
        color: white;
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 900;
        letter-spacing: 1px;
        margin-bottom: 15px;
        animation: glow 2s infinite;
    }

    @keyframes glow {
        0% { box-shadow: 0 0 0 0 rgba(0, 184, 148, 0.4); }
        70% { box-shadow: 0 0 0 15px rgba(0, 184, 148, 0); }
        100% { box-shadow: 0 0 0 0 rgba(0, 184, 148, 0); }
    }

    h2 { margin: 0; font-weight: 800; color: #2d3436; }
    p { color: #636e72; line-height: 1.6; margin: 10px 0 30px; }

    .loader-bar {
        height: 4px;
        width: 100%;
        background: #eee;
        border-radius: 10px;
        overflow: hidden;
    }

    .loader-fill {
        height: 100%;
        background: var(--bg-grad);
        width: 0%;
        animation: fillProgress 1.2s ease-in-out forwards;
    }

    @keyframes fillProgress {
        to { width: 100%; }
    }
</style>

<div class="connection-card">
    <?php if($is_mutual): ?>
        <div class="mutual-badge">MUTUAL CONNECTION</div>
    <?php endif; ?>

    <div class="status-icon">
        <?= ($status == 'followed') ? '🤝' : '🍃' ?>
    </div>

    <h2><?= ucfirst($status) ?>!</h2>
    <p>
        <?php if($status == 'followed'): ?>
            Your network is expanding. We're updating your feed with fresh content from this user.
        <?php else: ?>
            Connection removed. Your feed will no longer show updates from this profile.
        <?php endif; ?>
    </p>

    <div class="loader-bar">
        <div class="loader-fill"></div>
    </div>
    <div style="margin-top:15px; font-size: 0.8rem; color:#b2bec3;">Returning to previous page...</div>
</div>

<script>
    // Intelligent Redirect
    setTimeout(() => {
        window.location.href = "<?= $_SERVER['HTTP_REFERER'] ?? 'users.php' ?>";
    }, 1200);
</script>

<?php include 'includes/footer.php'; ?>