<?php 
/**
 * SOCIALAPP CORE FEED ENGINE
 * Features: Relational Feed Logic, Engagement Metrics, & Multi-Column UI
 */
require_once 'includes/config.php'; 
protect_page(); // Ensure user is authenticated

$uid = $_SESSION['user_id'];

// 1. COMPLEX IDENTITY FETCH: Gathering user data with engagement counts
$user_stmt = $conn->prepare("SELECT u.*, 
    (SELECT COUNT(*) FROM followers WHERE follower_id = u.id) as following_count,
    (SELECT COUNT(*) FROM followers WHERE following_id = u.id) as followers_count
    FROM users u WHERE u.id = ?");
$user_stmt->bind_param("i", $uid);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();

include 'includes/header.php'; 
?>

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --accent: #764ba2;
        --border-color: rgba(0,0,0,0.08);
    }

    /* MASTER GRID LAYOUT */
    .main-layout {
        display: grid;
        grid-template-columns: 280px 1fr 320px;
        gap: 25px;
        max-width: 1300px;
        margin: 30px auto;
        padding: 0 20px;
    }

    /* CARD SYSTEM */
    .card {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border-radius: 24px;
        border: 1px solid var(--border-color);
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }

    /* LEFT SIDEBAR: PROFILE SNIPPET */
    .sidebar-left .profile-header {
        height: 80px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .profile-mini-info {
        text-align: center;
        padding: 0 20px 25px;
        margin-top: -35px;
    }

    .avatar-xl {
        width: 70px; height: 70px;
        border-radius: 20px;
        background: #fff;
        margin: 0 auto 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 800;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        border: 4px solid #fff;
    }

    .stats-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-top: 1px solid var(--border-color);
        margin-top: 20px;
        padding-top: 15px;
    }

    .stat-item b { display: block; font-size: 1.1rem; color: #2d3436; }
    .stat-item span { font-size: 0.75rem; color: #b2bec3; text-transform: uppercase; }

    /* COMPOSER ENGINE */
    .composer-area {
        padding: 20px;
        display: flex;
        gap: 15px;
    }

    .composer-area textarea {
        flex: 1;
        border: none;
        outline: none;
        resize: none;
        font-family: inherit;
        font-size: 1.1rem;
        padding-top: 10px;
        background: transparent;
    }

    .composer-footer {
        padding: 12px 20px;
        background: rgba(0,0,0,0.02);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* POST CARDS */
    .post-card {
        padding: 20px;
        display: flex;
        gap: 15px;
        transition: 0.3s;
        border-bottom: 1px solid var(--border-color);
    }

    .post-card:hover { background: rgba(0,0,0,0.01); }

    .post-meta { font-size: 0.85rem; color: #b2bec3; margin-bottom: 5px; }
    .post-meta b { color: #2d3436; }
    .post-body { line-height: 1.6; color: #2d3436; font-size: 1.05rem; }

    .post-actions {
        display: flex;
        gap: 30px;
        margin-top: 15px;
    }

    .action-link {
        text-decoration: none;
        color: #636e72;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s;
    }

    .action-link:hover { color: var(--accent); }
    .action-link.liked { color: #ff7675; }

    /* RIGHT SIDEBAR: TRENDING */
    .trend-item {
        padding: 15px 20px;
        border-bottom: 1px solid var(--border-color);
        transition: 0.3s;
        cursor: pointer;
    }

    .trend-item:hover { background: rgba(0,0,0,0.02); }
    .trend-item small { color: #b2bec3; font-size: 0.7rem; }
    .trend-item p { margin: 5px 0 0; font-weight: 700; color: var(--accent); }

    @media (max-width: 1000px) {
        .main-layout { grid-template-columns: 1fr; }
        .sidebar-left, .sidebar-right { display: none; }
    }
</style>

<div class="main-layout">
    
    <!-- SECTION 1: DYNAMIC IDENTITY -->
    <aside class="sidebar-left">
        <div class="card">
            <div class="profile-header"></div>
            <div class="profile-mini-info">
                <div class="avatar-xl"><?= strtoupper($user['username'][0]) ?></div>
                <h3 style="margin:0;">@<?= e($user['username']) ?></h3>
                <p style="font-size:0.85rem; color:#636e72;"><?= e($user['bio'] ?? 'Explorer of the Digital World') ?></p>
                
                <div class="stats-row">
                    <div class="stat-item"><b><?= $user['followers_count'] ?></b><span>Followers</span></div>
                    <div class="stat-item"><b><?= $user['following_count'] ?></b><span>Following</span></div>
                </div>
            </div>
        </div>
        
        <div class="card" style="padding: 20px;">
            <h4 style="margin:0 0 15px;">Fast Access</h4>
            <ul style="list-style:none; padding:0; margin:0; font-size:0.9rem;">
                <li style="margin-bottom:12px;"><a href="bookmarks.php" style="text-decoration:none; color:#2d3436;">🔖 Bookmarks</a></li>
                <li style="margin-bottom:12px;"><a href="settings.php" style="text-decoration:none; color:#2d3436;">⚙️ Account Settings</a></li>
                <li style="margin-bottom:12px;"><a href="shop.php" style="text-decoration:none; color:#2d3436;">🛍️ Clothing Store</a></li>
            </ul>
        </div>
    </aside>

    <!-- SECTION 2: ENGAGEMENT FEED -->
    <main class="feed-area">
        
        <!-- COMPOSER COMPONENT -->
        <div class="card">
            <form action="process_post.php" method="POST">
                <div class="composer-area">
                    <div class="avatar-xl" style="width:45px; height:45px; font-size:1rem;"><?= strtoupper($user['username'][0]) ?></div>
                    <textarea name="content" placeholder="Broadcast your thoughts..." required></textarea>
                </div>
                <div class="composer-footer">
                    <div class="composer-tools">
                        <span title="Add Image">🖼️</span>
                        <span title="Poll">📊</span>
                        <span title="Emoji">😊</span>
                    </div>
                    <button type="submit" class="btn-primary" style="padding:8px 20px; border-radius:50px; background:var(--accent); color:#fff; border:none; font-weight:700; cursor:pointer;">Post</button>
                </div>
            </form>
        </div>

        <!-- DYNAMIC STREAM ENGINE -->
        <?php
        // Complex Join Query: User Feed + Following Status + Interaction Metrics
        $feed_sql = "SELECT p.*, u.username,
                    (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as likes_count,
                    (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comments_count,
                    (SELECT 1 FROM likes WHERE post_id = p.id AND user_id = $uid) as has_liked
                    FROM posts p
                    JOIN users u ON p.user_id = u.id
                    WHERE p.user_id = $uid 
                    OR p.user_id IN (SELECT following_id FROM followers WHERE follower_id = $uid)
                    ORDER BY p.created_at DESC LIMIT 20";
        
        $posts = $conn->query($feed_sql);
        
        if($posts->num_rows > 0):
            while($p = $posts->fetch_assoc()): ?>
                <div class="card">
                    <article class="post-card">
                        <div class="avatar-xl" style="width:48px; height:48px; font-size:1rem;"><?= strtoupper($p['username'][0]) ?></div>
                        <div style="flex:1;">
                            <div class="post-meta">
                                <b><?= e($p['username']) ?></b> · 
                                <time><?= date('M d', strtotime($p['created_at'])) ?></time>
                            </div>
                            <div class="post-body">
                                <?= nl2br(e($p['content'])) ?>
                            </div>
                            <div class="post-actions">
                                <a href="process_like.php?id=<?= $p['id'] ?>" class="action-link <?= $p['has_liked'] ? 'liked' : '' ?>">
                                    <?= $p['has_liked'] ? '❤️' : '🤍' ?> <?= $p['likes_count'] ?>
                                </a>
                                <a href="view_post.php?id=<?= $p['id'] ?>" class="action-link">
                                    💬 <?= $p['comments_count'] ?>
                                </a>
                                <button class="action-link" style="background:none; border:none; cursor:pointer;">
                                    ↗️ Share
                                </button>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endwhile;
        else: ?>
            <div class="card" style="padding:50px; text-align:center;">
                <div style="font-size:3rem; margin-bottom:20px;">🏜️</div>
                <h3>The feed is empty.</h3>
                <p>Follow users or post something to start the conversation.</p>
                <a href="users.php" class="btn-primary" style="text-decoration:none; padding:10px 25px; border-radius:50px; display:inline-block; margin-top:10px; background:var(--accent); color:#fff;">Explore People</a>
            </div>
        <?php endif; ?>
    </main>

    <!-- SECTION 3: ANALYTICS & TRENDS -->
    <aside class="sidebar-right">
        <div class="card">
            <div style="padding: 20px; border-bottom:1px solid var(--border-color);">
                <h4 style="margin:0;">Global Pulse</h4>
            </div>
            
            <div class="trend-item">
                <small>Web Development · Trending</small>
                <p>#PHP8</p>
            </div>
            <div class="trend-item">
                <small>Sports · Trending</small>
                <p>#Cricket2026</p>
            </div>
            <div class="trend-item">
                <small>Technology · 2.4k Posts</small>
                <p>#SocialApp</p>
            </div>
            <div class="trend-item">
                <small>Fashion · Trending</small>
                <p>#ShopifyStore</p>
            </div>
            
            <div style="padding:15px 20px;">
                <a href="trending.php" style="text-decoration:none; color:var(--accent); font-size:0.85rem; font-weight:700;">Show More</a>
            </div>
        </div>

        <div class="card" style="padding:20px;">
            <p style="font-size:0.75rem; color:#b2bec3; line-height:1.4;">
                &copy; 2026 SocialApp Architecture. <br>
                Privacy · Terms · Cookies · Ad Info
            </p>
        </div>
    </aside>

</div>

<?php include 'includes/footer.php'; ?>