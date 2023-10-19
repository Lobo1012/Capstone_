<?php

$database = [
    'db_host' => 'localhost',
    'db_name' => 'evsu_venue_reservation',
    'db_user' => 'root',
    'db_pass' => ''
];

try {
    $dsn = "mysql:host={$database['db_host']};dbname={$database['db_name']}";
    $pdo = new PDO($dsn, $database['db_user'], $database['db_pass']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    throw new PDOException('Database Connection Failed. Error: ' . $e->getMessage());
}