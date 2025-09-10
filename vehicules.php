<?php
require_once __DIR__.'/header.php';
require_once __DIR__.'/Connecter/base.php';
require_once __DIR__.'/Connecter/commande.php';

$affichage= affichageDesVehicules();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CND AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            background: rgb(15,15,15);
            background: linear-gradient(0deg, rgba(15,15,15,1) 91%, rgba(115,115,115,1) 100%);
        }
        .image-container {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .image-container img {
            width: 100%;
            height: auto;
        }

        .image-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 3vw; /* Ajustement automatique selon la largeur de l'écran */
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
            text-align: center;
        }

        @media (max-width: 768px) {
            .image-text {
                font-size: 5vw; /* Ajustement pour écrans plus petits */
            }
        }

        @media (max-width: 576px) {
            .image-text {
                font-size: 6vw; /* Ajustement pour smartphones */
            }
        }

        .btn-voir {
            position: absolute;
            bottom: 20px;
            left: 10%;
            background-color: rgba(0, 0, 0, 0.6); /* Fond semi-transparent */
            color: white;
            padding: 10px 25px;
            font-size: 1rem;
            border-radius: 5px;
            border: none;
            transition: 0.7s;
            text-decoration: none;
        }

        .btn-voir:hover {
            background-color: red;
            color: #f8f9fa;
        }
    </style>

    <title>Vehicules</title>
</head>
<body>
    <?php foreach($affichage as $affiche): ?>
    <div data-aos="fade-down">
        <div class="container mt-3 pb-5">
            <div class="container mt-3">
                <div class="image-container d-flex justify-content-center">
                    <img src="<?= $affiche->image ?>" class="img-fluid" alt="Image" style="width: 85% ;height: 530px;">
                    <div class="image-text">
                        <p><?= $affiche->nom_complet ?></p>
                    </div>
                    <a href="voir.php?id=<?= $affiche->id ?>" class="btn-voir">Voir</a>
                </div>
            </div>
        </div>        
    </div>
    <?php endforeach; ?>
    <?php require_once __DIR__.'/footer.php' ?>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>
