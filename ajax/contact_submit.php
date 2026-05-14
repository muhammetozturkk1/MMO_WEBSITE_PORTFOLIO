<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse([
        'success' => false,
        'message' => 'Method not allowed.',
    ], 405);
}

requireCsrfToken();

$honeypot = sanitizeText($_POST['website'] ?? '');
$name = sanitizeText($_POST['name'] ?? '');
$email = sanitizeText($_POST['email'] ?? '');
$subject = sanitizeText($_POST['subject'] ?? '');
$message = sanitizeMultilineText($_POST['message'] ?? '');
$errors = [];

// Honeypot submissions are treated as successful no-ops to reduce automated spam noise.
if ($honeypot !== '') {
    jsonResponse([
        'success' => true,
        'message' => 'Your message has been sent successfully.',
    ]);
}

if (!canSubmitContactMessage()) {
    jsonResponse([
        'success' => false,
        'message' => 'Please wait a few seconds before sending another message.',
    ], 429);
}

if ($name === '') {
    $errors['name'] = 'Name is required.';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Enter a valid email address.';
}

if ($subject === '') {
    $errors['subject'] = 'Subject is required.';
}

if ($message === '') {
    $errors['message'] = 'Message is required.';
}

if (!empty($errors)) {
    jsonResponse([
        'success' => false,
        'message' => 'Please correct the highlighted fields.',
        'errors' => $errors,
    ], 422);
}

if (!DB_AVAILABLE || !$pdo instanceof PDO) {
    jsonResponse([
        'success' => false,
        'message' => 'Database connection is unavailable. Import the SQL file and configure your database credentials.',
    ], 500);
}

$statement = $pdo->prepare('INSERT INTO contacts (name, email, subject, message, created_at) VALUES (:name, :email, :subject, :message, NOW())');
$statement->execute([
    ':name' => $name,
    ':email' => $email,
    ':subject' => $subject,
    ':message' => $message,
]);
markContactMessageSubmitted();

jsonResponse([
    'success' => true,
    'message' => 'Your message has been sent successfully.',
]);
