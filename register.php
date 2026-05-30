<?php 
require_once 'config/db.php';

// If already logged in, skip the login screen
if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$err = "";
$loading = false;

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $loading = true;
    // COMPLEX FEATURE: Add Artificial Delay to prevent Brute Force (Security)
    usleep(500000); // 0.5 second delay

    $e = $conn->real_escape_string(trim($_POST['email']));
    $p = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$e'";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();

    if($user && password_verify($p, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['last_login'] = time(); // New feature: Track login time
        
        header("Location: index.php"); 
        exit;
    } else {
        $err = "Authentication failed. Please verify your credentials.";
    }
}

include 'includes/header.php'; 
?>

<style>
    /* HIGH-END UI DESIGN */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --glass: rgba(255, 255, 255, 0.95);
        --text-dark: #2d3436;
    }

    body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-gradient);
        margin: 0;
        padding: 20px;
    }

    /* GLASS-MORPHISM LOGIN BOX */
    .auth-container {
        width: 100%;
        max-width: 450px;
        background: var(--glass);
        backdrop-filter: blur(20px);
        border-radius: 30px;
        padding: 50px 40px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        position: relative;
        overflow: hidden;
        animation: slideUp 0.6s cubic-bezier(0.23, 1, 0.32, 1);
    }

    @keyframes slideUp {
        from { transform: translateY(30px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .auth-header { text-align: center; margin-bottom: 40px; }
    .auth-header h2 { font-size: 2rem; color: var(--text-dark); margin: 0; font-weight: 800; }
    .auth-header p { color: #636e72; margin-top: 10px; font-size: 0.95rem; }

    /* FLOATING LABEL INPUTS */
    .input-group { position: relative; margin-bottom: 25px; }

    .input-group input {
        width: 100%;
        padding: 15px 0;
        font-size: 1rem;
        color: var(--text-dark);
        border: none;
        border-bottom: 2px solid #dfe6e9;
        outline: none;
        background: transparent;
        transition: 0.3s;
    }

    .input-group label {
        position: absolute;
        top: 15px;
        left: 0;
        color: #b2bec3;
        transition: 0.3s;
        pointer-events: none;
    }

    /* Move label up on focus/content */
    .input-group input:focus ~ label,
    .input-group input:valid ~ label {
        top: -10px;
        font-size: 0.8rem;
        color: #764ba2;
        font-weight: 700;
    }

    .input-group input:focus { border-bottom: 2px solid #764ba2; }

    /* ACTION BUTTONS */
    .btn-login {
        width: 100%;
        padding: 16px;
        background: var(--primary-gradient);
        border: none;
        border-radius: 12px;
        color: white;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        transition: 0.4s;
        box-shadow: 0 10px 20px rgba(118, 75, 162, 0.3);
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(118, 75, 162, 0.4);
    }

    /* ERROR ANIMATION */
    .error-alert {
        background: #fff5f5;
        color: #c53030;
        padding: 12px;
        border-radius: 10px;
        border-left: 5px solid #fc8181;
        margin-bottom: 25px;
        font-size: 0.9rem;
        animation: shake 0.4s;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    .footer-links { text-align: center; margin-top: 30px; color: #636e72; }
    .footer-links a { color: #764ba2; text-decoration: none; font-weight: 700; }

</style>

<div class="auth-container">
    <div class="auth-header">
        <h2>SocialApp</h2>
        <p>Reconnect with your world.</p>
    </div>

    <?php if(!empty($err)): ?>
        <div class="error-alert">
            <strong>Oops!</strong> <?= $err ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php" autocomplete="off">
        <div class="input-group">
            <input type="email" name="email" required>
            <label>Email Address</label>
        </div>
        
        <div class="input-group">
            <input type="password" name="password" id="passInput" required>
            <label>Password</label>
            <span onclick="togglePass()" style="position:absolute; right:10px; top:15px; cursor:pointer; opacity:0.5;">👁️</span>
        </div>

        <div style="display:flex; justify-content:space-between; margin-bottom: 25px; font-size: 0.85rem;">
            <label style="display:flex; align-items:center; cursor:pointer;">
                <input type="checkbox" style="margin-right:8px;"> Remember Me
            </label>
            <a href="#" style="color:#764ba2; text-decoration:none;">Forgot Password?</a>
        </div>
        
        <button type="submit" class="btn-login" id="loginBtn">
            <span>Login to Account</span>
        </button>
    </form>
    
    <div class="footer-links">
        Don't have an account? <a href="register.php">Sign Up Free</a>
    </div>
</div>

<script>
    // FEATURE: Toggle Password Visibility
    function togglePass() {
        const x = document.getElementById("passInput");
        x.type = x.type === "password" ? "text" : "password";
    }

    // FEATURE: Loading State on Button
    document.getElementById('loginBtn').onclick = function() {
        if(document.querySelector('form').checkValidity()) {
            this.innerHTML = "<span class='loader'>Verifying...</span>";
            this.style.opacity = "0.7";
        }
    };
</script>

<?php include 'includes/footer.php'; ?>