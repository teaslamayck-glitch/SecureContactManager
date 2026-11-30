<?php
/**
 * Login page (view for AuthController::login).
 * Provided by controller: $error (string), $username (string).
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Direct access is not allowed.');
}
?>
<section class="form-card">
    <h1>Admin Login</h1>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Validation is done on the server (assignment requirement),
         so the form deliberately does not rely on HTML validation. -->
    <form method="post" action="index.php?route=login">
        <div class="form-field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50"
                   value="<?= htmlspecialchars($username) ?>">
        </div>

        <div class="form-field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" maxlength="100">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Login</button>
        </div>
    </form>
</section>
