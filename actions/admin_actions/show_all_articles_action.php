<?php
 require('actions/db.php');

 $getAllArticles = $bdd->query('SELECT id, title, content, publish_date FROM articles ORDER BY id DESC');