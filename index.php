<?php
/**
 * index.php - Front Controller
 *
 * Single entry point of the application. Every request goes
 * through this file, which:
 *   1. starts the session with secure cookie settings,
 *   2. loads the project classes,
 *   3. maps the requested route to one controller action
 *      (whitelist only - unknown routes get a 404 page).
 */

define('APP_RUNNING', true);

// Session cookie: HttpOnly (not readable from JavaScript) and
// SameSite=Lax (basic CSRF hardening)
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// Load project files (no autoloader or framework needed)
require __DIR__ . '/models/Database.php';
require __DIR__ . '/models/Contact.php';
require __DIR__ . '/models/Admin.php';
require __DIR__ . '/controllers/ContactController.php';
require __DIR__ . '/controllers/AuthController.php';

// The requested route, e.g. index.php?route=contacts/create
$route = $_GET['route'] ?? 'contacts';

switch ($route) {
    case 'contacts':
        (new ContactController())->index();
        break;

    case 'contacts/create':
        (new ContactController())->create();
        break;

    case 'contacts/edit':
        (new ContactController())->edit();
        break;

    case 'contacts/delete':
        (new ContactController())->delete();
        break;

    case 'login':
        (new AuthController())->login();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    default:
        // Unknown route: 404 page
        http_response_code(404);

        $title   = 'Page Not Found';
        $message = 'The page you requested does not exist.';

        $viewFile = __DIR__ . '/views/404.php';
        require __DIR__ . '/views/layouts/main.php';
}
