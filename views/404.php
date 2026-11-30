<?php
/**
 * 404 page - used by the router for unknown routes and by
 * ContactController for an invalid or missing contact id.
 * Provided by caller: $message (string, optional).
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Direct access is not allowed.');
}
?>
<section class="form-card">
    <h1>404 - Not Found</h1>

    <p><?= htmlspecialchars($message ?? 'The page you requested could not be found.') ?></p>

    <a class="btn" href="index.php?route=contacts">Back to Contacts</a>
</section>
