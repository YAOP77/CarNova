<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(isset($_POST['id'])) {
    $id = $_POST['id'];
    if(isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id]++;
    } else {
        $_SESSION['panier'][$id] = 1;
    }
    echo array_sum($_SESSION['panier']);
}
?>