<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $bdd = new PDO('mysql:host=localhost;dbname=blog;charset=utf8','root' , '');

}catch(Exception $e) {
    die ('Error'. $e->getMessage());
}