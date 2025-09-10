<?php
require_once __DIR__.'/Connecter/base.php';
require_once __DIR__.'/Connecter/commande.php';

// Crée un compte
if(isset($_POST['submit'])){
    $utilisateur= htmlspecialchars(@$_POST['nom']);
    $email= htmlspecialchars(@$_POST['email']);
    $mdp= htmlspecialchars(@$_POST['mdp']);
    $cmdp= htmlspecialchars(@$_POST['cmdp']);

    if(empty($utilisateur) || empty($email) || empty($mdp) || empty($cmdp)){
        $erreur= "Veuillez remplir tout les champs";
        // echo "<script>alert(Veuillez remplir tout les champs);</script>";
    } else {
        if($mdp !== $cmdp){
            $erreur= "Les mots de passe ne sont pas identiques";
            // echo "<script>alert(Les mots de passe sont incorrect);</script>";
        } else {
            $verify= $pdo->prepare("SELECT * FROM users WHERE email= :email");
            $verify->bindValue(':email', $email);
            $verify->execute();
    
            if($verify->rowCount() === 0){
                try {
                    inscription ($utilisateur, $email, $mdp, $cmdp);
                    $success= "Compte crée";
                } catch (PDOException $e) {
                    $erreur= "ERREUR".$e->getMessage();
                }
            } else {
                $erreur= "L'email est déja utilisé";
                // echo "<script>alert(L'email est déja utilisé)</script>;";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>inscription</title>
</head>
<body>
<!-- Modal Inscription -->
  <div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content bg-dark">
        <div class="modal-header">
          <h5 class="modal-title text-white text-center fs-2" id="signupModalLabel">S'inscrire</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form method="POST" action="">
            <div class="mb-3">
              <label for="signupEmail" class="form-label">Nom utilisateur</label>
              <input type="text" name="nom" class="form-control" id="signupEmail">
            </div>
            <div class="mb-3">
              <label for="signupEmail" class="form-label">Adresse email</label>
              <input type="email" name="email" class="form-control" id="signupEmail">
            </div>
            <div class="mb-3">
                <label for="signupPassword" class="form-label">Mot de passe</label>
                <input type="password" name="mdp" class="form-control" id="signupPassword">
            </div>
            <div class="mb-3">
              <label for="signupPassword" class="form-label">Confirmation de Mot de passe</label>
              <input type="password" name="cmdp" class="form-control" id="signupPassword">
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">S'inscrire</button>
            <?php if(!empty($erreur)): ?>
                <p class="text-danger pt-3 fw-bold text-center"><?= $erreur ?></p>
            <?php elseif(!empty($success)): ?>
                <p class="text-danger pt-3 fw-bold text-center"><?= $success ?></p>
            <?php endif ?>
          </form>
        </div>
      </div>
    </div>
  </div>

</body>
</html>