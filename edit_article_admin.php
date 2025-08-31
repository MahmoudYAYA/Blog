<?php
require('actions/admin_actions/security_action.php');
require('actions/admin_actions/edit_article_action.php');
?>

<!DOCTYPE html>
<html lang="en">
<?php
include 'includes/head.php';
?>
<body>
<?php 
include 'includes/navbar.php';
?>    
    

<section class="container">

<?php
        if(isset($errorMsg)) { 
            echo "<p class='errorMsg'>".$errorMsg."</p>";
        } 
        ?>

        <?php 
        // Cette condition pour ne pas afficher les formulaires pour modifier un article tant que y a pas un article récoupéré deupuis la base de donnée. (On mis le formulaire dans ce conditions pour l'afficher si le condition est remplis)
        if(isset($articleGotFromDb)) {

            // pour afficher le contenu de l'article sans les balise <br /> 
            $articleGotFromDb['content'] = str_replace('<br />', '', $articleGotFromDb['content']);

            ?>
<form method="POST">
    <div class="mb-3">
        <label  class="form-label">Titre de l'article</label>
        <!-- vlaue pour afficher le titre  -->
        <input type="text" class="form-control" name="title" value="<?= $articleGotFromDb['title'] ?>" > 

        
    </div>
    <div class="mb-3">
        <label  class="form-label">Contenus de l'article</label>
        
        <!-- La bariable pour afficher le contenu pour le modifier  -->
        <textarea rows="3" class="form-control" name="content"> <?= $articleGotFromDb['content']?></textarea>
    </div>
    <button type="submit" class="btn btn-primary" name="valider">Modifier</button>
</form> 
            <?php
        }
        ?>
</section>
</body>
</html>