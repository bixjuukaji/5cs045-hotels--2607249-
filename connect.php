<?php
require __DIR__ . '/config.php';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $np03cs4a250252, $MXkbj9vBX7RfYA, $options);
} catch (PDOException $e) {
    error_log($e->getMessage()); // the real error, kept private
    exit('Something went wrong. Please try again.'); // a safe message
}