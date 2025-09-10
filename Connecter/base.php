<?php
$localhost= 'localhost';
$dbname= 'base_auto';
$username= 'root';
$password= '';

try {
    $pdo= new PDO ("mysql:dbname=".$dbname.";host=".$localhost, $username, $password);
    $pdo->setAttribute(PDO:: ATTR_ERRMODE, PDO:: ERRMODE_EXCEPTION);
    // echo "connecter";
} catch (PDOException $e) {
    echo "ERROR: ".$e->getMessage();
}
?>