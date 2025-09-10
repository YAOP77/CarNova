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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            background: rgb(15,15,15);
            background: linear-gradient(0deg, rgba(15,15,15,1) 91%, rgba(115,115,115,1) 100%);
        }

        .section-1{
            padding: 350px;
            background-image: url("Images/LOGO-MERCEDES-3.jpeg");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .section-2{
            padding: 350px;
            background-image: url("Images/LOGO-tesla.jpeg");
            background-position: top;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .section-3{
            padding: 350px;
            background-image: url("Images/LOGO-ferrari-logo-scaled.jpg");
            background-position: bottom;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .section-4{
            padding: 350px;
            background-image: url("Images/LOGO-volsvagen.jpg");
            background-position: bottom;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .section-5{
            padding: 350px;
            background-image: url("Images/LOGO-audi-2.webp");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .section-6{
            padding: 350px;
            background-image: url("Images/LOGO\ OFFICIEL\ BMW.jpg");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .div-d {
            padding: 5px;
            background-color: #000;
        }

        h2 {
            font-style: italic;
            font-size: 4em;
        }

        a {
            text-decoration: none;
            transition: 0.7s;
            color: #fff;
        }

        a:hover {
            color: red;
        }
    </style>
    <title>Les cathégories</title>
</head>
<body>
    <main>
        <!-- <div>
            <h1 class="text-center text-white">Les cathégories</h1>
        </div> -->
        <section class="section-1">
            <h2 class="text-white"><a href="">Mercedes</a></h2>
        </section>
        <div class="div-d">
            .
        </div>
        <section class="section-2">
            <h2 class="text-white"><a href="">Tesla</a></h2>
        </section>
        <div class="div-d">
            .
        </div>
        <section class="section-3">
            <h2 class="text-white"><a href="">Ferrari</a></h2>
        </section>
        <div class="div-d">
            .
        </div>
        <section class="section-4">
            <h2 class="text-white"><a href="">volkswagen</a></h2>
        </section>
        <div class="div-d">
            .
        </div>
        <section class="section-5">
            <h2 class="text-white"><a href="">Audi</a></h2>
        </section>
        <div class="div-d">
            .
        </div>
        <section class="section-6">
            <h2 class="text-white"><a href="">BMW</a></h2>
        </section>
    </main>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>