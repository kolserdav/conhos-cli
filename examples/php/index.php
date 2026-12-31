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

echo 'Hello PHP !';