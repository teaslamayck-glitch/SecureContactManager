<?php
/**
 * ContactController
 *
 * Handles all contact pages: list, create, edit, delete.
 * The list page is public; every write operation checks the
 * admin session first (server-side access control, not just
 * hidden buttons).
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Direct access is not allowed.');
}

class ContactController
{
    private Contact $contactModel;

    public function __construct()
    {
        $this->contactModel = new Contact();
    }

    /**
     * route=contacts - public list of all contacts.
     */
    public function index(): void
    {
        $contacts = $this->contactModel->getAll();

        $this->render('contacts/index', [
            'contacts' => $contacts,
            'title'    => 'Contacts',
        ]);
    }

    /**
     * route=contacts/create - show the form (GET) or save a new
     * contact (POST). Login required.
     */
    public function create(): void
    {
        $this->requireLogin();

        $contact = ['name' => '', 'email' => '', 'phone' => ''];
        $errors  = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Read raw input, clean spaces, validate on the server.
            // Non-string values (crafted array fields) count as empty.
            $contact = [
                'name'  => $this->postString('name'),
                'email' => $this->postString('email'),
                'phone' => $this->postString('phone'),
            ];

            $errors = $this->validateContact($contact);

            if ($errors === []) {
                $this->contactModel->create($contact);
                $this->redirect('contacts');
            }
        }

        $this->render('contacts/create', [
            'contact' => $contact,
            'errors'  => $errors,
            'title'   => 'Add Contact',
        ]);
    }

    /**
     * route=contacts/edit&id=N - show the edit form (GET) or save
     * changes (POST). Login required. The record must exist.
     */
    public function edit(): void
    {
        $this->requireLogin();

        $id = $this->getRequestedId();

        if ($id === 0) {
            $this->notFound('Invalid contact id.');
        }

        $contact = $this->contactModel->getById($id);

        if ($contact === null) {
            $this->notFound('Contact not found.');
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $contact = array_merge($contact, [
                'name'  => $this->postString('name'),
                'email' => $this->postString('email'),
                'phone' => $this->postString('phone'),
            ]);

            $errors = $this->validateContact($contact);

            if ($errors === []) {
                $this->contactModel->update($id, $contact);
                $this->redirect('contacts');
            }
        }

        $this->render('contacts/edit', [
            'contact' => $contact,
            'errors'  => $errors,
            'title'   => 'Edit Contact',
        ]);
    }

    /**
     * route=contacts/delete (POST only) - delete a contact.
     * Login required. A GET request never deletes anything.
     */
    public function delete(): void
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $this->getRequestedId();

            // Make sure the record exists before deleting
            if ($id !== 0 && $this->contactModel->getById($id) !== null) {
                $this->contactModel->delete($id);
            }
        }

        $this->redirect('contacts');
    }

    // ----------------------------------------------------------------
    // Private helpers
    // ----------------------------------------------------------------

    /**
     * Server-side access control for write operations.
     */
    private function requireLogin(): void
    {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('login');
        }
    }

    /**
     * Read a trimmed POST field. Values that are not strings
     * (for example array fields sent by crafted requests) are
     * treated as empty input.
     */
    private function postString(string $key): string
    {
        $value = $_POST[$key] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    /**
     * Read and validate an id coming from POST (form) or GET (URL).
     * Returns 0 when the id is missing or invalid.
     */
    private function getRequestedId(): int
    {
        $raw = $_POST['id'] ?? $_GET['id'] ?? 0;

        $id = filter_var($raw, FILTER_VALIDATE_INT);

        return ($id === false || $id <= 0) ? 0 : (int) $id;
    }

    /**
     * Server-side validation of the contact form fields.
     * Returns a list of readable error messages (empty = valid).
     */
    private function validateContact(array $contact): array
    {
        $errors = [];

        // name: required, max 100 characters (matches VARCHAR(100))
        if ($contact['name'] === '') {
            $errors[] = 'Name is required.';
        } elseif (mb_strlen($contact['name']) > 100) {
            $errors[] = 'Name must be 100 characters or less.';
        }

        // email: required, valid format, max 254 characters
        if ($contact['email'] === '') {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($contact['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif (mb_strlen($contact['email']) > 254) {
            $errors[] = 'Email must be 254 characters or less.';
        }

        // phone: required, max 25 characters, digits/+/space/-/()
        if ($contact['phone'] === '') {
            $errors[] = 'Phone is required.';
        } elseif (mb_strlen($contact['phone']) > 25) {
            $errors[] = 'Phone must be 25 characters or less.';
        } elseif (!preg_match('/^[0-9+()\s-]{1,25}$/', $contact['phone'])) {
            $errors[] = 'Phone may only contain digits, spaces, +, - and ().';
        }

        return $errors;
    }

    /**
     * Redirect to a route and stop the script.
     */
    private function redirect(string $route): void
    {
        header('Location: index.php?route=' . $route);
        exit;
    }

    /**
     * Render a view inside the shared layout.
     */
    private function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $viewFile = __DIR__ . '/../views/' . $view . '.php';

        require __DIR__ . '/../views/layouts/main.php';
    }

    /**
     * Show the 404 page for a bad id or a missing record.
     */
    private function notFound(string $message): void
    {
        http_response_code(404);

        $title = 'Not Found';

        $viewFile = __DIR__ . '/../views/404.php';
        require __DIR__ . '/../views/layouts/main.php';
        exit;
    }
}
