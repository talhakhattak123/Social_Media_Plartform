<?php 
require_once 'config/db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$me = $_SESSION['user_id'];

// NEW FEATURE: Search Filter
$search = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

include 'includes/header.php'; 
?>

<style>
    /* ADVANCED CORE UI */
    :root {
        --glass: rgba(255, 255, 255, 0.1);
        --glass-border: rgba(255, 255, 255, 0.2);
        --accent: #667eea;
        --secondary: #764ba2;
    }

    .discovery-container {
        max-width: 1100px;
        margin: 20px auto;
        padding: 0 15px;
    }

    /* SEARCH BAR UI */
    .search-wrapper {
        position: relative;
        margin-bottom: 40px;
        background: var(--glass);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        border-radius: 50px;
        padding: 10px 25px;
        display: flex;
        align-items: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .search-wrapper input {
        background: transparent;
        border: none;
        outline: none;
        color: #fff;
        width: 100%;
        padding: 10px;
        font-size: 1.1rem;
    }

    .search-wrapper input::placeholder { color: rgba(255,255,255,0.6); }

    /* MASONRY GRID */
    .users-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }

    /* PREMIUM PROFILE CARD */
    .user-card {
        background: #fff;
        border-radius: 24px;
        overflow: hidden;
        position: relative;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid #eee;
        text-align: center;
        padding-bottom: 20px;
    }

    .user-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .card-banner {
        height: 100px;
        background: linear-gradient(135deg, var(--accent), var(--secondary));
    }

    .avatar-wrapper {
        width: 90px;
        height: 90px;
        background: #fff;
        border-radius: 50%;
        margin: -45px auto 10px;
        padding: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .avatar-circle {
        width: 100%;
        height: 100%;
        background: #f0f2f5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: bold;
        color: var(--secondary);
    }

    .user-info h3 { margin: 10px 0 5px; color: #1c1e21; font-size: 1.2rem; }
    .user-info .handle { color: var(--accent); font-weight: 600; font-size: 0.9rem; }
    .user-info .bio { 
        padding: 0 20px; 
        font-size: 0.85rem; 
        color: #65676b; 
        margin: 10px 0; 
        min-height: 40px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .card-stats {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin: 15px 0;
        border-top: 1px solid #f0f2f5;
        padding-top: 15px;
    }

    .stat-item b { display: block; color: #1c1e21; }
    .stat-item span { font-size: 0.75rem; color: #888; text-transform: uppercase; }

    /* INTERACTIVE BUTTONS */
    .btn-follow {
        display: inline-block;
        width: 80%;
        padding: 10px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-join { background: var(--secondary); color: #fff; }
    .btn-leave { background: #f0f2f5; color: #1c1e21; }
    .btn-follow:hover { opacity: 0.9; }

</style>

<div class="discovery-container">
    <h1 style="color: #fff; font-weight: 800; margin-bottom: 10px;">Find New Connections</h1>
    <p style="color: rgba(255,255,255,0.7); margin-bottom: 30px;">Grow your circle and see what the world is talking about.</p>

    <!-- SEARCH COMPONENT -->
    <form action="users.php" method="GET">
        <div class="search-wrapper">
            <span style="font-size: 1.2rem; margin-right: 10px;">🔍</span>
            <input type="text" name="q" placeholder="Search by username or bio..." value="<?= htmlspecialchars($search) ?>">
            <?php if($search): ?>
                <a href="users.php" style="color:#fff; text-decoration:none; margin-right:15px;">✕</a>
            <?php endif; ?>
            <button type="submit" style="display:none"></button>
        </div>
    </form>

    <div class="users-grid">
        <?php
        // COMPLEX QUERY: Fetching user data + Follower count + Following status
        $sql = "SELECT u.*, 
                (SELECT COUNT(*) FROM followers WHERE following_id = u.id) as total_followers,
                (SELECT COUNT(*) FROM followers WHERE follower_id = $me AND following_id = u.id) AS isF 
                FROM users u 
                WHERE u.id != $me";
        
        if ($search != '') {
            $sql .= " AND (u.username LIKE '%$search%' OR u.bio LIKE '%$search%')";
        }

        $res = $conn->query($sql);

        if ($res->num_rows > 0):
            while ($u = $res->fetch_assoc()): ?>
                <div class="user-card">
                    <div class="card-banner"></div>
                    <div class="avatar-wrapper">
                        <div class="avatar-circle">
                            <?= strtoupper(substr($u['username'], 0, 1)) ?>
                        </div>
                    </div>
                    
                    <div class="user-info">
                        <h3><a href="profile.php?id=<?= $u['id'] ?>" style="text-decoration:none; color:inherit;">
                            <?= htmlspecialchars($u['username']) ?>
                        </a></h3>
                        <div class="handle">@<?= htmlspecialchars($u['username']) ?></div>
                        <div class="bio"><?= htmlspecialchars($u['bio'] ?? 'Explorer of the digital world.') ?></div>
                    </div>

                    <div class="card-stats">
                        <div class="stat-item">
                            <b><?= number_format($u['total_followers']) ?></b>
                            <span>Followers</span>
                        </div>
                    </div>

                    <a href="follow.php?id=<?= $u['id'] ?>" class="btn-follow <?= $u['isF'] ? 'btn-leave' : 'btn-join' ?>">
                        <?= $u['isF'] ? 'Unfollow' : 'Follow User' ?>
                    </a>
                </div>
            <?php endwhile; 
        else: ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 50px; background: var(--glass); border-radius: 20px; color: #fff;">
                <h3>No explorers found matching "<?= htmlspecialchars($search) ?>"</h3>
                <p>Try searching for a different keyword.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>