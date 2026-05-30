<?php 
require_once 'config/db.php';

if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }

$id = isset($_GET['id']) ? intval($_GET['id']) : $_SESSION['user_id'];
$me = $_SESSION['user_id'];

// COMPLEX QUERY: Fetch user data with dynamic engagement score
$u = $conn->query("SELECT *, 
    (SELECT COUNT(*) FROM posts WHERE user_id = users.id) as p_count,
    (SELECT COUNT(*) FROM followers WHERE following_id = users.id) as f_count,
    (SELECT COUNT(*) FROM followers WHERE follower_id = users.id) as ing_count
    FROM users WHERE id=$id")->fetch_assoc();

if(!$u) { die("User vanished into the digital void."); }

// Check relationship status
$isFollow = $conn->query("SELECT id FROM followers WHERE follower_id=$me AND following_id=$id")->num_rows;

include 'includes/header.php'; 
?>

<style>
    :root {
        --premium-grad: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --glass: rgba(255, 255, 255, 0.95);
        --accent: #ff7675;
    }

    .profile-wrapper {
        max-width: 900px;
        margin: -50px auto 50px; /* Overlap with header for depth */
        position: relative;
    }

    /* PREMIUM HEADER */
    .cover-photo {
        height: 260px;
        background: var(--premium-grad);
        border-radius: 30px 30px 0 0;
        position: relative;
        overflow: hidden;
    }

    .cover-photo::after {
        content: "";
        position: absolute;
        width: 100%; height: 100%;
        background: url('https://www.transparenttextures.com/patterns/cubes.png');
        opacity: 0.2;
    }

    .profile-main-card {
        background: var(--glass);
        backdrop-filter: blur(15px);
        border-radius: 0 0 30px 30px;
        padding: 0 40px 40px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        text-align: center;
        border: 1px solid rgba(255,255,255,0.3);
    }

    .profile-avatar-big {
        width: 130px;
        height: 130px;
        background: #fff;
        border-radius: 50%;
        margin: -65px auto 15px;
        position: relative;
        padding: 5px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    .avatar-inner {
        width: 100%; height: 100%;
        background: var(--premium-grad);
        border-radius: 50%;
        display: flex;
        align-items: center; justify-content: center;
        color: #fff; font-size: 3rem; font-weight: 900;
        text-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .user-meta h1 { font-size: 2.2rem; margin: 0; color: #2d3436; letter-spacing: -1px; }
    .user-meta p { color: #636e72; font-size: 1.1rem; margin-top: 5px; }

    /* STATS GRID */
    .pro-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin: 30px 0;
        background: #f8f9fa;
        padding: 20px;
        border-radius: 20px;
    }

    .stat-box b { font-size: 1.5rem; color: #764ba2; display: block; }
    .stat-box span { font-size: 0.8rem; color: #b2bec3; text-transform: uppercase; font-weight: 700; }

    /* TAB SYSTEM */
    .profile-tabs {
        display: flex;
        justify-content: center;
        gap: 50px;
        border-bottom: 2px solid #eee;
        margin-bottom: 30px;
    }

    .tab-item {
        padding: 15px 0;
        cursor: pointer;
        font-weight: 700;
        color: #b2bec3;
        transition: 0.3s;
        border-bottom: 3px solid transparent;
    }

    .tab-item.active {
        color: #764ba2;
        border-bottom-color: #764ba2;
    }

    /* ACTION BUTTONS */
    .btn-action {
        padding: 12px 35px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 800;
        transition: 0.3s;
        display: inline-block;
    }

    .btn-follow { background: var(--premium-grad); color: white; box-shadow: 0 10px 20px rgba(118, 75, 162, 0.3); }
    .btn-edit { border: 2px solid #764ba2; color: #764ba2; }

    /* FEED STYLING */
    .post-card-pro {
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 20px;
        border: 1px solid #f0f2f5;
        transition: 0.3s;
    }

    .post-card-pro:hover { transform: scale(1.01); box-shadow: 0 10px 30px rgba(0,0,0,0.05); }

    .delete-tag {
        float: right;
        background: #fff5f5;
        color: #ff7675;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.7rem;
        text-decoration: none;
        font-weight: 700;
    }
</style>

<div class="profile-wrapper">
    <div class="cover-photo"></div>
    
    <div class="profile-main-card">
        <div class="profile-avatar-big">
            <div class="avatar-inner"><?= strtoupper($u['username'][0]) ?></div>
        </div>

        <div class="user-meta">
            <h1><?= htmlspecialchars($u['username']) ?></h1>
            <p>@<?= htmlspecialchars($u['username']) ?></p>
            <div style="max-width:500px; margin: 15px auto; line-height: 1.6; color: #636e72;">
                <?= htmlspecialchars($u['bio'] ?? 'This user is busy living life and hasnt written a bio yet.') ?>
            </div>
        </div>

        <div class="pro-stats">
            <div class="stat-box"><b><?= $u['p_count'] ?></b><span>Insights</span></div>
            <div class="stat-box"><b><?= $u['f_count'] ?></b><span>Followers</span></div>
            <div class="stat-box"><b><?= $u['ing_count'] ?></b><span>Following</span></div>
        </div>

        <div class="profile-actions">
            <?php if ($id == $me): ?>
                <a href="edit_profile.php" class="btn-action btn-edit">Edit Digital Identity</a>
            <?php else: ?>
                <a href="follow.php?id=<?= $id ?>" class="btn-action btn-follow">
                    <?= $isFollow ? '✓ Following' : '+ Follow User' ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- TABS -->
    <div class="profile-tabs" style="margin-top: 40px;">
        <div class="tab-item active">POSTS</div>
        <div class="tab-item">MEDIA</div>
        <div class="tab-item">LIKES</div>
    </div>

    <!-- POST FEED -->
    <div class="profile-feed">
        <?php
        $posts = $conn->query("SELECT p.*,
            (SELECT COUNT(*) FROM likes WHERE post_id=p.id) lks,
            (SELECT COUNT(*) FROM comments WHERE post_id=p.id) cms
            FROM posts p WHERE user_id=$id ORDER BY created_at DESC");

        if($posts->num_rows > 0):
            while ($p = $posts->fetch_assoc()): ?>
                <div class="post-card-pro">
                    <?php if($id == $me): ?>
                        <a href="delete_post.php?id=<?= $p['id'] ?>" class="delete-tag" onclick="return confirm('Erase this post forever?')">DELETE</a>
                    <?php endif; ?>

                    <div style="font-size: 0.8rem; color: #b2bec3; margin-bottom: 10px;">
                        Published: <?= date('F j, Y', strtotime($p['created_at'])) ?>
                    </div>

                    <p style="font-size: 1.15rem; color: #2d3436; line-height: 1.5; margin-bottom: 20px;">
                        <?= nl2br(htmlspecialchars($p['content'])) ?>
                    </p>

                    <div style="display: flex; gap: 20px; border-top: 1px solid #f9f9f9; padding-top: 15px;">
                        <a href="like.php?id=<?= $p['id'] ?>" style="text-decoration:none; color: #636e72; font-weight: 700;">
                            ♥ <?= $p['lks'] ?> <span style="font-weight:400; font-size: 0.8rem;">Likes</span>
                        </a>
                        <a href="post.php?id=<?= $p['id'] ?>" style="text-decoration:none; color: #636e72; font-weight: 700;">
                            💬 <?= $p['cms'] ?> <span style="font-weight:400; font-size: 0.8rem;">Comments</span>
                        </a>
                    </div>
                </div>
            <?php endwhile; 
        else: ?>
            <div style="text-align:center; padding: 50px; color: #b2bec3;">
                <h2>Silence is golden...</h2>
                <p>No posts found for this user.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>