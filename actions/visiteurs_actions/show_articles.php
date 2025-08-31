<?php

require('actions/db.php');
$errorMsg = "";
// Résultats par défaut les articles
$getArticles = $bdd->query('SELECT id, title, publish_date FROM articles ORDER BY id DESC');

// Qaund l'utilisateur réalise une recheche 
if(isset($_GET['searche']) AND !empty($_GET['searche'])) {

    // La recherche de utilisateur
    $searche = $_GET['searche'];

    // On recherche l'article en fonction de titre
     $getArticles = $bdd->query('SELECT id, title, publish_date FROM articles WHERE title LIKE"%'.$searche.'%" ORDER BY id DESC');
    //  $getAarticles->execute(array($searche));
} else {
    $errorMsg = "Vous devez saiser au moins un mot";
}