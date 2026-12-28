<?php

$envPath = __DIR__ . '/.env';

if (!file_exists($envPath)) {
    $envPath = dirname(__DIR__) . '/.env';
}

if (!file_exists($envPath)) {
    die('Database configuration file not found.');
}

$env = parse_ini_file($envPath);

$host = $env['DB_HOST'];
$dbname = $env['DB_NAME'];
$username = $env['DB_USER'];
$password = $env['DB_PASS'];

$pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);