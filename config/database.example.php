<?php
/**
 * Database connection settings - EXAMPLE file.
 *
 * Copy this file to "database.local.php" and adjust the values
 * for your machine. Only "database.local.php" is read by the
 * application, and it is listed in .gitignore so your real
 * credentials are never committed to Git.
 *
 * Default values below match a standard XAMPP installation.
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Direct access is not allowed.');
}

return [
    'host'     => 'localhost',              // MySQL server (localhost in XAMPP)
    'name'     => 'secure_contact_manager', // Database name
    'username' => 'root',                   // Default XAMPP MySQL user
    'password' => '',                       // Default XAMPP MySQL password is empty
    'charset'  => 'utf8mb4',                // Full UTF-8 support
];
