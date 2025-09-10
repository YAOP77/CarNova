<?php
require_once __DIR__.'/header.php';
require_once __DIR__.'/Connecter/base.php';
require_once __DIR__.'/Connecter/commande.php';

// RECUPERATION DE L'ID
$id= $_GET['id'];

// AFFICHAGE DU VEHICULE VIA SON l'ID
$voir_vehicule= afficheDuVhicule($id);

$erreur= null;

$id= $_GET['id'];
// FUNCTION POUR AFFICHER LES COMMENTAIRE
$voir_commentaire = affichage_commentaires($id);

if(isset($_POST['submit'])){
    $commentaire= htmlspecialchars(strip_tags($_POST['commentaire']));
    $note= htmlspecialchars(strip_tags($_POST['note']));
    $vehicules_id= htmlspecialchars(strip_tags($_GET['id']));
    $users_id= htmlspecialchars(strip_tags($_SESSION['nom']));

    if(empty($commentaire) || empty($note)){
        $erreur=  "Veuillez remplire tout les champs";
    } else {
        if($note === 'Aucun'){
            $erreur= "Veuillez choisir une note";
        } else {
            try {
                insertion_commentaires ($commentaire, $note, $vehicules_id, $users_id);
            } catch (PDOException $e) {
                $erreur= "Erreur".$e->getMessage();
        
            }    
        }
    }
}

// echo $_SESSION['email'];
// echo $_SESSION['nom']
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CND AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            background: rgb(15,15,15);
            background: linear-gradient(0deg, rgba(15,15,15,1) 91%, rgba(115,115,115,1) 100%);
        }

        ul li {
            list-style-type: none;
        }

        /* .ctn {
            padding-top: 50px;
            padding-left: 20px;
            border: 2px solid #fff;
        } */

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
        <!-- .card {
            background-color: #000; /* Fond noir */
            color: #fff; /* Texte blanc */
        } -->
    <title>Voir</title>
</head>
<body>
    <!-- CARACTERISTIQUE DE LA PUBLICATIONS -->
    <?php foreach($voir_vehicule as $voir): ?>
    <div data-aos="fade-up-right">
        <div class="container p-5 pt-5">
            <h1 class="text-center pb-4 text-white"><?= $voir->nom_complet ?></h1>
            <div class="ctn container-fluid d-flex gap-1">
                <img src="<?= $voir->image ?>" alt="" style="object-fit: contain; width: 100%; height: 450px">
                <ul class="pt-5 pb-5 text-white">
                    <li>Kilomètre : <i class="text-danger"><?= $voir->kilometre ?></i></li><hr>
                    <li>Carburant : <i class="text-danger"><?= $voir->carburant ?></i></li><hr>
                    <li>Transmission : <i class="text-danger"><?= $voir->transmission ?></i></li><hr>
                    <li>Etat général : <i class="text-danger"><?= $voir->etat_general ?></i></li><hr>
                    <li>Option : <i class="text-danger"><?= $voir->options ?></i></li><hr>
                    <li class="text-success fw-bold fs-1"><?= $voir->prix ?> $</li>
                    <?php if(isset($_SESSION['nom'])): ?>
                        <!-- Ajoute d'un attribut data-id au bouton d'ajout au panier pour identifier le produit -->
                        <a href="#" class="voir" data-id="<?= $voir->id ?>">
                            <button class="mt-3 text-tertiary btn btn-warning">Ajouter au panier</button>
                        </a>
                        <!-- <a href="panier.php?id=<?= $voir->id ?>" name="panier">
                            <button class="mt-3 text-tertiary btn btn-warning">Ajouter au panier</button>
                        </a> -->
                    <?php else: ?>
                    <a href="login.php">
                        <button class="mt-3 text-tertiary btn btn-warning">Se connecter / Ajouter panier</button>
                    </a>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="ctn-desc container form-control">
                <h3 class="text-white">Description du véhicule : </h3>
                <i class="text-center fs-5 text-danger"><?= $voir->description ?></i>
            </div>
        </div>
    </div>

    <?php endforeach; ?>

    <!-- FORMULAIRE DE COMMENTAIRE -->
    <div class="container pt-5 p-2">
        <div class="ctn-form d-flex flex-column pt-1 gap-2 form-control">
            <h2 class="text-center text-white pt-3">Commenter la voiture</h2>
            <form method="POST" action="" id="section2">
                <?php if(isset($_SESSION['nom'])): ?>
                    <div class="d-flex flex-column gap-2">
                        <input type="hidden" name="id">
                        <!-- <input type="hidden" name="users_id"> -->
                        <label for="commentaire" class="fw-bold text-white">Commentaire</label>
                        <textarea name="commentaire" class="form-control"></textarea>

                        <label for="note" class="fw-bold text-white">Donner une note</label>
                        <select name="note" class="form-control">
                            <option value="aucun">Aucun</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select>
                        <input type="submit" name="submit" value="Commenter" class="mt-3 btn btn-primary text-white fw-bold">
                    </div>
            </form>
            <?php if(!empty($erreur)): ?>
                <p class="text-center text-danger fw-bold"><?= $erreur ?></p>
            <?php endif; ?>
                <?php else: ?>
                    <p class="text-white fw-bold text-center pt-5">Vous devez vous connecter pour commenter</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- COMMENTAIRE DES PUBLICATIONS -->
    <?php if(count($voir_commentaire) === 0): ?>
        <p class="text-center text-white fw-bold pb-5"><?= $erreur= "Aucun commentaire pour ce véhicule";?></p>
    <?php else: ?>
    <?php foreach($voir_commentaire as $commentaire): ?>
        <div class="container mb-5">
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="comments" role="tabpanel" aria-labelledby="comments-tab">
                        <div class="mt-3">
                            <div class="card mb-3">
                                <div class="card-body bg bg-dark">
                                    <h5 class="card-title text-danger"><?= $commentaire->nom ?></h5>
                                    <p class="card-text text-white"><?= $commentaire->commentaire ?></p>
                                    <div class="d-flex justify-content-between">
                                        <p class="card-text fw-bold" style="color: black;">Note : <?= $commentaire->note ?></p>
                                        <i class="card-text text-warning"><?= $commentaire->date_insertion ?></i>
                                    </div>
                                    <?php if (isset($_SESSION['nom']) && $commentaire->users_id === $_SESSION['nom']): ?>
                                        <div>
                                            <a href="modification.php?id_commentaire=<?= $commentaire->id_commentaire ?>&vehicules_id=<?= $commentaire->vehicules_id ?>" style="text-decoration: none;">
                                                <button type="submit" class="btn btn-primary" name="action" value="modifier">Modifier</button>
                                            </a>
                                            <a href="suppression.php?id_commentaire=<?= $commentaire->id_commentaire ?>" style="text-decoration: none;">
                                               <button type="submit" class="btn btn-danger" name="action" value="supprimer">Supprimer</button>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <!-- Ajoutez plus de commentaires ici -->
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif ?>

    <div id="message" style="display: none; background-color: green; color: white; padding: 10px; position: fixed; top: 10px; right: 10px; z-index: 1000;">
        Produit ajouté au panier !
    </div>

    <?php require_once __DIR__.'/footer.php' ?>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

    <script>
        $(document).ready(function() {
        $('.voir').click(function(event) {
            // Empêche le lien de rediriger
            event.preventDefault();
            var productId = $(this).data('id');
            $.post('Parametre panier/ajouter_au_panier.php', { id: productId }, function(response) {
                // Mettre à jour le nombre de produits dans le panier
                $('#cart-count').text(response);
                $('#message').fadeIn().delay(2000).fadeOut();
            });
        });
    });
    </script>
</body>
</html>