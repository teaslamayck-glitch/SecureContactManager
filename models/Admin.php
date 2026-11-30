<?php
/**
 * Admin model
 *
 * Handles the single admin account. Only read operations are
 * supported here: creating the admin account is done by the
 * local CLI script scripts/create_admin.php, because password
 * hashing must happen in PHP (password_hash()).
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Direct access is not allowed.');
}

class Admin
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Return the single admin account, or null if none exists yet.
     */
    public function findFirst(): ?array
    {
        $sql = 'SELECT id, username, password_hash
                FROM admins
                ORDER BY id
                LIMIT 1';

        $statement = $this->db->prepare($sql);
        $statement->execute();

        $admin = $statement->fetch();

        return $admin === false ? null : $admin;
    }

    /**
     * Return the admin row for a username, or null if unknown.
     */
    public function findByUsername(string $username): ?array
    {
        $sql = 'SELECT id, username, password_hash
                FROM admins
                WHERE username = :username';

        $statement = $this->db->prepare($sql);
        $statement->execute(['username' => $username]);

        $admin = $statement->fetch();

        return $admin === false ? null : $admin;
    }

    /**
     * Check login credentials and return the admin row on success,
     * or null on failure. The stored hash is checked with
     * password_verify(), never with a plain text comparison.
     */
    public function verifyLogin(string $username, string $password): ?array
    {
        $admin = $this->findByUsername($username);

        if ($admin !== null && password_verify($password, $admin['password_hash'])) {
            return $admin;
        }

        return null;
    }
}
