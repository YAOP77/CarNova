<?php
// if(headers_sent($file, $line)){
//   die("Les entete on déja été envoyer dans $file à la ligne $line");
// }

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/Connecter/base.php';
require_once __DIR__.'/Connecter/commande.php';

$erreur = null;

// Connecter à son compte
if(isset($_POST['submit'])){
    $email = htmlspecialchars(@$_POST['email']);
    $mdp = htmlspecialchars(@$_POST['mdp']);
    if(empty($email) || empty($mdp)){
        $erreur = "Veuillez remplir tous les champs";
    } else {
        $verification = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $verification->bindValue(':email', $email);
        $verification->execute();
        
        $verify_email = $verification->fetch(PDO::FETCH_ASSOC);

        if($verify_email){
            if(password_verify($mdp, $verify_email['mdp'])){
                $_SESSION['email'] = $email;
                $_SESSION['nom'] = $verify_email['nom'];
                header("Location: vehicules.php");
                exit(); // Assurez-vous de terminer le script après la redirection
            } else {
                $erreur = "Mot de passe incorrect";
            }
        } else {
            $erreur = "Email ou mot de passe inconnu";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
    <style>
    .second-navbar {
      background-color: #000000; /* Même noir que la première barre de navigation */
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .second-navbar .nav-item {
      margin-right: 15px;
    }
    .modal-content {
      background-color: #000000; /* Popup en noir */
      color: white; /* Texte en blanc */
    }
    .btn-close {
      filter: invert(1); /* Bouton de fermeture en blanc */
    }
    .form-label {
      color: white; /* Libellés des formulaires en blanc */
    }
    </style>
</head>
<body>
  <!-- Modal Connexion -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content bg-dark">
        <div class="modal-header">
          <h5 class="modal-title text-white text-center fs-2" id="loginModalLabel">Se connecter</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form method="POST" action="">
            <div class="mb-3">
              <label for="loginEmail" class="form-label">Adresse email</label>
              <input type="email" name="email" class="form-control" id="loginEmail">
            </div>
            <div class="mb-3">
              <label for="loginPassword" class="form-label">Mot de passe</label>
              <input type="password" name="mdp" class="form-control" id="loginPassword">
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">Connexion</button>
            <?php if(!empty($erreur)): ?>
                <p class="text-danger pt-3 fw-bold text-center"><?= $erreur ?></p>
            <?php endif ?>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>