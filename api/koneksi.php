<?php
$host = trim($_ENV['DB_HOST'] ?? $_SERVER['DB_HOST'] ?? getenv('DB_HOST') ?: 'aws-1-ap-northeast-1.pooler.supabase.com');
$port = trim($_ENV['DB_PORT'] ?? $_SERVER['DB_PORT'] ?? getenv('DB_PORT') ?: '5432');
$db   = trim($_ENV['DB_NAME'] ?? $_SERVER['DB_NAME'] ?? getenv('DB_NAME') ?: 'postgres');
$user = trim($_ENV['DB_USER'] ?? $_SERVER['DB_USER'] ?? getenv('DB_USER') ?: 'postgres.yiihudcrboqbgcfmpzxx');
$pass = trim($_ENV['DB_PASS'] ?? $_SERVER['DB_PASS'] ?? getenv('DB_PASS') ?: '');

try {
    $tenant = 'yiihudcrboqbgcfmpzxx';
    if (strpos($user, '.') !== false) {
        $parts = explode('.',$user, 2);
        if (!empty($parts[1])) {
            $tenant =$parts[1];
        }
    }

    $dsn = "pgsql:host=$host;port=$port;dbname=$db;sslmode=require;options='--client_encoding=UTF8 -c project=$tenant'";

    $pdo = new PDO($dsn, $user,$pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    $conn =$pdo;
} catch (PDOException $e) {
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json');
    }
    die(json_encode(['error' => 'Koneksi database gagal: ' . $e->getMessage()]));
}
?>
