<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

if (!DB_AVAILABLE || !$pdo instanceof PDO) {
    jsonResponse([
        'success' => false,
        'message' => 'Database connection unavailable.',
    ], 500);
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id < 1) {
    jsonResponse([
        'success' => false,
        'message' => 'Invalid project ID.',
    ], 422);
}

$statement = $pdo->prepare('SELECT id, title, description, technologies, github_link, demo_link, image FROM projects WHERE id = :id LIMIT 1');
$statement->execute([':id' => $id]);
$project = $statement->fetch();

if (!$project) {
    jsonResponse([
        'success' => false,
        'message' => 'Project not found.',
    ], 404);
}

jsonResponse([
    'success' => true,
    'project' => array_merge($project, [
        'image_url' => !empty($project['image']) ? appUrl((string) $project['image']) : '',
    ]),
]);
