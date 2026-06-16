<?php

    /*
        Connexion PDO à la base MySQL.

        $bdd est l'objet PDO qui sera transmis aux managers.
        Les managers utiliseront ensuite $this->bdd pour préparer et exécuter leurs requêtes.
    */
    $host = "localhost";
    $db_name = "game_catalog";
    $user_name = "root";
    $user_pass = "";

    try {
        $bdd = new PDO(
            "mysql:host=$host;dbname=$db_name;charset=utf8mb4",
            $user_name,
            $user_pass,
            array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
        );
    } catch (Exception $e) {
        // Message volontairement générique : on évite d'exposer les détails techniques à l'utilisateur.
        die("Erreur de connexion à la base de données.");
    }

?>
