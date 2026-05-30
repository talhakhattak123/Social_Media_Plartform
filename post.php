<?php 
require_once 'config/db.php';

if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }

$pid = isset($_GET['id']) ? intval($_GET['id']) : 0;
$uid = $_SESSION['user_id'];

// COMPLEX QUERY: Fetch Post with User Details and Engagement Stats
$stmt = $conn->prepare("SELECT p.*, u.username, 
        (SELECT COUNT(*) FROM likes WHERE post_id=p.id) as total_lks,
        (SELECT COUNT(*) FROM likes WHERE post_id=p.id AND user_id=?) as user_liked
        FROM posts p 
        JOIN users u ON u.id = p.user_id 
        WHERE p.id = ?");
$stmt->bind_param("ii", $uid, $pid);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) { die("<div class='card'><h2>Post not found or has been deleted.</h2><a href='index.php'>Back to Home</a></div>"); }

include 'includes/header.php'; 
?>

<style>
    :root {
        --thread-bg: #ffffff;
        --thread-accent: #764ba2;
        --glass-bg: rgba(255, 255, 255, 0.7);
    }

    .thread-container {
        max-width: 800px;
        margin: 20px auto;
        padding: 0 15px;
    }

    /* THE MAIN POST (ANCHOR) */
    .anchor-post {
        background: var(--thread-bg);
        border-radius: 24px;
        padding: 35px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        border: 1px solid #eee;
        position: relative;
    }

    .anchor-post h2 { margin: 0; font-size: 1.5rem; color: var(--thread-accent); }
    .anchor-post .timestamp { font-size: 0.85rem; color: #b2bec3; margin-bottom: 20px; display: block; }
    .anchor-post .content { font-size: 1.3rem; line-height: 1.6; color: #2d3436; margin-bottom: 30px; }

    /* ACTION BAR */
    .interaction-bar {
        display: flex;
        gap: 30px;
        border-top: 1px solid #f1f2f6;
        padding-top: 20px;
    }

    .stat-btn {
        text-decoration: none;
        color: #636e72;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: 0.2s;
    }

    .stat-btn:hover { color: var(--thread-accent); }
    .stat-btn.liked { color: #ff7675; }

    /* COMMENT COMPOSER */
    .comment-composer {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        margin-top: 30px;
        padding: 25px;
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.4);
    }

    .comment-composer textarea {
        width: 100%;
        border: 2px solid #eee;
        border-radius: 12px;
        padding: 15px;
        font-family: inherit;
        font-size: 1rem;
        resize: none;
        transition: 0.3s;
        outline: none;
    }

    .comment-composer textarea:focus { border-color: var(--thread-accent); }

    .char-count { font-size: 0.75rem; color: #b2bec3; text-align: right; display: block; margin-top: 5px; }

    /* THE COMMENTS LIST (TIMELINE STYLE) */
    .comments-timeline {
        margin-top: 40px;
        padding-left: 20px;
        border-left: 3px solid #eee;
    }

    .comment-item {
        background: #fff;
        padding: 20px;
        border-radius: 18px;
        margin-bottom: 20px;
        position: relative;
        box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        border: 1px solid #f1f2f6;
    }

    /* Thread line connector */
    .comment-item::before {
        content: "";
        position: absolute;
        left: -23px;
        top: 35px;
        width: 20px;
        height: 2px;
        background: #eee;
    }

    .comment-item .author { font-weight: 800; color: #2d3436; text-decoration: none; }
    .comment-item .author:hover { color: var(--thread-accent); }
    .comment-item .text { margin-top: 10px; color: #636e72; line-height: 1.5; }
</style>

<div class="thread-container">
    <!-- THE MAIN POST -->
    <article class="anchor-post">
        <header>
            <h2>@<?= htmlspecialchars($post['username']) ?></h2>
            <span class="timestamp">Published on <?= date('M j, Y \a\t g:i A', strtotime($post['created_at'])) ?></span>
        </header>

        <div class="content">
            <?= nl2br(htmlspecialchars($post['content'])) ?>
        </div>

        <div class="interaction-bar">
            <a href="like.php?id=<?= $post['id'] ?>" class="stat-btn <?= $post['user_liked'] ? 'liked' : '' ?>">
                <?= $post['user_liked'] ? '♥' : '♡' ?> <?= $post['total_lks'] ?> Likes
            </a>
            <div class="stat-btn">
                💬 Engagement Hub
            </div>
        </div>
    </article>

    <!-- THE COMPOSER -->
    <section class="comment-composer">
        <h3 style="margin-top:0; color:#2d3436;">Add to the conversation</h3>
        <form method="POST" action="add_comment.php" id="cmtForm">
            <input type="hidden" name="post_id" value="<?= $pid ?>">
            <textarea name="comment" id="cmtText" maxlength="500" required placeholder="What are your thoughts?"></textarea>
            <div class="char-count"><span id="charNum">0</span>/500</div>
            
            <div style="text-align:right; margin-top:15px;">
                <button type="submit" class="btn" style="padding: 10px 30px;">Post Comment</button>
            </div>
        </form>
    </section>

    <!-- THE COMMENTS FEED -->
    <section class="comments-timeline">
        <?php
        // Fetch comments using a secure query
        $cmts = $conn->query("SELECT c.*, u.username FROM comments c 
                             JOIN users u ON u.id = c.user_id 
                             WHERE c.post_id = $pid 
                             ORDER BY c.created_at DESC");

        if($cmts->num_rows > 0):
            while ($cm = $cmts->fetch_assoc()): ?>
                <div class="comment-item">
                    <a href="profile.php?id=<?= $cm['user_id'] ?>" class="author">
                        @<?= htmlspecialchars($cm['username']) ?>
                    </a>
                    <span style="font-size:0.75rem; color:#b2bec3;"> · <?= date('g:i A', strtotime($cm['created_at'])) ?></span>
                    
                    <div class="text">
                        <?= nl2br(htmlspecialchars($cm['comment'])) ?>
                    </div>
                </div>
            <?php endwhile;
        else: ?>
            <div style="text-align: center; color: #b2bec3; padding: 40px;">
                <p>No comments yet. Start the conversation!</p>
            </div>
        <?php endif; ?>
    </section>
</div>

<script>
    // FEATURE: Live Character Counter
    const cmtText = document.getElementById('cmtText');
    const charNum = document.getElementById('charNum');

    cmtText.addEventListener('input', function() {
        const len = this.value.length;
        charNum.textContent = len;
        
        if (len >= 450) {
            charNum.style.color = "#ff7675";
        } else {
            charNum.style.color = "#b2bec3";
        }
    });

    // FEATURE: Smooth UI - Disable button after click to prevent double comments
    document.getElementById('cmtForm').onsubmit = function() {
        this.querySelector('button').disabled = true;
        this.querySelector('button').textContent = "Posting...";
    };
</script>

<?php include 'includes/footer.php'; ?>