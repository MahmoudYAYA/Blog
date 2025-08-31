<?php
require('actions/db.php');

$idOfArticles = $_GET['id'];

$getAllArticleComments = $bdd->prepare('SELECT pseudo_author, comment FROM comment WHERE id_article = ? ORDER BY id DESC');
$getAllArticleComments->execute(array($idOfArticles));