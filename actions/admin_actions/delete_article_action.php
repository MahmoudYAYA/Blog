<?php
require('../db.php');
if(!isset($_SESSION['auth'])) {
    header('Location: ../../login_admin.php');
}
    //Vérifie que l'identifiant de l'article à été passe dans le paramète de l'URL
if(isset($_GET['id']) AND !empty($_GET['id'])) {

    // Identifiant de l'article récoupéré
    $idOfArticle = $_GET['id'];

    // Vérifier si l'article existe
    $chekIfArticleExist = $bdd->prepare('SELECT id FROM articles WHERE id = ?');
    $chekIfArticleExist->execute(array($idOfArticle));

    if($chekIfArticleExist->rowCount() > 0) {

        // supprimer l'article 
        $deleteArticle = $bdd->prepare('DELETE FROM articles WHERE id = ?');
        $deleteArticle->execute(array($idOfArticle)); // ici on passe l'id de l'article à supprimer

        header('Location: ../../admin_interface.php');
    }else {
        echo "Aucun article trouvé";
    }

} else {
    echo "Aucun article été trouvé ! ";

}
?>