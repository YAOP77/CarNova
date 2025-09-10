<?php
require_once __DIR__.'/header.php';
require_once __DIR__.'/Connecter/base.php';
require_once __DIR__.'/Connecter/commande.php';
$trois_id= trois_affiche();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CND BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CDN AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <title>Document</title>
    <style>
        .section-1 {
            padding: 80px;
            background-image: url("./Images/Section1.avif");
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .section-2 {
            background: rgb(0,0,0);
            background: linear-gradient(0deg, rgba(0,0,0,1) 0%, rgba(0,0,0,1) 100%);
            /* background-image: url("Images/Section4.avif");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat; */
        }

        .section-3 {
            padding: 80px;
            background-image: url("Images/Section4.avif");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        button {
            transition: 0.2s;
            border-radius: 5px;
            background-color: #3d3d3d;
            border: 1px solid  #3d3d3d;

        }

        button a {
            color: #000;
            transition: 0.4s;
            text-decoration: none;
        }

        button a:hover {
            color: #fff;
        }

        button:hover {
            background-color: #aa0000;
            border: 1px solid #aa0000;
        }
    </style>
</head>
<body>
    <section class="section-1" class="p-4">
        <h1 class="text-center text-white">Des voiture comme vous les veraient jamais</h1>
        <div class="contnaire">
            <p class="pp text-white p-5 fs-5">
                <i class="fw-bold text-warning">CarNova</i> est une entreprise de vente de Véhicules de tout type, nous sommes a votre service pour vous faire découvrire
                une expérience innovente et unique avec les Véhicules. Un confort inconnu qui vous égaiera certainement !
            </p>
        </div>
    </section>
    <section class="section-2">
        <h3 class="text-white text-center pt-3">Accès rapide</h3>
        <div class="container d-flex gap-5 p-5 m-auto">
            <?php foreach($trois_id as $trois): ?>
            <div data-aos="fade-up">
                <div class="card" style="width: 18rem;">
                    <div class="card-body bg-dark">
                        <h5 class="card-title text-warning"><?= $trois->nom_complet ?></h5>
                        <!-- <h6 class="card-subtitle mb-2 text-body-secondary"><i class="text-warning">Annonce</i></h6> -->
                        <p class="card-text text-white"><i><?= substr($trois->description, 0,50 ); ?></i></p>
                        <a href="voir.php?id=<?= $trois->id ?>"class="card-link">
                            <button style="width: 100px;">
                                Voir
                            </button>
                        </a>
                        <!-- <button>
                            <a href="voir.php?id=" class="card-link">Voir les commentaire</a>
                        </button> -->
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
            </section>
    <section class="section-3">
        <h3 class="p-5 fs-5 text-center fw-bold text-white">Offre Spéciale et Paiement Échelonné</h3>
        <div class="container">
            <div data-aos="flip-up">
                <p class="text-white p-5">
                    <i class="fw-bold text-warning">Offre spéciale :</i>
                    Profitez de remises exceptionnelles sur une sélection de véhicules. Pendant une durée limitée, bénéficiez de réductions allant jusqu’à 15% sur certains modèles populaires. C’est le moment idéal pour acheter votre véhicule de rêve à un prix avantageux. <br><br><br>
                    <i class="fw-bold text-warning">Paiement échelonné :</i><br>
                    Nous proposons également des options de financement flexibles avec un paiement échelonné pour vous faciliter l’achat. Vous pouvez étaler vos paiements sur plusieurs mois avec des taux d’intérêt avantageux, adaptés à votre budget. Passez à l’action et repartez avec votre véhicule sans stress financier immédiat !
                </p>

            </div>
        </div>
    </section>
    <?php require_once __DIR__.'/contact.php'; ?>
    <?php require_once __DIR__.'/footer.php' ?>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>