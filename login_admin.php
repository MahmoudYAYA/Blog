<?php 
require('actions/admin_actions/login_action.php');
?>

<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php';
 ?>
<body>

<form class="container" method="POST">

<?php
if(isset($errorMsg)) { echo "<p class='errorMsg'>".$errorMsg."</p>";} ?>
   


  <div class="mb-3">
    <label  class="form-label">Pesudo Admin</label>
    <input type="text" class="form-control" name="pseudo" auotocomplete="off">
    
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label" >Password</label>
    <input type="password" class="form-control" name="password" >
  </div>
  
  <button type="submit" class="btn btn-primary" name="valider">Submit</button>
</form>
    
</body>
</html>