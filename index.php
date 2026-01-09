<?php
require_once("db.php"); /* Connexion */

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <form method="post">
        <input type="text" name="nom" placeholder="Nom">
        <input type="text" name="prenom" placeholder="Prénom">
        <input type="mail" name="mail" placeholder="Mail">
        <input type="text" name="codePostal" placeholder="Code postal">
        <button name="create">Envoyer</button>
    </form>


    <div>
        <table>
            <thead>
                <tr>
                    <th>nom</th>
                    <th>prenom</th>
                    <th>mail</th>
                    <th>codePostal</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($users as $user) {
                    echo "<tr>";  // ouvre la ligne
                    echo "<td>" . $user ["nom"] . "</td>";
                    echo "<td>" . $user ["prenom"] . "</td>";
                    echo "<td>" . $user ["mail"] . "</td>";
                    echo "<td>" . $user ["codePostal"] . "</td>";
                    echo "<td>";
                    echo "<form action='update.php' method='POST'>";
                    echo "<button name='update' value='" . $user["id"] . "'>Modifier</button>";
                    echo "</form>";
                    echo "</td>";

                    echo "<td>";
                    echo "<form method='POST'>";
                    echo "<button name='delete' value='" . $user["id"] . "'>Supprimer</button>";
                    echo "</form>";
                    echo "</td>";


                    echo "</tr>"; // ferme la ligne



                     // EQUIVALENT A CELUI EN HAUT
                    // foreach ($user as $userKey => $userColumn) {
                            // echo "<td>" . $userColumn . "</td>";  // affiche la cellule
                        
                    // }
                   
                }
                ?>
            </tbody>


        </table>

    </div>
</body>

</html>