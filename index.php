<?php require('actions/visiteurs_actions/show_articles.php'); ?>

<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php'; ?>

<body>
<?php include 'includes/navbar.php';  ?>

<!-- Afficher les messages d'erreurs -->
 <?php if(!empty($errorMsg)) {
        echo "<p style='color:red;'>".$errorMsg."</p>";
    }

    ?>


<form method="GET" class="container">
    <label for="site-search">Search the site:</label> <br>
    <input type="search" class="form-control" name="searche" placeholder="Rechercher un article" /> <br>
    <button class="btn btn-primary">Rechercher</button> <br>
</form>
    
<div class="container">
    <?php 
    if($getArticles->rowCount() > 0) {
        while($article = $getArticles->fetch(PDO::FETCH_ASSOC)) {
            echo "
            <div class='card'>
                <div class='card-body'>
                    <a href='articles_content.php?id=".$article['id']."'>
                    <h3>".$article['title']."</h3>
                    </a>
                    <hr/>
                </div>
                <div class='card-footer'>
                    ".$article['publish_date']."
                </div>
            </div>";
        }
    } else {
        $errorMsg = "Aucun article n'a été trouvé!";
    }

    
    if(!empty($errorMsg)) {
        echo "<p style='color:red;'>".$errorMsg."</p>";
    }
    ?>
</div>

</body>
</html>
