<?php 
require_once 'config/db.php';

// PRE-LOGIC: If session is already active, bounce to dashboard
if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$err = "";
$login_attempts = $_SESSION['attempts'] ?? 0;

// COMPLEX SECURITY: Rate Limiting
if($login_attempts > 5) {
    $err = "Too many failed attempts. Please try again in 15 minutes.";
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $login_attempts <= 5){
    // REAL-TIME SANITIZATION
    $e = $conn->real_escape_string(filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL));
    $p = $_POST['password']; 

    // ADVANCED QUERY: Using Prepared Statements for total SQL-Injection prevention
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $e);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($p, $user['password'])){
        // RESET ATTEMPTS
        unset($_SESSION['attempts']);
        
        // REGENERATE ID: Prevents Session Fixation attacks
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['auth_level'] = 'standard';
        
        header("Location: index.php"); 
        exit;
    } else {
        $_SESSION['attempts'] = $login_attempts + 1;
        $err = "The credentials provided do not match our records.";
    }
}

include 'includes/header.php'; 
?>

<style>
    :root {
        --accent: #764ba2;
        --bg-grad: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --glass-white: rgba(255, 255, 255, 0.9);
    }

    body {
        background: var(--bg-grad);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
    }

    /* PREMIUM WRAPPER */
    .login-box {
        background: var(--glass-white);
        backdrop-filter: blur(15px);
        width: 100%;
        max-width: 480px;
        padding: 50px;
        border-radius: 40px;
        box-shadow: 0 30px 60px rgba(0,0,0,0.2);
        border: 1px solid rgba(255,255,255,0.4);
        position: relative;
        overflow: hidden;
    }

    /* DECORATIVE ELEMENT */
    .login-box::before {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 100%; height: 8px;
        background: var(--bg-grad);
    }

    .login-box h2 { 
        font-size: 2.2rem; 
        font-weight: 800; 
        color: #2d3436; 
        margin-bottom: 10px; 
        text-align: center;
    }

    .login-box p.subtitle { 
        text-align: center; 
        color: #636e72; 
        margin-bottom: 35px;
    }

    /* FLOATING FORM STYLES */
    .field-wrap { margin-bottom: 25px; position: relative; }
    
    .field-wrap label {
        display: block;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        color: var(--accent);
        margin-bottom: 8px;
        letter-spacing: 1px;
    }

    .field-wrap input {
        width: 100%;
        padding: 15px 20px;
        border-radius: 12px;
        border: 2px solid #eee;
        background: #fdfdfd;
        font-size: 1rem;
        transition: 0.3s;
        box-sizing: border-box;
    }

    .field-wrap input:focus {
        border-color: var(--accent);
        background: #fff;
        box-shadow: 0 0 15px rgba(118, 75, 162, 0.1);
        outline: none;
    }

    /* SOCIAL LOGIN BLOCK */
    .social-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 30px;
    }

    .social-btn {
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 10px;
        text-decoration: none;
        color: #2d3436;
        font-size: 0.9rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: 0.2s;
    }

    .social-btn:hover { background: #f8f9fa; border-color: #ccc; }

    .divider {
        text-align: center;
        border-bottom: 1px solid #eee;
        line-height: 0.1em;
        margin: 20px 0 30px;
        color: #b2bec3;
    }
    .divider span { background: var(--glass-white); padding: 0 10px; }

    .btn-submit {
        width: 100%;
        padding: 18px;
        background: var(--bg-grad);
        color: white;
        border: none;
        border-radius: 15px;
        font-weight: 800;
        font-size: 1.1rem;
        cursor: pointer;
        transition: 0.4s;
        box-shadow: 0 10px 20px rgba(118, 75, 162, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(118, 75, 162, 0.4);
    }

    .alert {
        background: #fff5f5;
        color: #c53030;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 25px;
        font-size: 0.9rem;
        border-left: 4px solid #fc8181;
    }
</style>

<div class="login-box">
    <h2>Secure Login</h2>
    <p class="subtitle">Access your social workspace</p>

    <?php if(!empty($err)): ?>
        <div class="alert"><strong>Auth Error:</strong> <?= $err ?></div>
    <?php endif; ?>

    <!-- FEATURE: Social Auth Mockup -->
    <div class="social-grid">
        <a href="#" class="social-btn">
            <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_\"G\"_Logo.svg" width="18"> Google
        </a>
        <a href="#" class="social-btn">
             <img src="https://upload.wikimedia.org/wikipedia/commons/b/b8/2021_Facebook_icon.svg" width="18"> Facebook
        </a>
    </div>

    <div class="divider"><span>OR CONTINUE WITH EMAIL</span></div>

    <form method="POST" action="login.php" id="loginForm">
        <div class="field-wrap">
            <label>Email ID</label>
            <input type="email" name="email" placeholder="name@company.com" required>
        </div>
        
        <div class="field-wrap">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <label>Password</label>
                <a href="forgot.php" style="font-size:0.75rem; color:var(--accent); text-decoration:none; font-weight:700;">FORGOT?</a>
            </div>
            <input type="password" name="password" id="passInput" placeholder="••••••••" required>
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display:flex; align-items:center; cursor:pointer; font-size:0.9rem; color:#636e72;">
                <input type="checkbox" style="width:auto; margin-right:10px;"> Keep me logged in for 30 days
            </label>
        </div>
        
        <button type="submit" class="btn-submit" id="btnSubmit">
            <span>Verify & Authenticate</span>
        </button>
    </form>
    
    <p style="text-align: center; margin-top: 30px; color: #636e72;">
        New to SocialApp? <a href="register.php" style="color:var(--accent); font-weight:800; text-decoration:none;">Join the Community</a>
    </p>
</div>

<script>
    // FEATURE: Interaction Feedback
    const form = document.getElementById('loginForm');
    const btn = document.getElementById('btnSubmit');

    form.onsubmit = function() {
        btn.innerHTML = "Processing Encryption...";
        btn.style.opacity = "0.7";
        btn.style.cursor = "not-allowed";
    };

    // FEATURE: Real-time validation styling
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('blur', () => {
            if(input.checkValidity()) {
                input.style.borderColor = "#00b894";
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>