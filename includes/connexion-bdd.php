<?php

declare(strict_types=1);

$host = 'localhost';
$dbname = 'sqlbase';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('Connexion à la base de données impossible : ' . $exception->getMessage());
    http_response_code(500);
    exit('Une erreur est survenue. Veuillez réessayer plus tard.');
}
