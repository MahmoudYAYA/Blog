<?php

require('actions/db.php');

// ici on initialise les variable des valeurs par defaut pour ne pas avoir des warning de php si aucun article trouvé 
$articleTitle = "";
$articleContent = "";
$articleDate = "";
$errorMsg = "";

if(isset($_GET['id']) AND !empty($_GET['id'])) {

    $idOfTheArticle = $_GET['id'];
    $chekIfArticleExist = $bdd->prepare('SELECT title, content, publish_date FROM articles WHERE id = ?');
    $chekIfArticleExist->execute(array($idOfTheArticle));

    if($chekIfArticleExist->rowCount() > 0 ) {

        $articleInfos = $chekIfArticleExist->fetch();
        $articleTitle = $articleInfos['title'];
        $articleContent = $articleInfos['content'];
        $articleDate = $articleInfos['publish_date']; 

    } else {
        $errorMsg = "Aucun article trouvé !";
    }



} else {
    $errorMsg = "Il n'y a aucun article pour afficher";
}