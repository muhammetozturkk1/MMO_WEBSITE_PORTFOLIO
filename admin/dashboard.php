<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$stats = dashboardStats();
$messages = recentMessages();
$projects = dashboardProjects();
$extraStyles = [appUrl('assets/css/admin.css')];
$extraScripts = [appUrl('assets/js/admin.js')];
$pageTitle = 'Admin Dashboard';
$pageDescription = 'Admin dashboard for portfolio management';
$currentPage = 'admin';

require_once __DIR__ . '/../includes/header.php';
?>
<section class="admin-dashboard">
    <div class="container admin-layout">
        <aside class="admin-sidebar glass-card" data-reveal="up">
            <div class="admin-sidebar-top">
                <p class="eyebrow">Dashboard</p>
                <h1>Admin Panel</h1>
                <p>Manage projects, inspect contact messages, and keep the portfolio content current.</p>
            </div>
            <nav class="admin-side-nav">
                <a href="#overview">Overview</a>
                <a href="#projectManager">Projects</a>
                <a href="#messageFeed">Messages</a>
            </nav>
            <div class="admin-user-card">
                <span>Signed in as</span>
                <strong><?= esc($_SESSION['admin_username'] ?? 'admin'); ?></strong>
                <small>Last login: <?= esc($_SESSION['admin_last_login'] ?? date('Y-m-d H:i:s')); ?></small>
            </div>
            <a href="<?= esc(appUrl('admin/logout.php')); ?>" class="btn btn-secondary btn-block">Logout</a>
        </aside>

        <div class="admin-content">
            <section class="admin-overview" id="overview">
                <div class="admin-cards">
                    <article class="glass-card admin-stat-card" data-reveal="up">
                        <span>Total Projects</span>
                        <strong id="dashboardProjectTotal"><?= (int) $stats['totalProjects']; ?></strong>
                    </article>
                    <article class="glass-card admin-stat-card" data-reveal="up">
                        <span>Total Messages</span>
                        <strong id="dashboardMessageTotal"><?= (int) $stats['totalMessages']; ?></strong>
                    </article>
                    <article class="glass-card admin-stat-card" data-reveal="up">
                        <span>Database Status</span>
                        <strong><?= DB_AVAILABLE ? 'Connected' : 'Offline'; ?></strong>
                    </article>
                </div>
            </section>

            <section class="project-manager glass-card" id="projectManager" data-reveal="up">
                <div class="section-heading section-heading-inline">
                    <div>
                        <p class="eyebrow">Project Manager</p>
                        <h2>Add or edit portfolio projects.</h2>
                    </div>
                    <button type="button" class="btn btn-secondary" id="resetProjectForm">New Project</button>
                </div>

                <form id="projectForm" class="admin-project-form" enctype="multipart/form-data">
                    <?= csrfField(); ?>
                    <input type="hidden" name="id" id="projectId">
                    <input type="hidden" name="current_image" id="projectCurrentImage">

                    <div class="admin-form-grid">
                        <div class="form-row">
                            <label for="projectTitle">Title</label>
                            <input type="text" id="projectTitle" name="title" maxlength="160" required>
                        </div>
                        <div class="form-row">
                            <label for="projectTechnologies">Technologies</label>
                            <input type="text" id="projectTechnologies" name="technologies" maxlength="255" placeholder="PHP, MySQL, JavaScript" required>
                        </div>
                        <div class="form-row admin-full">
                            <label for="projectDescription">Description</label>
                            <textarea id="projectDescription" name="description" rows="5" maxlength="2000" required></textarea>
                        </div>
                        <div class="form-row">
                            <label for="projectGithub">GitHub Link</label>
                            <input type="url" id="projectGithub" name="github_link" maxlength="255">
                        </div>
                        <div class="form-row">
                            <label for="projectDemo">Live Demo Link</label>
                            <input type="url" id="projectDemo" name="demo_link" maxlength="255">
                        </div>
                        <div class="form-row admin-full">
                            <label for="projectImage">Project Image</label>
                            <input type="file" id="projectImage" name="image" accept=".jpg,.jpeg,.png,.webp,.gif">
                            <small class="admin-field-hint">Recommended: JPG, PNG, GIF, or WEBP up to 2 MB.</small>
                            <div class="admin-image-preview hidden" id="adminImagePreview">
                                <span class="admin-image-label">Image Preview</span>
                                <img src="" alt="Project preview" id="adminImagePreviewImage">
                            </div>
                        </div>
                    </div>

                    <div class="admin-form-actions">
                        <button type="submit" class="btn btn-primary" id="projectSubmitButton">Save Project</button>
                        <p class="form-status" id="projectFormStatus"></p>
                    </div>
                </form>
            </section>

            <section class="admin-project-list glass-card" data-reveal="up">
                <div class="section-heading section-heading-inline">
                    <div>
                        <p class="eyebrow">Current Projects</p>
                        <h2>Live portfolio entries.</h2>
                    </div>
                </div>
                <div class="admin-project-cards" id="adminProjectList">
<?php foreach ($projects as $project): ?>
                    <article class="admin-project-card">
                        <div>
                            <h3><?= esc($project['title']); ?></h3>
                            <small class="admin-project-tech"><?= esc($project['technologies']); ?></small>
                            <p><?= esc($project['description']); ?></p>
                        </div>
                        <div class="admin-project-actions">
                            <button type="button" class="btn btn-secondary btn-small admin-edit-project" data-id="<?= (int) $project['id']; ?>">Edit</button>
                            <button type="button" class="btn btn-danger btn-small admin-delete-project" data-id="<?= (int) $project['id']; ?>">Delete</button>
                        </div>
                    </article>
<?php endforeach; ?>
                </div>
            </section>

            <section class="message-feed glass-card" id="messageFeed" data-reveal="up">
                <div class="section-heading section-heading-inline">
                    <div>
                        <p class="eyebrow">Recent Messages</p>
                        <h2>Latest contact form submissions.</h2>
                    </div>
                </div>
                <div class="message-list" id="adminMessageList">
<?php if (empty($messages)): ?>
                    <p class="empty-copy">No messages yet.</p>
<?php else: ?>
<?php foreach ($messages as $message): ?>
                    <article class="message-card">
                        <div class="message-topline">
                            <strong><?= esc($message['subject']); ?></strong>
                            <span><?= esc(date('M d, Y', strtotime($message['created_at']))); ?></span>
                        </div>
                        <p><?= esc($message['message']); ?></p>
                        <small><?= esc($message['name']); ?> | <?= esc($message['email']); ?></small>
                    </article>
<?php endforeach; ?>
<?php endif; ?>
                </div>
            </section>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
