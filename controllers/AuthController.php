<?php
/**
 * AuthController
 *
 * Handles admin login and logout with PHP sessions.
 * Only one admin account exists; there is no registration.
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Direct access is not allowed.');
}

class AuthController
{
    private Admin $adminModel;

    public function __construct()
    {
        $this->adminModel = new Admin();
    }

    /**
     * route=login - show the login form (GET) or sign in (POST).
     */
    public function login(): void
    {
        // Already signed in? Go straight to the contacts list.
        if (isset($_SESSION['admin_id'])) {
            $this->redirect('contacts');
        }

        $error    = '';
        $username = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $this->postString('username');
            $password = $this->postString('password');

            if ($username === '' || $password === '') {
                $error = 'Please enter username and password.';
            } else {
                $admin = $this->adminModel->verifyLogin($username, $password);

                if ($admin !== null) {
                    // Prevent session fixation: new session id after login
                    session_regenerate_id(true);

                    $_SESSION['admin_id']       = (int) $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];

                    $this->redirect('contacts');
                }

                // Same message for wrong user or wrong password
                $error = 'Invalid username or password.';
            }
        }

        $this->render('auth/login', [
            'error'    => $error,
            'username' => $username,
            'title'    => 'Login',
        ]);
    }

    /**
     * route=logout - end the admin session completely.
     */
    public function logout(): void
    {
        // Remove all session data
        $_SESSION = [];

        // Remove the session cookie as well (with the same
        // attributes used for the login cookie)
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $params['path'],
                'domain'   => $params['domain'],
                'secure'   => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => 'Lax',
            ]);
        }

        // Destroy the session on the server
        session_destroy();

        $this->redirect('contacts');
    }

    // ----------------------------------------------------------------
    // Private helpers
    // ----------------------------------------------------------------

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

    private function redirect(string $route): void
    {
        header('Location: index.php?route=' . $route);
        exit;
    }

    private function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $viewFile = __DIR__ . '/../views/' . $view . '.php';

        require __DIR__ . '/../views/layouts/main.php';
    }
}
