<?php
require_once __DIR__ . '/config.php';

function connectDatabase()
{
    $host = defined('DB_HOST') ? DB_HOST : '127.0.0.1';
    $user = defined('DB_USER') ? DB_USER : 'root';
    $pass = defined('DB_PASS') ? DB_PASS : '';
    $dbname = defined('DB_NAME') ? DB_NAME : 'db_69319010010';
    $port = defined('DB_PORT') ? DB_PORT : 3306;

    $conn = @new mysqli($host, $user, $pass, $dbname, $port);

    if ($conn->connect_error) {
        $conn = @new mysqli($host, $user, $pass, 'jobSearch', $port);
        if ($conn->connect_error) {
            throw new Exception('Database connection failed: ' . $conn->connect_error);
        }
    }

    $conn->set_charset('utf8mb4');
    return $conn;
}

try {
    $conn = connectDatabase();
} catch (Exception $e) {
    $conn = null;
}
