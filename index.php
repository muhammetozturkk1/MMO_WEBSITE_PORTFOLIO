<?php

declare(strict_types=1);

$pageTitle = 'Home';
$pageDescription = 'Modern full-stack portfolio for Muhammet Mustafa Ozturk';
$currentPage = 'home';

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero-section">
    <canvas class="particles-canvas" id="particlesCanvas" aria-hidden="true"></canvas>
    <div class="container hero-grid">
        <div class="hero-copy" data-reveal="up">
            <p class="eyebrow">Software Engineering Student</p>
            <h1>Muhammet Mustafa Ozturk</h1>
            <p class="hero-lead">
                Building database-driven web applications, exploring AI-powered ideas, and sharpening cybersecurity fundamentals for real-world engineering teams.
            </p>
            <div class="typed-shell">
                <span class="typed-prefix">Focus:</span>
                <span class="typed-text" id="typedText" data-phrases="ERP systems,AI-driven solutions,Cybersecurity workflows,Full-stack development"></span>
            </div>
            <div class="hero-actions">
                <a href="#featured-work" class="btn btn-primary">View Projects</a>
                <a href="#home-cta" class="btn btn-secondary">Contact Me</a>
            </div>
            <div class="hero-socials">
                <a href="<?= esc(PORTFOLIO_LIVE_URL); ?>" target="_blank" rel="noopener noreferrer" aria-label="Website">Website</a>
                <a href="mailto:mhmmtztrk1@outlook.com" aria-label="Email">Mail</a>
                <a href="https://github.com/muhammetozturkk1" target="_blank" rel="noopener noreferrer" aria-label="GitHub">GitHub</a>
                <a href="https://www.linkedin.com/in/muhammet-%C3%B6zt%C3%BCrk-612a4326a/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">LinkedIn</a>
            </div>
        </div>

        <div class="hero-visual" data-reveal="left">
            <div class="profile-orbit">
                <div class="profile-badge">Available for internships</div>
                <div class="profile-card">
                    <img src="<?= esc(appUrl('assets/images/profile-photo.jpg')); ?>" alt="Portrait of Muhammet Mustafa Ozturk">
                </div>
                <div class="floating-panel one">
                    <span>University</span>
                    <strong>Halic University</strong>
                </div>
                <div class="floating-panel two">
                    <span>Deployment</span>
                    <strong>XAMPP + InfinityFree</strong>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="metrics-section">
    <div class="container metrics-grid">
        <article class="metric-card glass-card" data-reveal="up">
            <span class="metric-value" data-counter="5">0</span>
            <span class="metric-label">Featured Projects</span>
        </article>
        <article class="metric-card glass-card" data-reveal="up">
            <span class="metric-value" data-counter="9">0</span>
            <span class="metric-label">Core Skills</span>
        </article>
        <article class="metric-card glass-card" data-reveal="up">
            <span class="metric-value" data-counter="4">0</span>
            <span class="metric-label">Focus Areas</span>
        </article>
    </div>
</section>

<section class="spotlight-section">
    <div class="container spotlight-grid">
        <div class="section-heading" data-reveal="up">
            <p class="eyebrow">Profile Snapshot</p>
            <h2>Engineering direction with a strong database and systems focus.</h2>
        </div>
        <div class="spotlight-cards">
            <article class="spotlight-card glass-card" data-reveal="up">
                <h3>Education</h3>
                <p>Software Engineering student at Halic University, building practical experience across full-stack systems and secure engineering workflows.</p>
            </article>
            <article class="spotlight-card glass-card" data-reveal="up">
                <h3>Career Goal</h3>
                <p>Aspiring software engineering student focused on ERP systems, AI-driven solutions, and cybersecurity technologies.</p>
            </article>
            <article class="spotlight-card glass-card" data-reveal="up">
                <h3>Interests</h3>
                <p>Web development, cybersecurity, database systems, artificial intelligence, and modern engineering tools that support scalable products.</p>
            </article>
        </div>
    </div>
</section>

<section class="featured-projects-section" id="featured-work">
    <div class="container">
        <div class="section-heading section-heading-inline" data-reveal="up">
            <div>
                <p class="eyebrow">Featured Work</p>
                <h2>Selected projects loaded from the backend.</h2>
            </div>
            <a href="<?= esc(appUrl('projects.php')); ?>" class="text-link">See all projects</a>
        </div>
        <div class="projects-grid compact-grid" id="featuredProjects" data-limit="3" data-reveal="up"></div>
    </div>
</section>

<section class="cta-banner" id="home-cta">
    <div class="container cta-card glass-card" data-reveal="up">
        <div>
            <p class="eyebrow">Let&apos;s Build</p>
            <h2>Looking for internship opportunities and collaborative software projects.</h2>
        </div>
        <a href="<?= esc(appUrl('contact.php')); ?>" class="btn btn-primary">Start a Conversation</a>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
