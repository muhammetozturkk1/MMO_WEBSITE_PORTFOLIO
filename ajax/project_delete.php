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

if ($id < 1) {
    jsonResponse([
        'success' => false,
        'message' => 'Invalid project ID.',
    ], 422);
}

$statement = $pdo->prepare('SELECT image FROM projects WHERE id = :id LIMIT 1');
$statement->execute([':id' => $id]);
$project = $statement->fetch();

if (!$project) {
    jsonResponse([
        'success' => false,
        'message' => 'Project not found.',
    ], 404);
}

$deleteStatement = $pdo->prepare('DELETE FROM projects WHERE id = :id');
$deleteStatement->execute([':id' => $id]);
deleteUploadedProjectImage($project['image'] ?? null);

jsonResponse([
    'success' => true,
    'message' => 'Project deleted successfully.',
]);
