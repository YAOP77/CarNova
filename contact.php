<?php
require_once __DIR__.'/header.php';
require_once __DIR__.'/Connecter/base.php';

$erreur= null;

if(isset($_POST['envoyer'])){
    $nom= htmlspecialchars($_POST['nom_complet']);
    $email= htmlspecialchars($_POST['email']);
    $numero= htmlspecialchars($_POST['numero']);
    $message= htmlspecialchars($_POST['message']);
    if(empty($nom) || empty($email) || empty($numero) || empty($message)){
        $erreur= "Veuillez remplir tout les champs";
    } else {
        try {
            conctact($nom, $email, $numero, $message);
            $success= "Votre message a été envoyer avec success";
        } catch (PDOException $e) {
            $erreur= "ERREUR".$e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .section-4 {
            padding: 80px;
            background-image: url("Images/Section3.avif");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
    </style>
    <title>Offres_Specials</title>
</head>
<body>
    <section class="section-4" id="section">
        <div class="container">
            <div class="container my-1">
                <h2 class="text-center mb-4 text-white">Contactez-nous rapidement</h2>
            </div>
            <form method="POST" action="accueil.php#section">
                <div class="mb-3">
                    <label for="name" class="form-label">Nom complet</label>
                    <input type="text" name="nom_complet" class="form-control" id="name" placeholder="Votre nom complet">
                </div>
                
                <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="Votre adresse e-mail">
                </div>
                
                <div class="mb-3">
                <label for="phone" class="form-label">Numéro de téléphone</label>
                <input type="tel" name="numero" class="form-control" id="phone" placeholder="Votre numéro de téléphone">
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control" name="message" id="message" rows="4" placeholder="Votre message"></textarea>
                </div>
                
                <button type="submit" name="envoyer" class="btn btn-primary w-100">Envoyer</button>
            </form>
            <?php if(!empty($erreur)): ?>
                <p class="text-center text-danger fw-bold p-3 fs-5"><?= $erreur; ?></p>
                <?php elseif(!empty($success)): ?>
                    <p class="text-center text-success fw-bold p-3 fs-5"><?= $success; ?></p>
                    <?php endif; ?>
                </div>
            </section>
        <?php require_once __DIR__.'/footer.php'; ?>
</body>
</html>