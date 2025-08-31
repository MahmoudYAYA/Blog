<?php 
require('actions/db.php');
if(!isset($_SESSION['auth'])) {
    header('Location: login_admin.php');
    exit;
}