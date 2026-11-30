<?php
/**
 * Shared layout (header + footer) used by every page.
 * The controller's render() sets $viewFile and view data before
 * including this file. All dynamic output is escaped.
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Direct access is not allowed.');
}

$isLoggedIn = isset($_SESSION['admin_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Secure Contact Manager') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="index.php?route=contacts">Contact Manager</a>
            <nav>
                <a href="index.php?route=contacts">Contacts</a>
                <?php if ($isLoggedIn): ?>
                    <span class="user-label">
                        <?= htmlspecialchars($_SESSION['admin_username'] ?? '') ?>
                    </span>
                    <a href="index.php?route=logout">Logout</a>
                <?php else: ?>
                    <a href="index.php?route=login">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php require $viewFile; ?>
    </main>

    <footer class="site-footer">
        <p>SENG 494 - Assignment 1 - Secure Contact Manager</p>
    </footer>
</body>
</html>
