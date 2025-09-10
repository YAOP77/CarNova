<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(isset($_POST['id'])){
    $id_delete= $_POST['id'];
    if(isset($_SESSION['panier'][$id_delete])){
        unset($_SESSION['panier'][$id_delete]);
    }
}
?>