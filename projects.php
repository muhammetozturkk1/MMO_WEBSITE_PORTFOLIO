<?php

declare(strict_types=1);

$pageTitle = 'Projects';
$pageDescription = 'Portfolio projects and engineering work';
$currentPage = 'projects';

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container narrow" data-reveal="up">
        <p class="eyebrow">Projects</p>
        <h1>Database-backed portfolio projects with dynamic loading.</h1>
        <p class="section-lead">
            This section loads project data through PHP and MySQL using AJAX. Use the filters to explore technologies and project focus areas.
        </p>
    </div>
</section>

<section class="project-browser">
    <div class="container">
        <div class="filter-toolbar glass-card" data-reveal="up">
            <div class="filter-group" id="projectFilters">
                <button class="filter-chip active" data-filter="all">All</button>
            </div>
            <div class="project-status">
                <span id="projectCountLabel">Loading projects...</span>
            </div>
        </div>

        <div class="projects-grid" id="projectsGrid" data-reveal="up"></div>
        <div class="empty-state glass-card hidden" id="projectsEmptyState">
            <h2>No projects match this filter.</h2>
            <p>Try another technology filter or add more projects from the admin dashboard.</p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
