<?php
// VERIFICATION DE LA CONNEXION
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/Connecter/base.php';
require_once __DIR__.'/Connecter/commande.php';


// Récupération de l'ID
$id = $_GET['id_commentaire'] ?? null; // Utiliser l'opérateur null coalescent pour éviter les erreurs

// Vérification de l'existence de l'ID
if ($id) {
    suppression($id);
    // header('Location: vehicules.php');
    echo '<script type="text/javascript">
            window.history.back();
        </script>';
    exit; // Assurez-vous d'arrêter le script après la redirection
} else {
    echo "ERREUR : ID NON DEFINI";
}

