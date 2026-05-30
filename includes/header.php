<?php 
// 1. GLOBAL SYSTEM CONFIGURATION
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Define current page for active states
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialApp | Connect & Create</title>
    
    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-grad: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --glass: rgba(255, 255, 255, 0.9);
            --text-dark: #2d3436;
            --accent: #764ba2;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #f1f2f6;
            color: var(--text-dark);
            padding-top: 80px; /* Space for fixed navbar */
        }

        /* PREMIUM NAVBAR */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 75px;
            background: var(--glass);
            backdrop-filter: blur(15px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-bottom: 1px solid rgba(255,255,255,0.3);
            z-index: 1000;
            transition: 0.3s;
        }

        .logo {
            font-size: 1.6rem;
            font-weight: 800;
            text-decoration: none;
            background: var(--primary-grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            text-decoration: none;
            color: #636e72;
            font-weight: 600;
            font-size: 0.95rem;
            transition: 0.3s;
            position: relative;
            padding: 5px 0;
        }

        .nav-links a:hover { color: var(--accent); }

        /* ACTIVE PAGE INDICATOR */
        .nav-links a.active { color: var(--accent); }
        .nav-links a.active::after {
            content: "";
            position: absolute;
            bottom: -5px; left: 0; width: 100%;
            height: 2px; background: var(--primary-grad);
            border-radius: 10px;
        }

        /* SEARCH BAR COMPONENT */
        .search-box {
            background: #eee;
            padding: 8px 15px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            margin-right: 20px;
        }

        .search-box input {
            background: transparent;
            border: none;
            outline: none;
            padding-left: 10px;
            font-size: 0.85rem;
            width: 150px;
            transition: 0.3s;
        }

        .search-box input:focus { width: 220px; }

        /* USER AVATAR BADGE */
        .user-badge {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff;
            padding: 5px 15px 5px 5px;
            border-radius: 50px;
            border: 1px solid #eee;
            cursor: pointer;
            transition: 0.3s;
        }

        .user-badge:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        .avatar-circle {
            width: 35px;
            height: 35px;
            background: var(--primary-grad);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 0.9rem;
        }

        /* TOAST NOTIFICATION */
        .system-toast {
            position: fixed;
            top: 90px;
            right: 5%;
            background: #fff;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            border-left: 5px solid #00b894;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideInRight 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 999;
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
    </style>
</head>
<body>

<nav class="navbar" id="mainNav">
    <a href="index.php" class="logo">SocialApp</a>

    <div class="nav-links">
        <?php if(isset($_SESSION['user_id'])): ?>
            <!-- SEARCH INTEGRATION -->
            <form action="search.php" method="GET" class="search-box">
                <span>🔍</span>
                <input type="text" name="query" placeholder="Find users or posts...">
            </form>

            <a href="index.php" class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">Feed</a>
            <a href="users.php" class="<?= ($current_page == 'users.php') ? 'active' : '' ?>">Explore</a>
            
            <!-- DYNAMIC PROFILE BADGE -->
            <a href="profile.php?id=<?= $_SESSION['user_id'] ?>" class="user-badge" style="text-decoration:none;">
                <div class="avatar-circle">
                    <?= strtoupper($_SESSION['username'][0]) ?>
                </div>
                <span style="color:var(--text-dark); font-weight:700;">
                    <?= htmlspecialchars($_SESSION['username']) ?>
                </span>
            </a>
            
            <a href="logout.php" style="color: #ff7675;">Logout</a>

        <?php else: ?>
            <a href="login.php" class="<?= ($current_page == 'login.php') ? 'active' : '' ?>">Login</a>
            <a href="register.php" style="background: var(--primary-grad); color: white; padding: 10px 20px; border-radius: 50px;">Get Started</a>
        <?php endif; ?>
    </div>
</nav>

<!-- SYSTEM MESSAGES (TOASTS) -->
<?php if(isset($_GET['msg'])): ?>
    <div class="system-toast" id="msgToast">
        <span style="font-size: 1.2rem;">✅</span>
        <div>
            <div style="font-weight: 800; font-size: 0.85rem;">System Update</div>
            <div style="color: #636e72; font-size: 0.8rem;">
                <?php 
                    if($_GET['msg'] == 'deleted') echo "Record purged successfully.";
                    if($_GET['msg'] == 'posted') echo "Your broadcast is now live.";
                    if($_GET['msg'] == 'updated') echo "Identity settings synchronized.";
                ?>
            </div>
        </div>
    </div>
    <script>
        setTimeout(() => {
            document.getElementById('msgToast').style.display = 'none';
        }, 4000);
    </script>
<?php endif; ?>

<div class="container">