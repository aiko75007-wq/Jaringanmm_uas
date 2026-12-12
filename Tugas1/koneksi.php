<?php

$getEnv = static function (array $keys, string $default = ''): string {
    foreach ($keys as $key) {
        $val = getenv($key);
        if ($val !== false && $val !== '') {
            return (string) $val;
        }
        if (!empty($_ENV[$key])) {
            return (string) $_ENV[$key];
        }
        if (!empty($_SERVER[$key])) {
            return (string) $_SERVER[$key];
        }
    }
    return $default;
};

$mysqlUrl = $getEnv(['MYSQL_URL', 'DATABASE_URL']);
$isRailway = ($mysqlUrl !== '' || $getEnv(['MYSQLHOST', 'MYSQL_HOST', 'RAILWAY_ENVIRONMENT']) !== '');

if ($mysqlUrl !== '') {
    $parts = parse_url($mysqlUrl);
    $host = $parts['host'] ?? 'localhost';
    $port = (int) ($parts['port'] ?? 3306);
    $username = isset($parts['user']) ? urldecode($parts['user']) : 'root';
    $password = isset($parts['pass']) ? urldecode($parts['pass']) : '';
    $dbname = isset($parts['path']) ? ltrim($parts['path'], '/') : 'railway';
} else {
    $host = $getEnv(['MYSQLHOST', 'MYSQL_HOST'], 'localhost');
    $port = (int) $getEnv(['MYSQLPORT', 'MYSQL_PORT'], '3306');
    $username = $getEnv(['MYSQLUSER', 'MYSQL_USER'], 'root');
    $password = $getEnv(['MYSQLPASSWORD', 'MYSQL_PASSWORD'], '');
    $dbname = $getEnv(['MYSQLDATABASE', 'MYSQL_DATABASE'], $isRailway ? 'railway' : 'multimedia_2');
}

try {
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5,
    ];

    if ($isRailway) {
        // Di Railway, database default (mis. "railway") sudah tersedia dari MYSQLDATABASE
        $pdo = new PDO(
            "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            $options
        );
    } else {
        // Di localhost XAMPP, buat database multimedia_2 otomatis jika belum ada
        $pdo = new PDO(
            "mysql:host=$host;port=$port;charset=utf8mb4",
            $username,
            $password,
            $options
        );
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$dbname`");
    }

    // Buat tabel assets jika belum ada
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS assets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(150) NOT NULL,
            file_name VARCHAR(255) NOT NULL,
            file_type VARCHAR(50) NOT NULL,
            file_size INT NOT NULL,
            upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
