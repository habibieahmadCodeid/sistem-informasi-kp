<?php

class Database
{
    private static $connection;

    public static function connect($configPath = __DIR__ . '/config.php')
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        if (!is_file($configPath)) {
            throw new RuntimeException('Konfigurasi database tidak ditemukan. Salin config.example.php menjadi config.php.');
        }

        $config = require $configPath;
        $db = $config['database'];
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $db['host'],
            $db['port'],
            $db['name'],
            $db['charset']
        );

        self::$connection = new PDO($dsn, $db['username'], $db['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        return self::$connection;
    }
}
