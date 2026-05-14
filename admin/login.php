<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

if (isAdminLoggedIn()) {
    header('Location: ' . appUrl('admin/dashboard.php'));
    exit;
}

$loginError = '';
$rememberedUsername = $_COOKIE['portfolio_admin_user'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeText($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if (!validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $loginError = 'Security validation failed. Refresh the page and try again.';
    } elseif (isLoginLocked()) {
        $loginError = 'Too many failed login attempts. Try again in ' . remainingLoginLockoutSeconds() . ' seconds.';
    } elseif ($username === '' || $password === '') {
        $loginError = 'Username and password are required.';
    } elseif (!DB_AVAILABLE || !$pdo instanceof PDO) {
        $loginError = 'Database connection is unavailable. Import the SQL file and check config settings.';
    } else {
        $statement = $pdo->prepare('SELECT id, username, password FROM admins WHERE username = :username LIMIT 1');
        $statement->execute([':username' => $username]);
        $admin = $statement->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            clearLoginThrottle();
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_last_login'] = date('Y-m-d H:i:s');

            $secureCookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
            setcookie('portfolio_admin_user', $admin['username'], [
                'expires' => time() + (86400 * 30),
                'path' => '/',
                'secure' => $secureCookie,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);

            header('Location: ' . appUrl('admin/dashboard.php'));
            exit;
        }

        recordFailedLoginAttempt();
        $loginError = 'Invalid username or password.';
    }

    $rememberedUsername = $username;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#050814">
    <title>Admin Login | <?= esc(SITE_OWNER); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= esc(appUrl('assets/css/style.css')); ?>">
    <link rel="stylesheet" href="<?= esc(appUrl('assets/css/admin.css')); ?>">
</head>
<body class="admin-auth-body">
    <main class="admin-auth-shell">
        <section class="admin-auth-card glass-card">
            <p class="eyebrow">Administrator Access</p>
            <h1>Portfolio Control Panel</h1>
            <p class="admin-auth-copy">
                Sign in to manage projects, review incoming messages, and update the portfolio content.
            </p>

<?php if ($loginError !== ''): ?>
            <div class="admin-alert error"><?= esc($loginError); ?></div>
<?php endif; ?>

<?php if (!DB_AVAILABLE): ?>
            <div class="admin-alert warning">Database connection not detected. Update your credentials in <code>includes/config.php</code> after importing the SQL file.</div>
<?php endif; ?>

            <form method="post" class="admin-auth-form">
                <?= csrfField(); ?>
                <div class="form-row">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?= esc($rememberedUsername); ?>" autocomplete="username" required>
                </div>
                <div class="form-row">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>

            <div class="admin-auth-meta">
                <span>Default username: <strong><?= esc(DEFAULT_ADMIN_USERNAME); ?></strong></span>
                <span>Default password: <strong><?= esc(DEFAULT_ADMIN_PASSWORD); ?></strong></span>
            </div>

            <a href="<?= esc(appUrl('index.php')); ?>" class="text-link">Back to portfolio</a>
        </section>
    </main>
</body>
</html>
