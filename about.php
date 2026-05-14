<?php

declare(strict_types=1);

$pageTitle = 'About';
$pageDescription = 'About Muhammet Mustafa Ozturk';
$currentPage = 'about';

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container narrow" data-reveal="up">
        <p class="eyebrow">About</p>
        <h1>Student developer with an interest in secure and data-heavy systems.</h1>
        <p class="section-lead">
            I am a Software Engineering student passionate about web development, cybersecurity, database systems, and modern technologies. I enjoy learning new technologies and applying them to practical software problems.
        </p>
    </div>
</section>

<section class="about-layout">
    <div class="container about-grid">
        <article class="glass-card biography-card" data-reveal="up">
            <h2>Biography</h2>
            <p>
                My current focus is on improving how I design and build software systems that connect frontend usability with backend reliability. I am especially interested in ERP-style workflows, AI-assisted features, and database-centered problem solving.
            </p>
            <p>
                I enjoy structured learning, iterative problem solving, and working on projects that expose real engineering tradeoffs in architecture, usability, and maintainability.
            </p>
        </article>

        <article class="glass-card education-card" data-reveal="up">
            <h2>Education</h2>
            <div class="education-item">
                <span class="education-year">Current</span>
                <div>
                    <h3>Halic University</h3>
                    <p>Software Engineering</p>
                </div>
            </div>
            <div class="education-item">
                <span class="education-year">Focus</span>
                <div>
                    <h3>Applied Engineering</h3>
                    <p>Databases, web systems, backend logic, and secure development practices.</p>
                </div>
            </div>
        </article>
    </div>
</section>

<section class="timeline-section">
    <div class="container">
        <div class="section-heading" data-reveal="up">
            <p class="eyebrow">Journey</p>
            <h2>Learning path and engineering interests.</h2>
        </div>
        <div class="timeline">
            <article class="timeline-card glass-card" data-reveal="left">
                <span class="timeline-step">01</span>
                <h3>Web Development</h3>
                <p>Building responsive interfaces with HTML, CSS, JavaScript, and PHP while improving frontend structure and user experience.</p>
            </article>
            <article class="timeline-card glass-card" data-reveal="left">
                <span class="timeline-step">02</span>
                <h3>Cybersecurity</h3>
                <p>Exploring security workflows, attack surface awareness, Linux-based tooling, and safe engineering habits.</p>
            </article>
            <article class="timeline-card glass-card" data-reveal="left">
                <span class="timeline-step">03</span>
                <h3>Databases</h3>
                <p>Working on relational modeling, data consistency, and system design patterns that support operational visibility.</p>
            </article>
            <article class="timeline-card glass-card" data-reveal="left">
                <span class="timeline-step">04</span>
                <h3>Artificial Intelligence</h3>
                <p>Studying how AI-driven features and automation can improve product workflows and decision support systems.</p>
            </article>
        </div>
    </div>
</section>

<section class="interest-section">
    <div class="container interest-grid">
        <article class="interest-card glass-card" data-reveal="up">
            <h3>Web Development</h3>
            <p>Frontend layout systems, backend integration, and UI patterns that feel modern and reliable.</p>
        </article>
        <article class="interest-card glass-card" data-reveal="up">
            <h3>Cybersecurity</h3>
            <p>Hands-on labs, secure thinking, and practical exposure to Kali Linux workflows.</p>
        </article>
        <article class="interest-card glass-card" data-reveal="up">
            <h3>Databases</h3>
            <p>Schema planning, SQL design, and structured data systems for business-style use cases.</p>
        </article>
        <article class="interest-card glass-card" data-reveal="up">
            <h3>AI Systems</h3>
            <p>Exploring how intelligent workflows can support automation, analytics, and product capabilities.</p>
        </article>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
