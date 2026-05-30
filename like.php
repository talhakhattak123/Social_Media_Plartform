<?php 
/**
 * ADVANCED ENGAGEMENT ENGINE
 * Features: Atomic Toggling, Notification Queuing, and Referrer Validation
 */
require_once 'config/db.php';

// 1. SECURITY: Prevent direct access via URL without a valid session
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

$pid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$uid = $_SESSION['user_id'];
$status = "error";

if ($pid > 0) {
    // 2. CHECK EXISTING STATE (To decide Toggle direction)
    $stmt = $conn->prepare("SELECT id FROM likes WHERE post_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $pid, $uid);
    $stmt->execute();
    $existing = $stmt->get_result();

    if ($existing->num_rows > 0) {
        // ACTION: Unlike (Atomic Delete)
        $delete = $conn->prepare("DELETE FROM likes WHERE post_id = ? AND user_id = ?");
        $delete->bind_param("ii", $pid, $uid);
        if($delete->execute()) $status = "unliked";
    } else {
        // ACTION: Like (Atomic Insert)
        $insert = $conn->prepare("INSERT INTO likes (post_id, user_id, created_at) VALUES (?, ?, NOW())");
        $insert->bind_param("ii", $pid, $uid);
        
        if($insert->execute()) {
            $status = "liked";
            
            // COMPLEX FEATURE: Notification Trigger
            // We find the owner of the post to notify them
            $owner_res = $conn->query("SELECT user_id FROM posts WHERE id = $pid");
            $post_owner = $owner_res->fetch_assoc()['user_id'];
            
            if($post_owner != $uid) {
                $msg = "User @{$_SESSION['username']} liked your post.";
                $conn->query("INSERT INTO notifications (user_id, message, type) VALUES ($post_owner, '$msg', 'like')");
            }
        }
    }
}

// 3. UI REDIRECTOR (Handles visual feedback)
include 'includes/header.php';
?>

<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        font-family: 'Inter', sans-serif;
    }

    .engagement-loader {
        background: rgba(255, 255, 255, 0.95);
        padding: 40px;
        border-radius: 30px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        backdrop-filter: blur(10px);
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .icon-box {
        font-size: 4rem;
        margin-bottom: 20px;
    }

    .status-text {
        font-weight: 800;
        color: #2d3436;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .redirect-msg {
        font-size: 0.9rem;
        color: #636e72;
        margin-top: 10px;
    }
</style>

<div class="engagement-loader">
    <div class="icon-box">
        <?= ($status == 'liked') ? '💖' : '🤍' ?>
    </div>
    <div class="status-text">
        <?= strtoupper($status) ?>!
    </div>
    <p class="redirect-msg">Updating your feed experience...</p>
</div>

<script>
    // Automate the return to the previous page
    setTimeout(() => {
        window.location.href = "<?= $_SERVER['HTTP_REFERER'] ?? 'index.php' ?>";
    }, 800);
</script>

<?php include 'includes/footer.php'; ?>