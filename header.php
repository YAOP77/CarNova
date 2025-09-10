<?php
if(session_status() === PHP_SESSION_NONE){
  session_start();
}

require_once __DIR__.'/Connecter/base.php';
require_once __DIR__.'/Connecter/commande.php';

if(isset($_POST['submit'])) {
  if (!empty($_POST['recherche'])) {
      $recherche = urlencode(strtolower($_POST['recherche']));
      header("Location: search.php?recherche=$recherche");
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CarNova</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- CND FONTAWERSON -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
  integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
  <!-- JQUERY -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    .navbar {
      background-color: #000000; /* Noir bien sombre */
    }
    .navbar-brand, .nav-link {
      color: white !important;
    }
    .navbar-brand {
      transition: 0.7s;
    }
    .navbar-brand:hover {
      /* rotate: 15deg; */
      padding-left: 40px;
    }
    .navbar-toggler-icon {
      background-color: white; /* Icône de menu burger en blanc */
    }
    .nav_log {
      color: red  ; /* Icône de menu burger en blanc */
    }

    .a-li:hover {
      background-color: #000000;
    }
    li {
      font-size: 0.95em;
    }
    .collapse input[type='text']{
      width: 250px;
      height: 30px;
      transition: 0.5s;
      border-radius: 7px;
      border: 1px solid #000;
      background-color: #3d3d3d;
      color: #fff;
    }

    button[type='submit']{
      height: 40px;
      transition: 0.5s;
    }

    /* .span-panier {
      position: absolute;
      bottom: 2px;
      right: 230px;
      font-size: 1em;
    } */
    </style>

</head>
<body>
  <!-- Première barre de navigation -->
  <header>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="accueil.php" title="accueil">CarNova</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-3 fs-6" style="padding-right: 40px;">
                    <li class="nav-item">
                        <form method="GET" action="search.php" class="d-flex">
                            <input type="text" name="recherche" class="input-search form-control me-2 mt-1" placeholder="Recherche">
                            <button type="submit" class="btn btn-outline-danger">Recherche</button>
                        </form>
                    </li>
                    <?php
                    ob_start();
                    if(!isset($_SESSION['nom'])):
                    ?>
                    <li class="nav-item">
                      <a class="nav-link" href="accueil.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="vehicules.php">Vehicules</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="offres_specials.php">Offres specials</a>
                    </li> -->
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="panier.php">
                        <i class="fa-solid fa-cart-shopping fa-lg"></i>
                        </a>
                    </li> -->
                    <li class="nav-item">
                      <a class="nav-link" href="accueil.php#section">Contact</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="cathegories.php">Cathegories</a>
                    </li> -->
                    <li class="nav-item dropdown" style="padding-left: 40px;">
                      <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                          Login
                      </a>
                      <ul class="dropdown-menu bg-dark">
                          <li class="nav-item">
                              <a class="nav-link text-white text-center" href="" data-bs-toggle="modal" data-bs-target="#loginModal">Se connecter</a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link text-white text-center" href="" data-bs-toggle="modal" data-bs-target="#signupModal">S'inscrire</a>
                          </li>
                      </ul>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                      <a class="nav-link" href="accueil.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="vehicules.php">Vehicules</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="offres_specials.php">Offres specials</a>
                    </li> -->
                    <li class="nav-item">
                      <a class="nav-link" href="panier.php">
                        <i class="fa-solid fa-cart-shopping fa-lg" style="color: #FFD43B;"><span class="span-panier text-danger" id="cart-count" style="font-size: 0.6em;"><?php if(isset($_SESSION['panier'])): ?> <?= array_sum($_SESSION['panier']) ?> <?php endif; ?></span></i>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="accueil.php#section">Contact</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav_log nav-link text-danger" href="logout.php" style="color: red;">Deconnexion</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>

<?php require_once __DIR__ . '/login.php'; ?>
<?php require_once __DIR__ . '/inscription.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</body>
</html>
<?php ob_end_flush(); ?>