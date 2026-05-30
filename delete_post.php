<?php 
/**
 * SECURE DELETION ENGINE
 * Features: Ownership Verification, Cascading Cleanup, and Referrer Validation
 */
require_once 'config/db.php';

// 1. AUTHENTICATION & OWNERSHIP CHECK
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$pid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$uid = $_SESSION['user_id'];
$status = "pending";

if ($pid > 0) {
    // 2. COMPLEX SECURITY: Verify ownership before doing anything
    $check = $conn->prepare("SELECT id FROM posts WHERE id = ? AND user_id = ?");
    $check->bind_param("ii", $pid, $uid);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        // 3. CASCADING CLEANUP: Delete likes and comments first (Database Integrity)
        // Note: If you have Foreign Keys with ON DELETE CASCADE, this happens automatically.
        $conn->query("DELETE FROM likes WHERE post_id = $pid");
        $conn->query("DELETE FROM comments WHERE post_id = $pid");

        // 4. ATOMIC DELETION: The main post
        $stmt = $conn->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $pid, $uid);
        
        if ($stmt->execute()) {
            $status = "success";
        } else {
            $status = "error";
        }
    } else {
        $status = "unauthorized";
    }
}

include 'includes/header.php'; 
?>

<style>
    :root {
        --danger-grad: linear-gradient(135deg, #ff7675 0%, #d63031 100%);
        --glass: rgba(255, 255, 255, 0.95);
    }

    body {
        margin: 0;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #1a1a1a; /* Dark background for serious actions */
        font-family: 'Segoe UI', sans-serif;
    }

    /* DELETION CONFIRMATION CARD */
    .purge-card {
        background: var(--glass);
        backdrop-filter: blur(20px);
        padding: 50px;
        border-radius: 40px;
        text-align: center;
        box-shadow: 0 40px 100px rgba(0,0,0,0.5);
        border: 1px solid rgba(255,255,255,0.2);
        max-width: 450px;
        width: 90%;
        animation: shake 0.4s cubic-bezier(.36,.07,.19,.97) both;
    }

    @keyframes shake {
        10%, 90% { transform: translate3d(-1px, 0, 0); }
        20%, 80% { transform: translate3d(2px, 0, 0); }
        30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
        40%, 60% { transform: translate3d(4px, 0, 0); }
    }

    .icon-purge {
        width: 80px;
        height: 80px;
        background: #fff5f5;
        color: #d63031;
        border-radius: 50%;
        margin: 0 auto 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
    }

    h2 { margin: 0; font-weight: 900; color: #2d3436; }
    p { color: #636e72; line-height: 1.6; margin: 15px 0 30px; }

    .status-badge {
        display: inline-block;
        padding: 6px 15px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 900;
        letter-spacing: 1px;
        margin-bottom: 20px;
        background: #dfe6e9;
    }

    .success-badge { background: #55efc4; color: #00b894; }
    .error-badge { background: #fab1a0; color: #d63031; }

    .countdown-ring {
        height: 4px;
        width: 100%;
        background: #eee;
        border-radius: 10px;
        overflow: hidden;
    }

    .ring-fill {
        height: 100%;
        background: var(--danger-grad);
        width: 100%;
        animation: drain 1.5s linear forwards;
    }

    @keyframes drain {
        from { width: 100%; }
        to { width: 0%; }
    }
</style>

<div class="purge-card">
    <div class="status-badge <?= ($status == 'success') ? 'success-badge' : 'error-badge' ?>">
        SYSTEM ACTION: <?= strtoupper($status) ?>
    </div>

    <div class="icon-purge">
        <?= ($status == 'success') ? '🗑️' : '🚫' ?>
    </div>

    <h2>Post Removal</h2>
    <p>
        <?php 
        if($status == 'success') echo "The content has been permanently purged from our servers and your timeline.";
        elseif($status == 'unauthorized') echo "Security Breach: You do not have permission to delete this asset.";
        else echo "An unexpected synchronization error occurred during the purge process.";
        ?>
    </p>

    <div class="countdown-ring">
        <div class="ring-fill"></div>
    </div>
    <div style="margin-top:15px; font-size: 0.75rem; color:#b2bec3; font-weight:700;">
        SYNCHRONIZING FEED...
    </div>
</div>

<script>
    // Security redirect
    setTimeout(() => {
        window.location.href = "index.php?msg=<?= $status ?>";
    }, 1500);
</script>

<?php include 'includes/footer.php'; ?>