<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Espace Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

    <?php
      if(isset($_SESSION['auth'])) {
        ?>
        <li class="nav-item">
          <a class="nav-link"  href="publish_article_admin.php">Publier un article</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="admin_interface.php">Afficher les articles</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="actions/admin_actions/logout_action.php">Se déconnecter</a>
        </li>

        <?php
      } else {

        ?>

        <li class="nav-item">
          <a class="nav-link"  href="index.">Afficher l'article</a>
        </li>

        <?php
        
      }
    ?>
        
      </ul>
    </div>
  </div>
</nav>