<?php


// AJOUTER UN UTILISATEUR SI LE FORMULAIRE EST ENVOYE
    if (isset($_POST["create"])) {
        $createUserRequest = $db->prepare('INSERT INTO Utilisateurs(nom, prenom, mail, codePostal) VALUES (:nom,:prenom,:mail,:codePostal)');

        // Attribution des variables aux données en attente
        $createUserRequest->bindParam(":nom", $nom);
        $createUserRequest->bindParam(":prenom", $prenom);
        $createUserRequest->bindParam(":mail", $mail);
        $createUserRequest->bindParam(":codePostal", $codePostal);

        // Création des variables
        $nom = $_POST["nom"];
        $prenom = $_POST["prenom"];
        $mail = $_POST["mail"];
        $codePostal = $_POST["codePostal"];

        // Exécution de la requête
        $createUserRequest->execute();
    }

    if(isset($_POST["delete"])){
        $userToDeleteRequest = $db->prepare("DELETE FROM Utilisateurs WHERE id=:id");
        $userToDeleteRequest->execute([
            ":id"=>$_POST["delete"]
        ]);
    }

     if(isset($_POST["update"])){
        $userToUpdateRequest = $db->prepare("SELECT * FROM Utilisateurs WHERE id=:id");
        $userToUpdateRequest->bindParam(":id",$id);
        $id = $_POST["update"];
        $userToUpdateRequest->execute();
        $user = $userToUpdateRequest->fetch();
    }

else{
// Récupérer tous les utilisateurs pour Affichage
$usersRequest = $db->query("SELECT * from Utilisateurs");
$users = $usersRequest->fetchAll();
}

  if(isset($_POST["confirmUpdate"])){
        $userToConfirmUpdateRequest = $db->prepare("UPDATE Utilisateurs SET prenom=:prenom, nom=:nom, mail=:mail, codePostal=:codePostal WHERE id=:id");
        $userToConfirmUpdateRequest->execute([
            ":id" => $_POST["confirmUpdate"],
            ":prenom" => $_POST["prenom"],
            ":nom"=> $_POST["nom"],
            ":mail"=> $_POST["mail"],
            ":codePostal"=> $_POST["codePostal"]
        ]);
        header("Location:./index.php");
    }

?>