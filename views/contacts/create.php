<?php
/**
 * Add Contact page (view for ContactController::create).
 * Provided by controller: $contact (array), $errors (array).
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Direct access is not allowed.');
}
?>
<section class="form-card">
    <h1>Add Contact</h1>

    <?php if ($errors !== []): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php?route=contacts/create">
        <div class="form-field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" maxlength="100"
                   value="<?= htmlspecialchars($contact['name']) ?>">
        </div>

        <div class="form-field">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" maxlength="254"
                   value="<?= htmlspecialchars($contact['email']) ?>">
        </div>

        <div class="form-field">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" maxlength="25"
                   value="<?= htmlspecialchars($contact['phone']) ?>">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Save</button>
            <a class="btn btn-secondary" href="index.php?route=contacts">Cancel</a>
        </div>
    </form>
</section>
