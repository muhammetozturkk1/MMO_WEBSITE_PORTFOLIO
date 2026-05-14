<?php

declare(strict_types=1);

$extraScripts = $extraScripts ?? [];
?>
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <p class="footer-brand">Muhammet Mustafa Ozturk</p>
                <p class="footer-copy">Aspiring software engineering student focused on ERP systems, AI-driven solutions, and cybersecurity technologies.</p>
            </div>
            <div class="footer-links">
                <a href="<?= esc(appUrl('projects.php')); ?>">Projects</a>
                <a href="<?= esc(appUrl('skills.php')); ?>">Skills</a>
                <a href="<?= esc(appUrl('contact.php')); ?>">Contact</a>
                <a href="mailto:mhmmtztrk1@outlook.com">mhmmtztrk1@outlook.com</a>
            </div>
            <div class="footer-social">
                <a href="<?= esc(PORTFOLIO_LIVE_URL); ?>" target="_blank" rel="noopener noreferrer">Live Site</a>
                <a href="https://github.com/muhammetozturkk1" target="_blank" rel="noopener noreferrer">GitHub</a>
                <a href="https://www.linkedin.com/in/muhammet-%C3%B6zt%C3%BCrk-612a4326a/" target="_blank" rel="noopener noreferrer">LinkedIn</a>
            </div>
        </div>
        <div class="container footer-bottom">
            <span>&copy; <?= date('Y'); ?> <?= esc(SITE_OWNER); ?></span>
            <span>Built with PHP, MySQL, JavaScript, and modern CSS.</span>
        </div>
    </footer>

    <script src="<?= esc(appUrl('assets/js/main.js')); ?>"></script>
<?php foreach ($extraScripts as $script): ?>
    <script src="<?= esc($script); ?>"></script>
<?php endforeach; ?>
</body>
</html>
