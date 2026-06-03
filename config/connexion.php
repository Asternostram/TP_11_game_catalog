<?php

$host = 'localhost';
$dbName = 'game_catalog';
$userName = 'root';
$userPass = '';

try {
    $bdd = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $userName,
        $userPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (Exception $e) {
    die('Erreur de connexion à la base de données.');
}

?>