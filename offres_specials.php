<?php
require_once __DIR__.'/header.php';
require_once __DIR__.'/Connecter/base.php';
require_once __DIR__.'/Connecter/commande.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CND AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>

        section {
            padding: 250px;
            background: rgb(73,73,73);
            background: radial-gradient(circle, rgba(73,73,73,1) 0%, rgba(3,0,0,1) 51%);
        }

    </style>
    <title>Offres specials</title>
</head>
<body>
    <section>
        <div data-aos="fade-up">
            <div class="container-fluid">
                <div class="d-flex justify-content-center align-items-center">
                    <p class="text-secondary text-center pb-5 fw-bold">Nous n'avons aucune offres spécial pour le moment !</p>
                </div>
            </div>
        </div>
    </section>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>