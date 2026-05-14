<?php

declare(strict_types=1);

$pageTitle = 'Skills';
$pageDescription = 'Technical skills and toolset';
$currentPage = 'skills';

$skills = [
    ['name' => 'HTML5', 'level' => 'Intermediate', 'percent' => 80],
    ['name' => 'CSS3', 'level' => 'Intermediate', 'percent' => 78],
    ['name' => 'JavaScript', 'level' => 'Beginner', 'percent' => 58],
    ['name' => 'PHP', 'level' => 'Beginner', 'percent' => 55],
    ['name' => 'MySQL / SQL', 'level' => 'Intermediate', 'percent' => 76],
    ['name' => 'C++', 'level' => 'Beginner', 'percent' => 52],
    ['name' => 'Python', 'level' => 'Intermediate', 'percent' => 72],
    ['name' => 'Git & GitHub', 'level' => 'Intermediate', 'percent' => 68],
    ['name' => 'Bootstrap', 'level' => 'Beginner', 'percent' => 60],
];

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container narrow" data-reveal="up">
        <p class="eyebrow">Skills</p>
        <h1>Practical frontend, backend, and systems-oriented learning.</h1>
        <p class="section-lead">
            My current stack centers on web fundamentals, PHP/MySQL application development, relational databases, and foundational programming across multiple environments.
        </p>
    </div>
</section>

<section class="skills-section">
    <div class="container skills-grid">
<?php foreach ($skills as $skill): ?>
        <article class="skill-card glass-card" data-reveal="up">
            <div class="skill-topline">
                <h2><?= esc($skill['name']); ?></h2>
                <span><?= esc($skill['level']); ?></span>
            </div>
            <div class="skill-progress">
                <span class="skill-progress-bar" style="--progress: <?= (int) $skill['percent']; ?>%;"></span>
            </div>
            <div class="skill-meta">
                <strong><?= (int) $skill['percent']; ?>%</strong>
                <span>Current confidence</span>
            </div>
        </article>
<?php endforeach; ?>
    </div>
</section>

<section class="toolkit-section">
    <div class="container toolkit-grid">
        <article class="glass-card toolkit-card" data-reveal="up">
            <h3>Frontend Toolkit</h3>
            <p>Semantic HTML, responsive CSS, animations, UI composition, and JavaScript-based interactivity.</p>
        </article>
        <article class="glass-card toolkit-card" data-reveal="up">
            <h3>Backend Toolkit</h3>
            <p>PHP, form handling, session-based authentication, CRUD workflows, and AJAX integration with Fetch API.</p>
        </article>
        <article class="glass-card toolkit-card" data-reveal="up">
            <h3>Systems Toolkit</h3>
            <p>SQL modeling, version control, C++, Python, and applied exposure to cybersecurity environments.</p>
        </article>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
