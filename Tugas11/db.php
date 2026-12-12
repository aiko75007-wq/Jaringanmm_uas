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
    $user = isset($parts['user']) ? urldecode($parts['user']) : 'root';
    $pass = isset($parts['pass']) ? urldecode($parts['pass']) : '';
    $db   = isset($parts['path']) ? ltrim($parts['path'], '/') : 'railway';
} else {
    $host = $getEnv(['MYSQLHOST', 'MYSQL_HOST'], 'localhost');
    $port = (int) $getEnv(['MYSQLPORT', 'MYSQL_PORT'], '3306');
    $user = $getEnv(['MYSQLUSER', 'MYSQL_USER'], 'root');
    $pass = $getEnv(['MYSQLPASSWORD', 'MYSQL_PASSWORD'], '');
    $db   = $getEnv(['MYSQLDATABASE', 'MYSQL_DATABASE'], $isRailway ? 'railway' : 'db_tugas11');
}

if ($isRailway) {
    // Di Railway, langsung konek ke database bawaan (MYSQLDATABASE, biasanya "railway")
    $conn = new mysqli($host, $user, $pass, $db, $port);
} else {
    // Di localhost XAMPP, buat db_tugas11 otomatis jika belum ada
    $conn = new mysqli($host, $user, $pass, '', $port);
    if (!$conn->connect_error) {
        $conn->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $conn->select_db($db);
    }
}

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Pastikan tabel items sudah tersedia
$conn->query("
    CREATE TABLE IF NOT EXISTS items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        judul VARCHAR(255) NOT NULL,
        deskripsi TEXT NULL,
        gambar VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");
?>
