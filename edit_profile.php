<?php 
require_once 'config/db.php';

// Ensure user is authenticated
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$uid = $_SESSION['user_id'];

// COMPLEX QUERY: Fetch user with account age and activity stats
$user = $conn->query("SELECT *, DATEDIFF(NOW(), created_at) as account_days 
                     FROM users WHERE id = $uid")->fetch_assoc();

$msg = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    // MULTI-LAYER SANITIZATION
    $new_bio = $conn->real_escape_string(strip_tags(trim($_POST['bio'])));
    
    // PREPARED STATEMENT: Professional security standard
    $stmt = $conn->prepare("UPDATE users SET bio = ? WHERE id = ?");
    $stmt->bind_param("si", $new_bio, $uid);
    
    if($stmt->execute()){
        $msg = "Identity successfully updated.";
        // Refresh local variable for the form
        $user['bio'] = $new_bio;
    } else {
        $msg = "Error updating records: " . $conn->error;
    }
}

include 'includes/header.php'; 
?>

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --accent-purple: #764ba2;
        --soft-gray: #f8f9fa;
    }

    .settings-container {
        max-width: 1000px;
        margin: 40px auto;
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 30px;
        padding: 0 20px;
    }

    /* SIDE NAVIGATION */
    .settings-nav {
        background: var(--glass-bg);
        border-radius: 25px;
        padding: 30px 20px;
        height: fit-content;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid #eee;
    }

    .nav-item {
        display: block;
        padding: 15px 20px;
        color: #636e72;
        text-decoration: none;
        font-weight: 700;
        border-radius: 12px;
        margin-bottom: 10px;
        transition: 0.3s;
    }

    .nav-item.active {
        background: var(--accent-purple);
        color: white;
        box-shadow: 0 8px 15px rgba(118, 75, 162, 0.2);
    }

    /* MAIN SETTINGS CARD */
    .settings-card {
        background: white;
        border-radius: 30px;
        padding: 45px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.08);
        border: 1px solid #f1f2f6;
    }

    .settings-card h2 { margin: 0 0 10px; font-size: 1.8rem; color: #2d3436; }
    .settings-card p.subtitle { color: #b2bec3; margin-bottom: 35px; font-size: 0.95rem; }

    .form-group { margin-bottom: 25px; }
    .form-group label {
        display: block;
        font-weight: 800;
        font-size: 0.8rem;
        text-transform: uppercase;
        color: var(--accent-purple);
        margin-bottom: 10px;
        letter-spacing: 1px;
    }

    textarea {
        width: 100%;
        min-height: 120px;
        padding: 20px;
        border-radius: 18px;
        border: 2px solid #eee;
        background: var(--soft-gray);
        font-size: 1rem;
        font-family: inherit;
        resize: vertical;
        transition: 0.3s;
    }

    textarea:focus {
        border-color: var(--accent-purple);
        background: #fff;
        outline: none;
    }

    .info-strip {
        background: #eef2ff;
        padding: 15px 20px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
        color: #4834d4;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .btn-save {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px 40px;
        border: none;
        border-radius: 50px;
        font-weight: 800;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 10px 20px rgba(118, 75, 162, 0.2);
    }

    .btn-save:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(118, 75, 162, 0.3); }

    .toast {
        background: #00b894;
        color: white;
        padding: 15px 25px;
        border-radius: 12px;
        margin-bottom: 25px;
        font-weight: 600;
        animation: fadeIn 0.5s ease;
    }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="settings-container">
    <!-- ASIDE NAVIGATION -->
    <aside class="settings-nav">
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="width: 70px; height: 70px; background: var(--accent-purple); border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; font-weight: 900;">
                <?= strtoupper($user['username'][0]) ?>
            </div>
            <div style="font-weight: 800; color: #2d3436;">@<?= htmlspecialchars($user['username']) ?></div>
        </div>
        <a href="#" class="nav-item active">Public Profile</a>
        <a href="#" class="nav-item">Account Security</a>
        <a href="#" class="nav-item">Email Preferences</a>
        <a href="logout.php" class="nav-item" style="color: #ff7675;">Secure Logout</a>
    </aside>

    <!-- MAIN FORM -->
    <main class="settings-card">
        <h2>Edit Identity</h2>
        <p class="subtitle">Update your personal information and how others see you.</p>

        <?php if($msg): ?>
            <div class="toast"><?= $msg ?></div>
        <?php endif; ?>

        <div class="info-strip">
            <span>🛡️</span> 
            Account protected since <?= date('M Y', strtotime($user['created_at'])) ?> (<?= $user['account_days'] ?> days active)
        </div>

        <form method="POST">
            <div class="form-group">
                <label>User Handle</label>
                <input type="text" value="@<?= htmlspecialchars($user['username']) ?>" disabled 
                       style="width:100%; padding: 15px 20px; border-radius:12px; border: 2px solid #eee; background: #f1f2f5; color:#b2bec3; font-weight:700;">
                <small style="color:#b2bec3; display:block; margin-top:5px;">Handles cannot be changed at this time.</small>
            </div>

            <div class="form-group">
                <label>Bio / Profile Mantra</label>
                <textarea name="bio" id="bioField" maxlength="250" placeholder="Describe yourself..."><?= htmlspecialchars($user['bio']) ?></textarea>
                <div style="text-align: right; font-size: 0.75rem; color: #b2bec3; margin-top: 5px;">
                    <span id="charCount">0</span> / 250 characters
                </div>
            </div>

            <div class="form-group" style="background: #fff9db; padding: 20px; border-radius: 15px; border-left: 5px solid #fcc419;">
                <label style="color: #e67e22;">Profile Visibility</label>
                <p style="margin: 0; font-size: 0.85rem; color: #636e72;">Your profile is currently <strong>Public</strong>. Anyone on SocialApp can view your posts and bio.</p>
            </div>

            <div style="margin-top: 40px; display: flex; align-items: center; gap: 20px;">
                <button type="submit" class="btn-save">Update Profile</button>
                <a href="profile.php?id=<?= $uid ?>" style="text-decoration:none; color: #b2bec3; font-weight: 700; font-size: 0.9rem;">Discard Changes</a>
            </div>
        </form>
    </main>
</div>

<script>
    // FEATURE: Live Bio Analysis
    const bioField = document.getElementById('bioField');
    const charCount = document.getElementById('charCount');

    function updateCount() {
        const len = bioField.value.length;
        charCount.textContent = len;
        if(len > 230) charCount.style.color = "#ff7675";
        else charCount.style.color = "#b2bec3";
    }

    bioField.addEventListener('input', updateCount);
    window.onload = updateCount; // Initial count
</script>

<?php include 'includes/footer.php'; ?>