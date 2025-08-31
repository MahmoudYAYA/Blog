<?php
require('actions/db.php');

// validation des formulaires
if(isset($_POST['valider'])) {

    // Vérifier si les données sont rentrées
    $chekIfFormValids = !empty($_POST['pseudo']) AND !empty($_POST['password']) ;
    if($chekIfFormValids) {

        // Données par defaut 
        $defaultPseudo = 'admin';
        $defaultPassword = 'admin';

        // Données rentrées par l'utilisateur
        $userPseudo = htmlspecialchars($_POST['pseudo']);
        $userPassword = htmlspecialchars($_POST['password']);

        // Vérifier si les données sont corrects

        if($userPseudo == $defaultPseudo AND $userPassword == $defaultPassword) {

            // Session d'authentification
            $_SESSION['auth'] = true;
            header('Location: admin_interface.php');
        } else {
            $errorMsg = "Votre pseudo ou mot de passe est incorrecte";
        }

    } else {
        $errorMsg = 'Veuillez completer tous le champs';
    }

}