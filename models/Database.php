<?php
/**
 * Database
 *
 * Central PDO connection used by all models (one shared
 * connection instead of repeating connection code in every
 * model or controller).
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Direct access is not allowed.');
}

class Database
{
    /** @var PDO|null Shared PDO connection */
    private static ?PDO $connection = null;

    /**
     * Return the shared PDO connection and create it on first use.
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $configFile = __DIR__ . '/../config/database.local.php';

            if (!is_file($configFile)) {
                die('Database config file not found. Copy config/database.example.php '
                    . 'to config/database.local.php and adjust it.');
            }

            $config = require $configFile;

            // MySQL DSN with utf8mb4 encoding
            $dsn = 'mysql:host=' . $config['host']
                 . ';dbname=' . $config['name']
                 . ';charset=' . $config['charset'];

            try {
                self::$connection = new PDO($dsn, $config['username'], $config['password'], [
                    // Throw exceptions on database errors
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    // fetch() and fetchAll() return associative arrays
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    // Use real prepared statements on the MySQL server
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $exception) {
                // Log the real error for the developer, show a generic
                // message to the user (no credentials or SQL are exposed)
                error_log('Database connection failed: ' . $exception->getMessage());
                die('Could not connect to the database. Check config/database.local.php '
                    . 'and make sure MySQL is running.');
            }
        }

        return self::$connection;
    }
}
