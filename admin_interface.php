<?php
require('actions/admin_actions/security_action.php');
require('actions/admin_actions/show_all_articles_action.php');
?>

<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php'; ?>
<body>
    <?php include 'includes/navbar.php'; ?>

    
    <section class="container">
        <br> <br>
        <?php  
        
        while($article = $getAllArticles->fetch(PDO::FETCH_ASSOC)) {
            echo "
            
            <div class='card'>
                <div class='card-body'>
                    <a href='articles_content.php?id=".$article['id']."'>
                    <h3>".$article['title']."</h3>
                    </a>
                    <hr/>
                <a href='actions/admin_actions/delete_article_action.php?id=".$article['id']."'>
                     <button class='btn btn-danger'>
                        Supprimer L'article
                     </button>
                </a>

                <a href='edit_article_admin.php?id=".$article['id']."'>
                     <button class='btn btn-warning'>
                        Modifier L'article
                     </button>
                </a>
                </div>
                
                <div class='card-footer'>
                ".$article['publish_date']."
                </div>
            </div>
            ";
        }
        ?>
    </section>
</body>
</html>
