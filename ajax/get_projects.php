<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : null;
$projects = fetchProjects($limit);

$serialized = array_map(static function (array $project): array {
    return [
        'id' => (int) $project['id'],
        'title' => $project['title'],
        'description' => $project['description'],
        'technologies' => formatProjectTech($project['technologies']),
        'github_link' => $project['github_link'],
        'demo_link' => $project['demo_link'],
        'image' => appUrl($project['image']),
        'created_at' => $project['created_at'],
    ];
}, $projects);

jsonResponse([
    'success' => true,
    'projects' => $serialized,
    'database' => DB_AVAILABLE,
]);
