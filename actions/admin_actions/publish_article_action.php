<?php
require('actions/db.php');

// Validation de formulaires
if(isset($_POST['valider'])) {
    $chekIfFormValids = !empty($_POST['title']) AND !empty($_POST['content']);

    if($chekIfFormValids) {
         
        $articleTitle = htmlspecialchars($_POST['title']);
        $articleContent = nl2br(htmlspecialchars($_POST['content']));
        $currentDate = date("d-m-Y"); 

        $publisArtcle = $bdd->prepare('INSERT INTO articles (title, content, publish_date)VALUES(?, ?, ? )');
        $publisArtcle->execute(array($articleTitle, $articleContent, $currentDate));
        
        // $successMsge = "Votre article bien été publié !";

        header('Location: admin_interface.php');
    }else {
        $errorMsg = "Une erreur est servenue !";
    } 
}