<?php
require_once __DIR__.'/header.php';
require_once __DIR__.'/Connecter/base.php';
require_once __DIR__.'/Connecter/commande.php';

if (isset($_GET['recherche'])) {
    $recherche = $_GET['recherche'];
    $resultats = recherche($recherche);
} else {
    $resultats = null;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: rgb(15,15,15);
            /* background: linear-gradient(0deg, rgba(15,15,15,1) 60%, rgba(115,115,115,1) 100%); */
        }

        a {
            text-decoration: none;
            color: #000;
        }

        a:hover {
            text-decoration: none;
            padding-left: 3px;
        }

        .card {
            transition: 0.7s;
        }
        
        a .card:hover {
            text-decoration: none;
            margin-left: 63px;
            /* margin-right: 30px; */
        }
    </style>
</head>
<body>
    <main class="pt-3 p-5">
        <div class="container-fluid">
            <?php if ($resultats): ?>
                <?php foreach($resultats as $search): ?>
                    <a href="voir.php?id=<?= $search->id ?>">
                        <div class="card mb-3 bg bg-dark">
                            <div class="card-body">
                                <h5 class="card-title text-warning"><?= htmlspecialchars($search->nom_complet) ?></h5>
                                <p class="card-text text-white"><?= htmlspecialchars(substr($search->description, 0,100)) ?> ... </p>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="pt-5 fw-bold text-center text-white">Aucun résultat trouvé pour "<i class="text-warning"><?= htmlspecialchars($recherche) ?></i>"</p>
            <?php endif; ?>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
