<?php

$host = 'localhost';
$port = '5432';
$dbname = 'alura_play';
$user = 'postgres';
$password = '28112006';

$pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

echo 'connection';