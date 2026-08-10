<?php 

namespace App\Database;

use App\Config\Config;
use PDO;
use PDOException;

final class Database {

    private static ?PDO $pdo = null;

    private function __construct() {}

    public static function getConnection()
    {
        try {
          
            if(self::$pdo != null){
                return self::$pdo;
            } else {
                self::$pdo = new PDO(
                    "mysql:host=" . Config::DB_HOST . ";dbname=" . Config::DB_NAME,
                    Config::DB_USERNAME,
                    Config::DB_PASSWORD
                );
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                return self::$pdo;
            }
        } catch (PDOException $e) {
            dd("Gagal terhubung ke database " . $e->getMessage());
        }
    }
}