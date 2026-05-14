<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse([
        'success' => false,
        'message' => 'Method not allowed.',
    ], 405);
}

requireCsrfToken();

if (!DB_AVAILABLE || !$pdo instanceof PDO) {
    jsonResponse([
        'success' => false,
        'message' => 'Database connection unavailable.',
    ], 500);
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$title = sanitizeText($_POST['title'] ?? '');
$description = sanitizeMultilineText($_POST['description'] ?? '');
$technologies = sanitizeText($_POST['technologies'] ?? '');
$githubLink = sanitizeText($_POST['github_link'] ?? '');
$demoLink = sanitizeText($_POST['demo_link'] ?? '');
$currentImage = sanitizeText($_POST['current_image'] ?? '');
$errors = [];

if ($title === '') {
    $errors['title'] = 'Title is required.';
}

if ($description === '') {
    $errors['description'] = 'Description is required.';
}

if ($technologies === '') {
    $errors['technologies'] = 'Technologies are required.';
}

if ($githubLink !== '' && !filter_var($githubLink, FILTER_VALIDATE_URL)) {
    $errors['github_link'] = 'GitHub link must be a valid URL.';
}

if ($demoLink !== '' && !filter_var($demoLink, FILTER_VALIDATE_URL)) {
    $errors['demo_link'] = 'Live demo link must be a valid URL.';
}

if (!empty($errors)) {
    jsonResponse([
        'success' => false,
        'message' => 'Please correct the project form.',
        'errors' => $errors,
    ], 422);
}

$storedImage = $currentImage;

if (isset($_FILES['image'])) {
    $storedImage = storeProjectImage($_FILES['image'], $currentImage);

    if ($storedImage === null) {
        jsonResponse([
            'success' => false,
            'message' => 'Project image upload failed. Use JPG, PNG, GIF, or WEBP up to 2 MB.',
        ], 422);
    }
}

if ($storedImage === '' || $storedImage === null) {
    $storedImage = 'assets/images/projects/sample-mix.svg';
}

if ($id > 0) {
    $statement = $pdo->prepare('UPDATE projects SET title = :title, description = :description, technologies = :technologies, github_link = :github_link, demo_link = :demo_link, image = :image WHERE id = :id');
    $statement->execute([
        ':title' => $title,
        ':description' => $description,
        ':technologies' => $technologies,
        ':github_link' => $githubLink,
        ':demo_link' => $demoLink,
        ':image' => $storedImage,
        ':id' => $id,
    ]);
} else {
    $statement = $pdo->prepare('INSERT INTO projects (title, description, technologies, github_link, demo_link, image, created_at) VALUES (:title, :description, :technologies, :github_link, :demo_link, :image, NOW())');
    $statement->execute([
        ':title' => $title,
        ':description' => $description,
        ':technologies' => $technologies,
        ':github_link' => $githubLink,
        ':demo_link' => $demoLink,
        ':image' => $storedImage,
    ]);
}

jsonResponse([
    'success' => true,
    'message' => $id > 0 ? 'Project updated successfully.' : 'Project created successfully.',
]);
