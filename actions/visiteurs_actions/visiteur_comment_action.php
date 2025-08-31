<?php

require('actions/db.php');
$errorMsg = "";
$successMsg = "";
// validation des formulaires par l'utilisateur
if(isset($_POST['valider'])) {
    if(!empty($_POST['pseudo']) AND !empty($_POST['comment'])) {
        $userPseudo = htmlspecialchars($_POST['pseudo']);
        $userComment = nl2br(htmlspecialchars($_POST['comment']));
        $idArticle = $_GET['id'];

        $publishArticleComment = $bdd->prepare('INSERT INTO `comment` (pseudo_author, comment, id_article)VALUES(?, ?, ?)');
        $publishArticleComment->execute(array($userPseudo, $userComment, $idArticle));
        $successMsg = "Votre commentaire a été publié ✅";
    } else {
        $errorMsg = "Erreur lors de la publication ";
    }
    
} else {
    $errorMsg = "Vous devez ajouter un commentaire pour valider les formulaires!";
}