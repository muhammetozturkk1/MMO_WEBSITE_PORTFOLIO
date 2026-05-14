<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$projects = dashboardProjects();
$messages = recentMessages();
$stats = dashboardStats();

$projectPayload = array_map(static function (array $project): array {
    return [
        'id' => (int) $project['id'],
        'title' => $project['title'],
        'description' => $project['description'],
        'technologies' => $project['technologies'],
        'github_link' => $project['github_link'],
        'demo_link' => $project['demo_link'],
        'image' => appUrl($project['image']),
    ];
}, $projects);

$messagePayload = array_map(static function (array $message): array {
    return [
        'id' => (int) $message['id'],
        'name' => $message['name'],
        'email' => $message['email'],
        'subject' => $message['subject'],
        'message' => $message['message'],
        'created_at' => $message['created_at'],
    ];
}, $messages);

jsonResponse([
    'success' => true,
    'stats' => $stats,
    'projects' => $projectPayload,
    'messages' => $messagePayload,
    'database' => DB_AVAILABLE,
]);
