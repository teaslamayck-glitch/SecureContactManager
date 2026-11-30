<?php
/**
 * Contacts list page (view for ContactController::index).
 * This is the public page shown in the week 5 progress check.
 * Provided by controller: $contacts (array).
 *
 * Viewing is public; Add/Edit/Delete controls are shown only to
 * the logged-in admin. The real protection is in the controller.
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Direct access is not allowed.');
}
?>
<section>
    <div class="page-head">
        <h1>Contacts</h1>
        <?php if ($isLoggedIn): ?>
            <a class="btn" href="index.php?route=contacts/create">+ Add Contact</a>
        <?php endif; ?>
    </div>

    <?php if ($contacts === []): ?>
        <p class="empty-message">No contacts found.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Created At</th>
                        <?php if ($isLoggedIn): ?>
                            <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contacts as $contact): ?>
                        <tr>
                            <td><?= (int) $contact['id'] ?></td>
                            <td><?= htmlspecialchars($contact['name']) ?></td>
                            <td><?= htmlspecialchars($contact['email']) ?></td>
                            <td><?= htmlspecialchars($contact['phone']) ?></td>
                            <td><?= htmlspecialchars($contact['created_at']) ?></td>
                            <?php if ($isLoggedIn): ?>
                                <td class="actions-cell">
                                    <a class="btn btn-small"
                                       href="index.php?route=contacts/edit&amp;id=<?= (int) $contact['id'] ?>">
                                        Edit
                                    </a>
                                    <!-- Delete is a POST form, never a plain GET link -->
                                    <form class="inline-form" method="post"
                                          action="index.php?route=contacts/delete">
                                        <input type="hidden" name="id"
                                               value="<?= (int) $contact['id'] ?>">
                                        <button type="submit" class="btn btn-small btn-danger">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
