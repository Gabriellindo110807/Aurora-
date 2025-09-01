<?php
namespace App\Core;
use PDO, PDOException;
class DB {
    private static ?PDO $pdo = null;
    public static function conn(): PDO {
        if (self::$pdo === null) {
            $config = require __DIR__ . '/../../config/config.php';
            $db = $config['db'];
            $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset={$db['charset']}";
            try {
                self::$pdo = new PDO($dsn, $db['user'], $db['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                if (($config['app']['display_errors'] ?? false) === true) {
                    die('DB connection error: ' . $e->getMessage());
                }
                http_response_code(500);
                die('Internal server error');
            }
        }
        return self::$pdo;
    }
}
