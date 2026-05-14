<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function esc(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function pageIs(string $page, string $currentPage): bool
{
    return $page === $currentPage;
}

function bodyClass(string $page): string
{
    return 'page-' . preg_replace('/[^a-z0-9\-]/i', '-', strtolower($page));
}

function jsonResponse(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function sanitizeText(string $value): string
{
    $value = trim($value);
    return preg_replace('/\s+/', ' ', $value) ?? '';
}

function sanitizeMultilineText(string $value): string
{
    $value = trim($value);
    return preg_replace("/\r\n|\r|\n/", "\n", $value) ?? '';
}

function stringContains(string $haystack, string $needle): bool
{
    return $needle !== '' && strpos($haystack, $needle) !== false;
}

function stringStartsWith(string $haystack, string $needle): bool
{
    return $needle === '' || strncmp($haystack, $needle, strlen($needle)) === 0;
}

function requestOrigin(): string
{
    $forwardedProto = strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
    $isSecure = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (($_SERVER['SERVER_PORT'] ?? '') === '443') ||
        $forwardedProto === 'https'
    );

    $scheme = $isSecure ? 'https' : 'http';
    $fallbackHost = (string) parse_url(PORTFOLIO_LIVE_URL, PHP_URL_HOST);
    $host = $_SERVER['HTTP_HOST'] ?? $fallbackHost;

    return $scheme . '://' . $host;
}

function siteUrl(string $path = ''): string
{
    return rtrim(requestOrigin(), '/') . appUrl($path);
}

function currentCanonicalUrl(): string
{
    $requestPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? appUrl('index.php'), PHP_URL_PATH);

    if ($requestPath === '') {
        $requestPath = appUrl('index.php');
    }

    return rtrim(requestOrigin(), '/') . $requestPath;
}

function ensureCsrfToken(): void
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

function csrfToken(): string
{
    ensureCsrfToken();
    return (string) $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . esc(csrfToken()) . '">';
}

function validateCsrfToken(?string $token): bool
{
    if (!is_string($token) || $token === '' || empty($_SESSION['csrf_token'])) {
        return false;
    }

    return hash_equals((string) $_SESSION['csrf_token'], $token);
}

function requireCsrfToken(): void
{
    if (!validateCsrfToken($_POST['csrf_token'] ?? null)) {
        jsonResponse([
            'success' => false,
            'message' => 'Security validation failed. Refresh the page and try again.',
        ], 419);
    }
}

function isLoginLocked(): bool
{
    return isset($_SESSION['login_lock_until']) && time() < (int) $_SESSION['login_lock_until'];
}

function remainingLoginLockoutSeconds(): int
{
    if (!isset($_SESSION['login_lock_until'])) {
        return 0;
    }

    return max(0, (int) $_SESSION['login_lock_until'] - time());
}

function recordFailedLoginAttempt(): void
{
    $attempts = ((int) ($_SESSION['login_attempts'] ?? 0)) + 1;
    $_SESSION['login_attempts'] = $attempts;

    if ($attempts >= LOGIN_MAX_ATTEMPTS) {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['login_lock_until'] = time() + LOGIN_LOCKOUT_SECONDS;
    }
}

function clearLoginThrottle(): void
{
    unset($_SESSION['login_attempts'], $_SESSION['login_lock_until']);
}

function canSubmitContactMessage(): bool
{
    $lastSentAt = (int) ($_SESSION['contact_last_sent_at'] ?? 0);
    return $lastSentAt === 0 || (time() - $lastSentAt) >= CONTACT_RATE_LIMIT_SECONDS;
}

function markContactMessageSubmitted(): void
{
    $_SESSION['contact_last_sent_at'] = time();
}

function detectMimeType(string $filePath): ?string
{
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo !== false) {
            $mimeType = finfo_file($finfo, $filePath) ?: null;
            finfo_close($finfo);
            if (is_string($mimeType)) {
                return $mimeType;
            }
        }
    }

    if (function_exists('mime_content_type')) {
        $mimeType = mime_content_type($filePath);
        if (is_string($mimeType)) {
            return $mimeType;
        }
    }

    $imageInfo = @getimagesize($filePath);
    return is_array($imageInfo) && isset($imageInfo['mime']) ? (string) $imageInfo['mime'] : null;
}

function isAdminLoggedIn(): bool
{
    return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_username']);
}

function requireAdmin(): void
{
    if (!isAdminLoggedIn()) {
        if (stringContains((string) ($_SERVER['SCRIPT_NAME'] ?? ''), '/ajax/')) {
            jsonResponse([
                'success' => false,
                'message' => 'Authentication required.',
            ], 401);
        }

        header('Location: ' . appUrl('admin/login.php'));
        exit;
    }
}

function formatProjectTech(string $technologies): array
{
    $items = array_map('trim', explode(',', $technologies));
    return array_values(array_filter($items, static function ($item): bool {
        return $item !== '';
    }));
}

function normalizeFileName(string $fileName): string
{
    $fileName = preg_replace('/[^a-zA-Z0-9\.\-_]/', '-', $fileName) ?? 'project-image';
    $fileName = trim($fileName, '-');

    return $fileName === '' ? 'project-image' : strtolower($fileName);
}

function storeProjectImage(array $file, ?string $currentImage = null): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $currentImage;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return null;
    }

    if (($file['size'] ?? 0) > PROJECT_IMAGE_MAX_BYTES) {
        return null;
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    $mimeType = detectMimeType($file['tmp_name']);

    if (!isset($allowed[$mimeType])) {
        return null;
    }

    if (!is_dir(UPLOAD_PATH)) {
        mkdir(UPLOAD_PATH, 0775, true);
    }

    $extension = $allowed[$mimeType];
    $baseName = normalizeFileName(pathinfo($file['name'], PATHINFO_FILENAME));
    $targetName = 'upload-' . bin2hex(random_bytes(8)) . '-' . $baseName . '.' . $extension;
    $targetPath = UPLOAD_PATH . '/' . $targetName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return null;
    }

    if ($currentImage && stringStartsWith($currentImage, 'assets/images/projects/upload-')) {
        $oldPath = APP_PATH . '/' . $currentImage;
        if (is_file($oldPath)) {
            unlink($oldPath);
        }
    }

    return 'assets/images/projects/' . $targetName;
}

function deleteUploadedProjectImage(?string $imagePath): void
{
    if (!$imagePath || !stringStartsWith($imagePath, 'assets/images/projects/upload-')) {
        return;
    }

    $fullPath = APP_PATH . '/' . $imagePath;
    if (is_file($fullPath)) {
        unlink($fullPath);
    }
}

function defaultProjects(): array
{
    // Fallback data keeps the UI demonstrable before MySQL is configured in XAMPP/shared hosting.
    return [
        [
            'id' => 1,
            'title' => 'HealthTrack Database Project',
            'description' => 'A patient-focused records and analytics platform designed to improve data visibility for appointments, treatment plans, and longitudinal healthcare tracking.',
            'technologies' => 'MySQL, PHP, Bootstrap',
            'github_link' => 'https://github.com/muhammetozturkk1',
            'demo_link' => '#',
            'image' => 'assets/images/projects/sample-healthtrack.svg',
            'created_at' => date('Y-m-d H:i:s', strtotime('-120 days')),
        ],
        [
            'id' => 2,
            'title' => 'Merch Index System (MIX)',
            'description' => 'A relational database system for a multi-brand fashion retailer, built to manage inventory, suppliers, stores, employees, and customer purchases through structured tables and reporting workflows.',
            'technologies' => 'MySQL, PHP',
            'github_link' => 'https://github.com/muhammetozturkk1',
            'demo_link' => '#',
            'image' => 'assets/images/projects/sample-mix.svg',
            'created_at' => date('Y-m-d H:i:s', strtotime('-90 days')),
        ],
        [
            'id' => 3,
            'title' => 'Arduino Calculator',
            'description' => 'An embedded systems project that combines keypad input, LCD output, and logic processing to deliver a functional calculator experience on Arduino hardware.',
            'technologies' => 'C++, Arduino',
            'github_link' => 'https://github.com/muhammetozturkk1',
            'demo_link' => '#',
            'image' => 'assets/images/projects/sample-arduino.svg',
            'created_at' => date('Y-m-d H:i:s', strtotime('-75 days')),
        ],
        [
            'id' => 4,
            'title' => 'OMNeT++ Lab',
            'description' => 'A network simulation lab focused on packet flow behavior, topology modeling, and performance observations using OMNeT++ scenarios.',
            'technologies' => 'OMNeT++, C++',
            'github_link' => 'https://github.com/muhammetozturkk1',
            'demo_link' => '#',
            'image' => 'assets/images/projects/sample-omnet.svg',
            'created_at' => date('Y-m-d H:i:s', strtotime('-60 days')),
        ],
        [
            'id' => 5,
            'title' => 'CTF Cybersecurity Work',
            'description' => 'A collection of capture-the-flag exercises covering enumeration, privilege escalation, web security, and Linux-based offensive security workflows.',
            'technologies' => 'Kali Linux, Python, Security',
            'github_link' => 'https://github.com/muhammetozturkk1',
            'demo_link' => '#',
            'image' => 'assets/images/projects/sample-ctf.svg',
            'created_at' => date('Y-m-d H:i:s', strtotime('-45 days')),
        ],
        [
            'id' => 6,
            'title' => 'Portfolio Administration Console',
            'description' => 'A lightweight content management panel for portfolio projects with secure authentication, upload handling, and asynchronous CRUD workflows.',
            'technologies' => 'PHP, MySQL, AJAX',
            'github_link' => 'https://github.com/muhammetozturkk1',
            'demo_link' => PORTFOLIO_LIVE_URL,
            'image' => 'assets/images/projects/sample-healthtrack.svg',
            'created_at' => date('Y-m-d H:i:s', strtotime('-30 days')),
        ],
    ];
}

function fetchProjects(?int $limit = null): array
{
    global $pdo;

    if (!DB_AVAILABLE || !$pdo instanceof PDO) {
        $projects = defaultProjects();
        return $limit ? array_slice($projects, 0, $limit) : $projects;
    }

    $sql = 'SELECT id, title, description, technologies, github_link, demo_link, image, created_at FROM projects ORDER BY created_at DESC, id DESC';

    if ($limit !== null) {
        $sql .= ' LIMIT ' . max(1, (int) $limit);
    }

    $statement = $pdo->query($sql);
    return $statement->fetchAll();
}

function dashboardStats(): array
{
    global $pdo;

    if (!DB_AVAILABLE || !$pdo instanceof PDO) {
        return [
            'totalProjects' => count(defaultProjects()),
            'totalMessages' => 0,
        ];
    }

    return [
        'totalProjects' => (int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn(),
        'totalMessages' => (int) $pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn(),
    ];
}

function recentMessages(int $limit = 5): array
{
    global $pdo;

    if (!DB_AVAILABLE || !$pdo instanceof PDO) {
        return [];
    }

    $statement = $pdo->prepare('SELECT id, name, email, subject, message, created_at FROM contacts ORDER BY created_at DESC LIMIT :limit');
    $statement->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
    $statement->execute();

    return $statement->fetchAll();
}

function dashboardProjects(): array
{
    return fetchProjects();
}
