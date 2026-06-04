<?php

    // Adresse du serveur MySQL.
    // En local : localhost
    $host = "localhost";

    // Nom de la base de données créée dans phpMyAdmin.
    $db_name = "game_catalog";

    // Nom d'utilisateur MySQL.
    $user_name = "root";

    // Mot de passe MySQL.
    $user_pass = "";

    try {
        // Création de l'objet PDO.
        // PDO est l'outil PHP qui permet de communiquer avec la base de données.
        $bdd = new PDO(
            "mysql:host=$host;dbname=$db_name;charset=utf8mb4",
            $user_name,
            $user_pass,
            array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
        );
    } catch (Exception $e) {
        // En cas d'erreur, on affiche un message générique.
        die("Erreur de connexion à la base de données.");
    }

?>