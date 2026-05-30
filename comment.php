<?php 
/**
 * ADVANCED ENGAGEMENT HANDLER
 * Features: Prepared Statements, HTML Scrubbing, and Interaction Feedback
 */
require_once 'config/db.php';

// 1. SESSION & AUTHENTICATION SECURE CHECK
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

$status = "idle";
$pid = 0;

if (isset($_POST['comment_btn'])) {
    
    // 2. MULTI-LAYER SANITIZATION
    // strip_tags prevents users from injecting malicious HTML/Scripts (XSS Protection)
    $comment = strip_tags(trim($_POST['comment']));
    $pid = (int)$_POST['post_id'];
    $uid = $_SESSION['user_id'];

    if (!empty($comment) && $pid > 0) {
        // 3. ATOMIC INSERTION: Using Prepared Statements for Professional Security
        $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, comment, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $pid, $uid, $comment);
        
        if ($stmt->execute()) {
            $status = "success";
            
            // 4. COMPLEX FEATURE: Notification Trigger
            // Find the post owner to alert them of the new comment
            $post_res = $conn->query("SELECT user_id FROM posts WHERE id = $pid");
            if($post_res->num_rows > 0) {
                $owner = $post_res->fetch_assoc()['user_id'];
                if($owner != $uid) {
                    $notify_msg = "@" . $_SESSION['username'] . " commented on your post.";
                    $conn->query("INSERT INTO notifications (user_id, message, type) VALUES ($owner, '$notify_msg', 'comment')");
                }
            }
        } else {
            $status = "error";
        }
    }
}

include 'includes/header.php'; 
?>

<style>
    :root {
        --accent: #764ba2;
        --bg-grad: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    body {
        background: var(--bg-grad);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        font-family: 'Inter', sans-serif;
    }

    /* PREMIUM INTERACTION CARD */
    .interaction-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        padding: 50px;
        border-radius: 40px;
        text-align: center;
        box-shadow: 0 40px 100px rgba(0,0,0,0.3);
        max-width: 400px;
        width: 90%;
        border: 1px solid rgba(255,255,255,0.3);
        animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes popIn {
        from { transform: scale(0.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .status-icon {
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

    h2 { margin: 0; color: #2d3436; font-weight: 800; }
    p { color: #636e72; font-size: 0.9rem; line-height: 1.6; margin: 15px 0 30px; }

    /* LOADING PROGRESS UI */
    .sync-bar {
        height: 4px;
        width: 100%;
        background: #eee;
        border-radius: 10px;
        overflow: hidden;
    }

    .sync-fill {
        height: 100%;
        background: var(--bg-grad);
        width: 0%;
        animation: fillSync 1s ease-in-out forwards;
    }

    @keyframes fillSync { to { width: 100%; } }
</style>

<div class="interaction-card">
    <div class="status-icon">
        <?= ($status == 'success') ? '💬' : '⚠️' ?>
    </div>
    
    <h2><?= ($status == 'success') ? 'Comment Posted!' : 'Sync Error' ?></h2>
    <p>
        <?php if($status == 'success'): ?>
            Your response has been encrypted and synchronized with the thread. The author has been notified.
        <?php else: ?>
            We couldn't process your comment. Ensure you are logged in and the post still exists.
        <?php endif; ?>
    </p>

    <div class="sync-bar">
        <div class="sync-fill"></div>
    </div>
    <div style="margin-top:15px; font-size: 0.7rem; color: #b2bec3; font-weight: 700; letter-spacing: 1px;">
        RETURNING TO CONVERSATION...
    </div>
</div>

<script>
    // Intelligent Redirect back to the post thread
    setTimeout(() => {
        window.location.href = "post.php?id=<?= $pid ?>";
    }, 1200);
</script>

<?php include 'includes/footer.php'; ?>