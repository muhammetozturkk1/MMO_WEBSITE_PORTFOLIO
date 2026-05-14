<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'Portfolio';
$pageDescription = $pageDescription ?? 'Software Engineering student portfolio';
$currentPage = $currentPage ?? 'home';
$extraStyles = $extraStyles ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= esc($pageDescription); ?>">
    <meta name="theme-color" content="#050814">
    <meta name="robots" content="index,follow">
    <meta property="og:title" content="<?= esc($pageTitle); ?> | <?= esc(SITE_OWNER); ?>">
    <meta property="og:description" content="<?= esc($pageDescription); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= esc(currentCanonicalUrl()); ?>">
    <link rel="canonical" href="<?= esc(currentCanonicalUrl()); ?>">
    <title><?= esc($pageTitle); ?> | <?= esc(SITE_OWNER); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= esc(appUrl('assets/css/style.css')); ?>">
<?php foreach ($extraStyles as $style): ?>
    <link rel="stylesheet" href="<?= esc($style); ?>">
<?php endforeach; ?>
</head>
<body class="<?= esc(bodyClass($currentPage)); ?>" data-page="<?= esc($currentPage); ?>" data-app-root="<?= esc(APP_ROOT); ?>">
    <div class="loading-screen" id="loadingScreen">
        <div class="loading-grid"></div>
        <div class="loading-copy">
            <span class="loading-label">Initializing Portfolio</span>
            <strong class="loading-name">Muhammet Mustafa Ozturk</strong>
        </div>
    </div>

    <button class="scroll-top" id="scrollTop" aria-label="Scroll to top">
        <span></span>
    </button>

    <div class="notification-stack" id="notificationStack" aria-live="polite" aria-atomic="true"></div>

    <header class="site-header" id="siteHeader">
        <nav class="navbar container">
            <a href="<?= esc(appUrl('index.php')); ?>" class="brand-mark">
                <span class="brand-icon"></span>
                <span class="brand-copy">
                    <strong>MMO</strong>
                    <small>Software Engineer</small>
                </span>
            </a>

            <button class="nav-toggle" id="navToggle" aria-label="Open navigation" aria-expanded="false">
                <span></span>
                <span></span>
            </button>

            <div class="nav-links" id="navLinks">
                <a href="<?= esc(appUrl('index.php')); ?>" class="<?= pageIs('home', $currentPage) ? 'active' : ''; ?>">Home</a>
                <a href="<?= esc(appUrl('about.php')); ?>" class="<?= pageIs('about', $currentPage) ? 'active' : ''; ?>">About</a>
                <a href="<?= esc(appUrl('skills.php')); ?>" class="<?= pageIs('skills', $currentPage) ? 'active' : ''; ?>">Skills</a>
                <a href="<?= esc(appUrl('projects.php')); ?>" class="<?= pageIs('projects', $currentPage) ? 'active' : ''; ?>">Projects</a>
                <a href="<?= esc(appUrl('contact.php')); ?>" class="<?= pageIs('contact', $currentPage) ? 'active' : ''; ?>">Contact</a>
                <a href="<?= esc(appUrl('admin/login.php')); ?>" class="nav-admin">Admin</a>
            </div>
        </nav>
    </header>

    <main class="site-main">
