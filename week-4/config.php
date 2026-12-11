<?php
if (PHP_SAPI === 'cli-server') {
    // php -S on your computer: through the tunnel
    $host = '127.0.0.1';
    $port = 3307;
} else {
    // on the server
    $host = 'localhost';
    $port = 3306;
}

$db      = 'np03cs4a250166';
$user    = 'np03cs4a250166';
$pass    = 'YBGwFq5kHYzC6K';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
