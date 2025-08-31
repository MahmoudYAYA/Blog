<?php
    require('actions/visiteurs_actions/articles_content_action.php');
    require('actions/visiteurs_actions/visiteur_comment_action.php');
    require('actions/visiteurs_actions/show_articles_comment_action.php');
?>

<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php'; ?>
<body>
<?php include 'includes/navbar.php'; ?>

 <div class="container">
    <?php
        if (isset($errorMsg) && !empty($errorMsg)) {
            echo "<p class='errorMsg' style='color:red;'>".$errorMsg."</p>";
        }

        if (isset($successMsg) && !empty($successMsg)) {
            echo "<p class='successMsg' style='color:green;'>".$successMsg."</p>";
        }
?>


<?php

    if(isset($articleInfos)) {

        ?>
             <div class="article-content">
    <div class="card-header">
        <h1><?= $articleTitle; ?></h1>
    </div>
    <div class="card-body">
         <p><?= $articleContent; ?></p>
    </div>
    <div class="card-footer">
        <p>Publier par admin le : <?= $articleDate; ?></p>
    </div>
 </div>
 <br>

 <form method="POST" >
    <div class="mb-3">
    <label class="form-label">Pseudo</label>
    <input type="text" class="form-control" name="pseudo">
  </div> 
  <div class="mb-3">
    <label id="exampleFormControlTextarea1" >Commentaire :</label> <br>
    <textarea id="exampleFormControlTextarea1" class="form-control" rows="3" name="comment"></textarea>
  </div>
  <button type="submit" name="valider" class="btn btn-primary">Envoyer le commentaire</button>
 </form>
<br>
 <section class="comment">
    <?php
        while($comment = $getAllArticleComments->fetch()) {

            ?>
            <div class="card">
                <br><br>
                <div class="card-header">
                    <?= $comment['pseudo_author'];  ?>
                </div>
                
                 <div class="card-body">
                    <?= $comment['comment'];  ?>

                 </div>
            </div>
            <br>
            <?php
        }
    ?>
 </section>


        <?php
    }
?>
 </div>

</body>
</html>