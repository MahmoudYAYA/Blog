<?php

require('actions/db.php');

if(isset($_GET['id']) AND !empty($_GET['id'])) {


    // Si l'identifaint de l'article à bien été récoupéré 
    $idOfTheArticle = $_GET['id'];

    // Récoupération des informations de l'article depuis la basse de donnés
    $getArticleFromDb = $bdd->prepare('SELECT title, content FROM articles WHERE id = ?');
    $getArticleFromDb->execute(array($idOfTheArticle));

    // Vérifie si l'article est exsite dans la basse de donnée 
    if($getArticleFromDb->rowCount() > 0) {

        // PDO::FETCH_ASSOC Tableaux associatif
        $articleGotFromDb = $getArticleFromDb->fetch(PDO::FETCH_ASSOC);  // récupéré les infortions de l'article récupéré

        // Et la on modifie l'article 
        // Lorsque l'utilisateur valide les formulaires
        if(isset($_POST['valider'])) {

            // Vérifie si l'utilisateur à remplis tous les champs
            if(!empty($_POST['title']) AND !empty($_POST['content'])) {

                // Les valeurs à modifier
                $newTitleOfArticle = htmlspecialchars($_POST['title']);
                $newContentOfArticle = nl2br(htmlspecialchars($_POST['content'])); 
                $currrentDate = date("d/m/Y"); 
                
                // Modifier l'article selectionné dans la talbe de basse de donnée
                $editThisArticle = $bdd->prepare('UPDATE articles SET title = ?, content = ?, publish_date = ? WHERE id = ?');
                $editThisArticle->execute(
                    array(
                        $newTitleOfArticle, 
                        $newContentOfArticle, 
                        $currrentDate,
                        $idOfTheArticle ));

                    header('Location: admin_interface.php');

            }

            
        }
    } else {
        $errorMsg = "Y pas d'article trouvé ! ";
    }


} else {

    $errorMsg = 'Aucun article pour modifier !';
}


