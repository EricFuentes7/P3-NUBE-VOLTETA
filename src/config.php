<?php

/**
 * Fitxer de configuració de l'aplicació.
 */

// Si la variable existeix l'utilitza
$host = getenv('DB_HOST') ?: '172.17.0.1';
$port = getenv('DB_PORT') ?: '3306';
$name = getenv('DB_NAME') ?: 'volteta';

$config = [
    "db" => [
        "dsn" => "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",
        "user" => getenv('MYSQL_USER') ?: 'volteta_app',
        "password" => getenv('MYSQL_PASSWORD') ?: 'volteta123'
    ]
];