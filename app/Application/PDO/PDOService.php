<?php

namespace App\Application\PDO;

use Exception;
use PDO;

class PDOService
{
    private static ?PDO    $pdo      = null;
    private static ?string $dsn      = null;
    private static ?string $user     = null;
    private static ?string $password = null;
    private static array   $options  = [];

    private function __construct() {}

    public static function configure(string $dsn, string $user, string $password, array $options = []): void
    {
        self::$dsn      = $dsn;
        self::$user     = $user;
        self::$password = $password;
        self::$options  = $options;
    }

    /**
     * @throws Exception
     */
    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            if (self::$dsn === null || self::$user === null || self::$password === null) {
                throw new Exception('Database connection parameters not set.');
            }

            $defaultOptions = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $options = self::$options + $defaultOptions;

            self::$pdo = new PDO(self::$dsn, self::$user, self::$password, $options);
        }

        return self::$pdo;
    }
}