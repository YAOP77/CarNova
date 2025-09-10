<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(isset($_POST['id'])){
    $id_descrement= $_POST['id'];

    if($_SESSION['panier'][$id_descrement] && $_SESSION['panier'][$id_descrement] > 1){
        $_SESSION['panier'][$id_descrement]-- ;
    } else {
        unset($_SESSION['panier'][$id_descrement]);
    }
}
?>