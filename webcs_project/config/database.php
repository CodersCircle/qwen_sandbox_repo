<?php
// ===== DATABASE CONFIG — XAMPP/Zenvix (MySQL) =====
// SQLite abhi bhi fallback ke roop mein available hai.
// MySQL use karne ke liye DB_TYPE = 'mysql' rakho.
declare(strict_types=1);

const DB_TYPE = 'mysql';            // 'mysql' (XAMPP/Zenvix) ya 'sqlite'

const MYSQL_HOST = '127.0.0.1';
const MYSQL_PORT = '3306';
const MYSQL_DB   = 'webcs';         // phpMyAdmin me ye naam ka DB banao + schema_mysql.sql import karo
const MYSQL_USER = 'root';          // Zenvix/XAMPP default root
const MYSQL_PASS = '';              // default blank password

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $opts = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,   // real prepared statements = SQLi safe
    ];

    if (DB_TYPE === 'mysql') {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                       MYSQL_HOST, MYSQL_PORT, MYSQL_DB);
        $pdo = new PDO($dsn, MYSQL_USER, MYSQL_PASS, $opts);
    } else {
        $dbPath = __DIR__ . '/../database/webcs.sqlite';
        $pdo = new PDO('sqlite:' . $dbPath, null, null, $opts);
        $pdo->exec('PRAGMA journal_mode=WAL');
        $pdo->exec('PRAGMA foreign_keys=ON');
    }
    return $pdo;
}
