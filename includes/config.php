<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    $secureCookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secureCookie,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

const APP_NAME = 'MMO_WEBSITE_PORTFOLIO';
const SITE_OWNER = 'Muhammet Mustafa Ozturk';
const SITE_ROLE = 'Software Engineering Student';
const PORTFOLIO_LIVE_URL = 'http://muhammetozturk.infinityfreeapp.com';
const DB_HOST = 'localhost';
const DB_NAME = 'portfolio_db';
const DB_USER = 'root';
const DB_PASS = 'root';
const DEFAULT_ADMIN_USERNAME = 'admin';
const DEFAULT_ADMIN_PASSWORD = 'Admin@12345';
const CONTACT_RATE_LIMIT_SECONDS = 15;
const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_LOCKOUT_SECONDS = 600;
const PROJECT_IMAGE_MAX_BYTES = 2097152;

define('APP_PATH', dirname(__DIR__));
define('UPLOAD_PATH', APP_PATH . '/assets/images/projects');

// Detect the install path automatically so the same code works in XAMPP subfolders
// and on shared hosting where the portfolio is served from the domain root.
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$segments = array_values(array_filter(explode('/', trim($scriptName, '/'))));

if (!empty($segments)) {
    array_pop($segments);
}

if (!empty($segments) && in_array(end($segments), ['admin', 'ajax', 'includes'], true)) {
    array_pop($segments);
}

$appRoot = empty($segments) ? '' : '/' . implode('/', $segments);
define('APP_ROOT', $appRoot);

function appUrl(string $path = ''): string
{
    $normalized = ltrim($path, '/');

    if ($normalized === '') {
        return APP_ROOT === '' ? '/' : APP_ROOT . '/';
    }

    return (APP_ROOT === '' ? '' : APP_ROOT) . '/' . $normalized;
}

function getPDO(): ?PDO
{
    static $pdo = false;

    if ($pdo !== false) {
        return $pdo;
    }

    try {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $exception) {
        $pdo = null;
    }

    return $pdo;
}

function ensureDefaultAdmin(?PDO $pdo): void
{
    if (!$pdo instanceof PDO) {
        return;
    }

    try {
        // Auto-seed a default admin account for first-time setup on localhost/shared hosting.
        $tableCheck = $pdo->query("SHOW TABLES LIKE 'admins'");

        if (!$tableCheck || !$tableCheck->fetchColumn()) {
            return;
        }

        $count = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();

        if ($count > 0) {
            return;
        }

        $hash = password_hash(DEFAULT_ADMIN_PASSWORD, PASSWORD_DEFAULT);
        $statement = $pdo->prepare('INSERT INTO admins (username, password) VALUES (:username, :password)');
        $statement->execute([
            ':username' => DEFAULT_ADMIN_USERNAME,
            ':password' => $hash,
        ]);
    } catch (Throwable $exception) {
        return;
    }
}

$pdo = getPDO();
define('DB_AVAILABLE', $pdo instanceof PDO);

if (DB_AVAILABLE) {
    ensureDefaultAdmin($pdo);
}
