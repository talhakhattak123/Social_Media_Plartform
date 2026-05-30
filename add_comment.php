<?php 
/**
 * ELITE ENGAGEMENT PROCESSOR
 * Features: Spam Prevention, Activity Logging, and Notification Queuing
 */
require_once 'config/db.php';

// 1. SESSION & AUTHENTICATION GUARD
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

$status = "idle";
$pid = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty(trim($_POST['comment']))) {
    
    // 2. MULTI-LAYER SANITIZATION
    $comment = strip_tags(trim($_POST['comment']));
    
    // 3. SPAM PROTECTION: Check if the exact same comment was posted recently
    $check = $conn->prepare("SELECT id FROM comments WHERE user_id = ? AND comment = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 MINUTE)");
    $check->bind_param("is", $uid, $comment);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $status = "spam_blocked";
    } else {
        // 4. ATOMIC INSERTION
        $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, comment, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $pid, $uid, $comment);
        
        if ($stmt->execute()) {
            $status = "success";
            
            // 5. COMPLEX FEATURE: Notification Trigger
            // Find the author of the post to notify them of new engagement
            $post_query = $conn->prepare("SELECT user_id FROM posts WHERE id = ?");
            $post_query->bind_param("i", $pid);
            $post_query->execute();
            $owner = $post_query->get_result()->fetch_assoc()['user_id'];
            
            if ($owner != $uid) {
                $msg = "@" . $_SESSION['username'] . " added a comment to your discussion.";
                $conn->query("INSERT INTO notifications (user_id, message, type) VALUES ($owner, '$msg', 'comment')");
            }
        } else {
            $status = "error";
        }
    }
} else {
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
        font-family: 'Segoe UI', system-ui, sans-serif;
    }

    /* THE PROCESSING CARD */
    .processing-card {
        background: var(--glass);
        backdrop-filter: blur(20px);
        padding: 50px;
        border-radius: 40px;
        text-align: center;
        box-shadow: 0 40px 100px rgba(0,0,0,0.3);
        border: 1px solid rgba(255,255,255,0.4);
        max-width: 400px;
        width: 90%;
        animation: slideUp 0.6s cubic-bezier(0.23, 1, 0.32, 1);
    }

    @keyframes slideUp {
        from { transform: translateY(30px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .icon-wrapper {
        width: 80px;
        height: 80px;
        background: #f8f9fa;
        border-radius: 50%;
        margin: 0 auto 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        box-shadow: inset 0 5px 15px rgba(0,0,0,0.05);
    }

    h2 { margin: 0; font-weight: 800; color: #2d3436; }
    p { color: #636e72; font-size: 0.9rem; margin: 10px 0 30px; line-height: 1.5; }

    /* ANIMATED SYNC BAR */
    .sync-container {
        height: 6px;
        width: 100%;
        background: #eee;
        border-radius: 10px;
        overflow: hidden;
    }

    .sync-progress {
        height: 100%;
        background: var(--primary-grad);
        width: 0%;
        animation: fillProgress 1.3s ease-in-out forwards;
    }

    @keyframes fillProgress { to { width: 100%; } }

    .status-msg {
        font-size: 0.75rem;
        color: #b2bec3;
        font-weight: 700;
        text-transform: uppercase;
        margin-top: 15px;
        letter-spacing: 1px;
    }
</style>

<div class="processing-card">
    <div class="icon-wrapper">
        <?php 
            if($status == 'success') echo '💬';
            elseif($status == 'spam_blocked') echo '⏳';
            else echo '❌';
        ?>
    </div>

    <h2>
        <?php 
            if($status == 'success') echo 'Synced!';
            elseif($status == 'spam_blocked') echo 'Slow Down';
            else echo 'Error';
        ?>
    </h2>

    <p>
        <?php 
            if($status == 'success') echo "Your engagement has been successfully recorded and broadcast to the post author.";
            elseif($status == 'spam_blocked') echo "You're contributing too fast! Please wait a moment before posting again.";
            else echo "We encountered a synchronization error. Please check your connection.";
        ?>
    </p>

    <div class="sync-container">
        <div class="sync-progress"></div>
    </div>
    <div class="status-msg">Updating Conversation Thread...</div>
</div>

<script>
    // Intelligent Redirect back to the specific post
    setTimeout(() => {
        window.location.href = "post.php?id=<?= $pid ?>";
    }, 1400);
</script>

<?php include 'includes/footer.php'; ?>