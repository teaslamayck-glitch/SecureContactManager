<?php
/**
 * scripts/create_admin.php
 *
 * Creates the single admin account from the command line, or
 * resets its password if the account already exists (the
 * project uses exactly one admin, as required by the assignment).
 *
 * Run it from the project root folder:
 *
 *   Windows XAMPP: C:\xampp\php\php.exe scripts\create_admin.php
 *   Linux/Mac:     php scripts/create_admin.php
 *
 * The password is hashed with password_hash() and only the hash
 * is stored in the database. The clear password is never saved
 * in any file.
 */

define('APP_RUNNING', true);

// Allow command line usage only
if (PHP_SAPI !== 'cli') {
    exit('This script can only be run from the command line.' . PHP_EOL);
}

require __DIR__ . '/../models/Database.php';
require __DIR__ . '/../models/Admin.php';

// Small helper because readline() is not available on Windows
function read_input(string $prompt): string
{
    echo $prompt;
    return trim((string) fgets(STDIN));
}

echo "=== Secure Contact Manager - Admin setup ===" . PHP_EOL;
echo "The password is stored as a hash only (password_hash)." . PHP_EOL . PHP_EOL;

$pdo  = Database::getConnection();
$admin = new Admin();

try {
    $existing = $admin->findFirst();

    if ($existing !== null) {
        // One admin already exists: reset its password, keep the account
        echo 'Admin "' . $existing['username'] . '" already exists.' . PHP_EOL;
        echo 'Enter a NEW password for this account (min 8 characters):' . PHP_EOL;

        $password = read_input('Password: ');

        if (strlen($password) < 8) {
            exit('Error: password must be at least 8 characters.' . PHP_EOL);
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $statement = $pdo->prepare(
            'UPDATE admins SET password_hash = :password_hash WHERE id = :id'
        );
        $statement->execute([
            'password_hash' => $passwordHash,
            'id'            => (int) $existing['id'],
        ]);

        echo 'Password updated for admin "' . $existing['username'] . '".' . PHP_EOL;
        echo 'You can now log in at index.php?route=login' . PHP_EOL;
        exit(0);
    }

    // No admin yet: ask for a username and a password
    $username = read_input('Username: ');

    if ($username === '') {
        exit('Error: username is required.' . PHP_EOL);
    }

    if (mb_strlen($username) > 50) {
        exit('Error: username must be 50 characters or less.' . PHP_EOL);
    }

    $password = read_input('Password (min 8 characters, typed visibly): ');

    if (strlen($password) < 8) {
        exit('Error: password must be at least 8 characters.' . PHP_EOL);
    }

    // Hash the password with PHP's standard algorithm
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    if ($passwordHash === false) {
        exit('Error: could not hash the password.' . PHP_EOL);
    }

    $statement = $pdo->prepare(
        'INSERT INTO admins (username, password_hash) VALUES (:username, :password_hash)'
    );
    $statement->execute([
        'username'      => $username,
        'password_hash' => $passwordHash,
    ]);

    echo 'Admin "' . $username . '" created successfully.' . PHP_EOL;
    echo 'You can now log in at index.php?route=login' . PHP_EOL;
} catch (PDOException $exception) {
    exit('Database error: ' . $exception->getMessage() . PHP_EOL);
}
