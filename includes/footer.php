
</div> <!-- Closing the .container from header.php -->

<style>
    :root {
        --footer-bg: #1e272e;
        --accent-purple: #764ba2;
        --glass-dark: rgba(30, 39, 46, 0.95);
    }

    /* GLOBAL FOOTER STRUCTURE */
    .main-footer {
        background: var(--footer-bg);
        background: linear-gradient(to bottom, #2d3436, #1e272e);
        color: #d2dae2;
        padding: 80px 0 40px;
        margin-top: 100px;
        border-top: 4px solid var(--accent-purple);
        font-family: 'Inter', sans-serif;
    }

    .footer-grid {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1fr;
        gap: 50px;
        padding: 0 5%;
    }

    .footer-brand h3 {
        color: #fff;
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .footer-brand p {
        line-height: 1.8;
        font-size: 0.9rem;
        color: #808e9b;
    }

    .footer-column h4 {
        color: #fff;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 25px;
        position: relative;
    }

    .footer-column h4::after {
        content: "";
        position: absolute;
        bottom: -10px; left: 0; width: 30px;
        height: 2px; background: var(--accent-purple);
    }

    .footer-links {
        list-style: none;
        padding: 0;
    }

    .footer-links li { margin-bottom: 15px; }

    .footer-links a {
        color: #808e9b;
        text-decoration: none;
        font-size: 0.9rem;
        transition: 0.3s;
    }

    .footer-links a:hover {
        color: #fff;
        padding-left: 8px;
    }

    /* SYSTEM STATUS COMPONENT */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,0.05);
        padding: 8px 15px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .status-dot {
        width: 8px; height: 8px;
        background: #05c46b;
        border-radius: 50%;
        box-shadow: 0 0 10px #05c46b;
    }

    .bottom-bar {
        max-width: 1200px;
        margin: 60px auto 0;
        padding: 30px 5% 0;
        border-top: 1px solid rgba(255,255,255,0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.8rem;
        color: #485460;
    }

    /* BACK TO TOP BUTTON */
    #backToTop {
        position: fixed;
        bottom: 30px; right: 30px;
        width: 50px; height: 50px;
        background: var(--accent-purple);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        opacity: 0;
        transition: 0.4s;
        z-index: 999;
    }

    #backToTop.visible { opacity: 1; }
</style>

<footer class="main-footer">
    <div class="footer-grid">
        <div class="footer-brand">
            <h3>SocialApp.</h3>
            <p>The next generation of social connectivity. Secure, encrypted, and designed for the modern web developer.</p>
            <div class="status-pill" style="margin-top: 20px;">
                <div class="status-dot"></div>
                SYSTEMS OPERATIONAL: <?= date('Y') ?>
            </div>
        </div>

        <div class="footer-column">
            <h4>Platform</h4>
            <ul class="footer-links">
                <li><a href="index.php">Global Feed</a></li>
                <li><a href="users.php">Discover Users</a></li>
                <li><a href="trending.php">Trending Topics</a></li>
                <li><a href="api_docs.php">API Access</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>Support</h4>
            <ul class="footer-links">
                <li><a href="help.php">Help Center</a></li>
                <li><a href="privacy.php">Data Privacy</a></li>
                <li><a href="terms.php">Terms of Service</a></li>
                <li><a href="security.php">Security Audit</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>Developer</h4>
            <ul class="footer-links">
                <li><a href="#">Github Repo</a></li>
                <li><a href="#">PHP Documentation</a></li>
                <li><a href="#">MySQL Schemas</a></li>
                <li><a href="#">System Logs</a></li>
            </ul>
        </div>
    </div>

    <div class="bottom-bar">
        <div>&copy; <?= date('Y') ?> SocialApp Architecture. All rights reserved.</div>
        <div style="display: flex; gap: 20px;">
            <span>Server Latency: 24ms</span>
            <span>PHP 8.2.x</span>
        </div>
    </div>
</footer>

<div id="backToTop" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
    ▲
</div>

<script>
    // FEATURE: Dynamic Scroll Interaction
    window.addEventListener('scroll', () => {
        const btn = document.getElementById('backToTop');
        if (window.scrollY > 400) {
            btn.classList.add('visible');
        } else {
            btn.classList.remove('visible');
        }
    });

    // COMPLEX LOGIC: Auto-hiding alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', () => {
        const alerts = document.querySelectorAll('.system-toast');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }, 5000);
        });
    });
</script>

</body>
</html>