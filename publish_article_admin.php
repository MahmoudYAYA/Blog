<?php require('actions/admin_actions/security_action.php');
      require('actions/admin_actions/publish_article_action.php');
?>

<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php'; ?>
<body>
<?php include 'includes/navbar.php'; ?>

<form method="POST" class="container">

<?php
if(isset($errorMsg)) { 
    echo "<p class='errorMsg'>".$errorMsg."</p>";
} 

?>
   
  <div class="mb-3">
    <label  class="form-label">Titre de l'article</label>
    <input type="text" class="form-control" name="title" >
    
  </div>
  <div class="mb-3">
    <label  class="form-label">Contenus de l'article</label>
    <textarea rows="3" class="form-control" name="content"></textarea>
  </div>
  <button type="submit" class="btn btn-primary" name="valider">Pbulier</button>
</form>
</body>
</html>