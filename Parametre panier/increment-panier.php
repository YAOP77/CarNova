<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(isset($_POST['id'])){
    $id_inscrement= $_POST['id'];
    if(isset($_SESSION['panier'][$id_inscrement])){
        $_SESSION['panier'][$id_inscrement]++ ;
    }
}
?>