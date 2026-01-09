<?php 
    require_once("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
            <input type="text" name="nom" placeholder="Nom" value="<?= $user["nom"] ?>">
            <input type="text" name="prenom" placeholder="Prénom" value="<?= $user["prenom"] ?>">
            <input type="text" name="mail" placeholder="Mail" value="<?= $user["mail"] ?>">
            <input type="text" name="codePostal" placeholder="Code postal" value="<?= $user["codePostal"] ?>">
            <button name="confirmUpdate" value="<?= $user["id"] ?>">Modifier l'utilisateur</button>
        </form>

    
</body>
</html>