<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

$headers = [];
foreach ($_SERVER as $key => $value) {
    if (str_starts_with($key, 'HTTP_')) {
        // HTTP_USER_AGENT -> User-Agent
        $headerName = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($key, 5)))));
        $headers[$headerName] = $value;
    }
}

if (isset($_SERVER['CONTENT_TYPE'])) {
    $headers['Content-Type'] = $_SERVER['CONTENT_TYPE'];
}
if (isset($_SERVER['CONTENT_LENGTH'])) {
    $headers['Content-Length'] = $_SERVER['CONTENT_LENGTH'];
}

$log = fopen('php://stderr', 'w');
fwrite($log, "=== Request Headers ===\n");
foreach ($headers as $name => $value) {
    fwrite($log, "$name: $value\n");
}
fwrite($log, "=======================\n");
fclose($log);

$host = getenv('MYSQL_HOST') ?: 'localhost';
$port = getenv('MYSQL_PORT') ?: '3306';
$user = getenv('MYSQL_USER') ?: 'user';
$pass = getenv('MYSQL_PASSWORD') ?: 'pass';
$db   = getenv('MYSQL_DATABASE') ?: 'db_name';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT            => 5,
    ]);

    $version = $pdo->query('SELECT VERSION() AS v')->fetch();
    $dbName  = $pdo->query('SELECT DATABASE() AS d')->fetch();
    $now     = $pdo->query('SELECT NOW() AS t')->fetch();

    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'status'      => 'OK',
        'message'     => 'Подключение к базе данных успешно',
        'mysql_version' => $version['v'],
        'database'    => $dbName['d'],
        'server_time' => $now['t'],
        'tables'      => $tables,
        'env'         => [
            'MYSQL_HOST'     => $host,
            'MYSQL_PORT'     => $port,
            'MYSQL_USER'     => $user,
            'MYSQL_DATABASE' => $db,
        ],
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    header('Content-Type: application/json; charset=utf-8', true, 500);
    echo json_encode([
        'status'  => 'ERROR',
        'message' => 'Ошибка подключения к БД',
        'error'   => $e->getMessage(),
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}