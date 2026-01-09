<?php

// Contient uniquement la connexion à la base de données avec PDO

try {
    $db = new PDO("mysql:host=localhost;dbname=cours RI7 1", "root", "root");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->beginTransaction();
    require("requests.php");

    $db->commit();
} catch (PDOException $error) {
    $db->rollBack();
    echo "Erreur : " . $error->getMessage();
}

$db = null;
?>