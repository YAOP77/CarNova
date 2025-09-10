<?php
// Démarre la temporisation de sortie
ob_start();

require_once __DIR__.'/header.php';
require_once __DIR__.'/Connecter/base.php';
require_once __DIR__.'/Connecter/commande.php';

$erreur = null;

// $id = filter_input(INPUT_GET, $_GET['id_commentaire'], FILTER_VALIDATE_INT);

$id = $_GET['id_commentaire'];
$afficheOneCommente = afficheOneCommentaire($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
        $commentaire_user = htmlspecialchars(strip_tags($_POST['commentaire']));
        $note_user = htmlspecialchars(strip_tags($_POST['note']));
        $vehicules_id = htmlspecialchars(strip_tags($_GET['vehicules_id']));
        $user = htmlspecialchars(strip_tags($_SESSION['nom']));
        $id_com = htmlspecialchars(strip_tags($_POST['id_commentaire']));

        if (empty($commentaire_user) || $note_user === 'aucun') {
            $erreur = "Veuillez remplir tous les champs";
        } else {
            try {
                modification($commentaire_user, $note_user, $vehicules_id, $user, $id_com);
                header("location: vehicules.php");
            } catch (PDOException $e) {
                $erreur = "Erreur lors de la modification: " . $e->getMessage();
            }
        }
    }

// Déplacez ou commentez cette ligne pour éviter l'erreur d'en-tête
// var_dump($_POST);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        main {
            padding: 30px;
            background: rgb(15,15,15);
            background: linear-gradient(0deg, rgba(15,15,15,1) 91%, rgba(115,115,115,1) 100%);
        }

        .ctn-desc {
            padding: 30px;
            background-color: #000;
        }

        .ctn-form {
            padding-bottom: 60px;
            margin-bottom: 70px;
            background-color: #3d3d3d;
        }
    </style>
    <title>Document</title>
</head>
<body>
    <main>
        <?php foreach ($afficheOneCommente as $affiche): ?>
            <h2 class="text-center text-white pt-3">Modifier mon commentaire</h2>
                <div class="container pt-5 p-2">
                    <div class="ctn-form d-flex flex-column pt-1 gap-2 form-control">
                        <form method="POST" action="">
                            <div class="d-flex flex-column gap-2 mt-3">
                                <input type="hidden" name="id_commentaire" value="<?= $affiche->id_commentaire ?>">
                                <input type="hidden" name="vehicules_id" value="<?= $affiche->vehicules_id ?>">
                                <input type="hidden" name="users_id" value="<?= $_SESSION['nom'] ?>">
                                <label for="commentaire" class="fw-bold text-white">Commentaire</label>
                                <textarea name="commentaire" class="form-control"><?= $affiche->commentaire ?></textarea>

                                <label for="note" class="fw-bold text-white">Donner une note</label>
                                <select name="note" class="form-control">
                                    <option value="aucun">Aucun</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                </select>
                                <input type="submit" name="submit" value="Modifier" class="mt-3 btn btn-success text-white fw-bold">
                            </div>
                            <?php if(!empty($erreur)): ?>
                                <p class="text-center text-danger fw-bold"><?= $erreur ?></p>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </main>
</body>
</html>