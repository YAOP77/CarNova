<!-- <?php foreach($afficher_id as $affiche): ?>
    <div class="container pt-5 p-2">
        <div class="ctn-form d-flex flex-column pt-1 gap-2 form-control">
            <h2 class="text-center text-white pt-3">Modifier mon commentaire</h2>
            <form method="POST" action="">
                <div class="d-flex flex-column gap-2">
                    <input type="hidden" name="id" value="<?= $affiche->id ?>">
                    <input type="hidden" name="vehicules_id" value="<?= $affiche->vehicules_id ?>">
                    <input type="hidden" name="users_id" value="<?= htmlspecialchars($_SESSION['nom']) ?>">
                    <label for="commentaire" class="fw-bold text-white">Commentaire</label>
                    <textarea name="commentaire" class="form-control"><?= htmlspecialchars($affiche->commentaire) ?></textarea>

                    <label for="note" class="fw-bold text-white">Donner une note</label>
                    <select name="note" class="form-control">
                        <option value="aucun" <?= $affiche->note === 'aucun' ? 'selected' : '' ?>>Aucun</option>
                        <option value="1" <?= $affiche->note === '1' ? 'selected' : '' ?>>1</option>
                        <option value="2" <?= $affiche->note === '2' ? 'selected' : '' ?>>2</option>
                        <option value="3" <?= $affiche->note === '3' ? 'selected' : '' ?>>3</option>
                        <option value="4" <?= $affiche->note === '4' ? 'selected' : '' ?>>4</option>
                        <option value="5" <?= $affiche->note === '5' ? 'selected' : '' ?>>5</option>
                    </select>
                    <input type="submit" name="submit" value="Modifier" class="mt-3 btn btn-success text-white fw-bold">
                </div>
            </form>
            <?php if(!empty($erreur)): ?>
                <p class="text-center text-danger fw-bold"><?= $erreur ?></p>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?> -->

// Démarre la temporisation de sortie
// ob_start();

require_once __DIR__.'/header.php';
require_once __DIR__.'/Connecter/base.php';
require_once __DIR__.'/Connecter/commande.php';

$erreur = null;

$id = $_GET['id_commentaire'];
$afficheOneCommente = afficheOneCommentaire($id);

if (isset($_POST['submit'])) {
        $commentaire_user = $_POST['commentaire'];
        $note_user = $_POST['note'];
        $vehicules_id = $_GET['vehicules_id'];
        $user = $_SESSION['nom'];
        $id_com = $_POST['id_commentaire'];

        if (empty($commentaire_user) || $note_user === 'aucun') {
            $erreur = "Veuillez remplir tous les champs";
        } else {
            try {
                modification($id_com, $commentaire_user, $note_user, $vehicules_id, $user);
                // Ajoutez exit() après header pour arrêter l'exécution du script
                // exit();
            } catch (PDOException $e) {
                $erreur = "Erreur lors de la modification: " . $e->getMessage();
            }
        }
    }

// Déplacez ou commentez cette ligne pour éviter l'erreur d'en-tête
var_dump($_POST);


<!-- <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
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
    <-- FORMULAIRE DE COMMENTAIRE -->
    <!-- <?php if (is_iterable($afficheOneCommente)): ?>
    <?php foreach ($afficheOneCommente as $affiche): ?>
        <h2 class="text-center text-white pt-3">Modifier mon commentaire</h2>
        <div class="container pt-5 p-2">
            <div class="ctn-form d-flex flex-column pt-1 gap-2 form-control">
                <form method="POST" action="">
                    <div class="d-flex flex-column gap-2 mt-3">
                        <input type="text" name="id_commentaire" value="<?= $affiche->id_commentaire ?>">
                        <input type="text" name="vehicules_id" value="<?= $affiche->vehicules_id ?>">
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
    <?php else: ?>
        <p class="text-center text-white fw-bold">Aucun commentaire trouvé</p>
    <?php endif; ?>
    </main>
</body>
</html> -->

<?php
// Définit la constante DIR si non définie
if (!defined('DIR')) {
    define('DIR', __DIR__);
}

// Inclusion des fichiers nécessaires
require_once DIR.'/header.php';
require_once DIR.'/Connecter/base.php';
require_once DIR.'/Connecter/commande.php';

$erreur = null;
$id = filter_input(INPUT_GET, 'id_commentaire', FILTER_VALIDATE_INT);
$afficheOneCommente = afficheOneCommentaire($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $commentaire_user = trim($_POST['commentaire'] ?? '');
    $note_user = $_POST['note'] ?? 'aucun';
    $vehicules_id = $_POST['vehicules_id'] ?? null;
    $id_com = $_POST['id_commentaire'] ?? null;
    $user = $_SESSION['nom'] ?? 'Anonyme';

    if (empty($commentaire_user) || $note_user === 'aucun') {
        $erreur = "Veuillez remplir tous les champs";
    } else {
        try {
            modification($commentaire_user, $note_user, $vehicules_id, $user, $id_com);
            header("Location: success.php");
            exit();
        } catch (PDOException $e) {
            $erreur = "Erreur lors de la modification: " . $e->getMessage();
        }
    }
}

var_dump($_POST);


if(isset($_SESSION['panier'])){
    $_SESSION['panier']= [];
}

if(isset($_GET['id'])){
    $id_panier= $_GET['id'];
    $produits= $pdo->prepare("SELECT * FROM vehicules WHERE id = ?");
    $produits->execute([$id_panier]);
    $resultat_produits= $produits->fetch(PDO:: FETCH_ASSOC);
    $produits->closeCursor();
}

if($id_panier){
    if($_SESSION['panier'][$id_panier]){
        $_SESSION['panier'][$id_panier]++ ;
    } else {
        $_SESSION['panier'][$id_panier]= 1;
    }
}

$table_panier= array_keys($_SESSION['panier']);

if(!empty($table_panier)){
    $panier_produits= $pdo->prepare("SELECT * FROM vehicules WHERE id IN (".implode(',', $table_panier).")");
    $panier_produits->execute();
    $resutat_paniers= $panier_produits->fetchAll(PDO:: FETCH_ASSOC);
    $panier_produits->closeCursor();
}

$total= 0;

// <?= $total += $panier["prix"] * $_SESSION['panier'][$panier['id']]; ?>

?>

<!DOCTYPE html>
<html lang="fr">
<?= isset($_SESSION['panier'][$panier['id']]) ? $_SESSION['panier'][$panier['id']]: 0 ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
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
    <!-- FORMULAIRE DE COMMENTAIRE -->
    <?php if (is_iterable($afficheOneCommente)): ?>
    <?php foreach ($afficheOneCommente as $affiche): ?>
        <h2 class="text-center text-white pt-3">Modifier mon commentaire</h2>
        <div class="container pt-5 p-2">
            <div class="ctn-form d-flex flex-column pt-1 gap-2 form-control">
                <form method="POST" action="">
                    <div class="d-flex flex-column gap-2 mt-3">
                        <input type="text" name="id_commentaire" value="<?= $affiche->id_commentaire ?>">
                        <input type="text" name="vehicules_id" value="<?= $affiche->vehicules_id ?>">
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
    <?php else: ?>
        <p class="text-center text-white fw-bold">Aucun commentaire trouvé</p>
    <?php endif; ?>
    </main>
</body>
</html>


<!-- PARTIE PANIER -->
<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/header.php';
require_once __DIR__.'/Connecter/base.php';
require_once __DIR__.'/Connecter/commande.php';

$info = '';

if(!isset($_SESSION['panier'])){
    $_SESSION['panier'] = [];
}

if(isset($_GET['id'])){
    $id_panier = $_GET['id'];
    $produit = $pdo->prepare("SELECT * FROM vehicules WHERE id = ?");
    $produit->execute([$id_panier]);

    if($produit->rowCount() > 0){
        $resultat_produit = $produit->fetch(PDO::FETCH_ASSOC);
    }
}

if(isset($id_panier)){
    if(isset($_SESSION['panier'][$id_panier])){
        $_SESSION['panier'][$id_panier]++;
    } else {
        $_SESSION['panier'][$id_panier] = 1;
    }
}

if(isset($_GET['increment'])){
    $increment = $_GET['increment'];
    if(isset($_SESSION['panier'][$increment])){
        $_SESSION['panier'][$increment]++;
    }
}

if(isset($_GET['descrement'])){
    $descrement = $_GET['descrement'];
    if(isset($_SESSION['panier'][$descrement]) && $_SESSION['panier'][$descrement] > 1){
        $_SESSION['panier'][$descrement]--;
    } else {
        unset($_SESSION['panier'][$descrement]);
    }
}

$table_panier = array_keys($_SESSION['panier']);
if(!empty($table_panier)){
    $table_produit = $pdo->prepare("SELECT * FROM vehicules WHERE id IN (".implode(',', $table_panier).")");
    $table_produit->execute();
    $resultat_table = $table_produit->fetchAll(PDO::FETCH_ASSOC);
}

$total = 0;

if(isset($_GET['delete'])){
    $id_delete = $_GET['delete'];
    unset($_SESSION['panier'][$id_delete]);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CDN AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- CND FONTAWERSON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <style>
        body {
            background: rgb(15,15,15);  
            background: linear-gradient(0deg, rgba(15,15,15,1) 91%, rgba(115,115,115,1) 100%);
        }
        main {
            background: rgb(15,15,15);  
            background: linear-gradient(0deg, rgba(15,15,15,1) 91%, rgba(115,115,115,1) 100%);
        }
        a {
            text-decoration: none;
        }
    </style>
    <title>Panier d'achat</title>
</head>
<body>
    <main>
        <h1 class="text-white text-center pt-5">Vos commandes</h1>
        <?php if(empty($table_panier)): ?>
            <p style="font-size: 1.1em; color: red; position:absolute; top: 300px; left:44%;"><?= $info = "Votre panier est vide"; ?></p>
        <?php else: ?>
        <table class="table mt-5">
            <thead>
                <tr class="text-warning">
                    <th scope="col">Image</th>
                    <th scope="col">Nom</th>
                    <th scope="col">Prix</th>
                    <th scope="col">Quantité</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <?php if(is_iterable($resultat_table)): ?>
                <?php foreach($resultat_table as $panier): ?>
                    <tbody>
                        <tr class="text-white">
                            <td><img src="<?= $panier["image"] ?>" alt="" style="object-fit: contain; width: 200px; height: 150px"></td>
                            <td class="pt-5 fw-bold"><?= $panier["nom_complet"] ?></td>
                            <td class="pt-5 fw-bold text-success"><?= $panier["prix"] ?> $</td>
                            <td class="pt-5 fw-bold text-white">
                                <a href="panier.php?descrement=<?= $panier['id']?>">
                                    <button class="btn btn-dark"><i class="fa-solid fa-minus fa-sm" style="color: #ffffff;"></i></button>
                                </a>
                                <span class="p-2"><?= isset($_SESSION['panier'][$panier['id']]) ? $_SESSION['panier'][$panier['id']] : 0 ?></span>
                                <a href="panier.php?increment=<?= $panier['id']?>">
                                    <button class="btn btn-dark"><i class="fa-solid fa-plus fa-sm" style="color: #ffffff;"></i></button>
                                </a>
                            </td>
                            <td class="pt-5 fw-bold text-white">
                                <a href="panier.php?delete=<?= $panier['id'] ?>" title="supprimer">
                                    <i class="fa-solid fa-trash-can fa-xl" style="color: #d91c1c;"></i>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                    <?php $total += $panier['prix'] * (isset($_SESSION['panier'][$panier['id']]) ? $_SESSION['panier'][$panier['id']] : 0); ?>
                <?php endforeach; ?>
                <tr class="text-danger">
                    <td class="fs-5 pt-3 fw-bold text-primary">Total : </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="fw-bold fs-3">
                        <?= $total; ?> $
                    </td>
                </tr>
            <?php endif; ?>
        </table>
        <?php endif; ?>
    </main>
</body>
</html>

<?php

if(!isset($_SESSION['panier'])){
    $_SESSION['panier']= [];
}

if(isset($_GET['id'])){
    $id_panier= $_GET['id'];
    $produits= $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $produits->execute([$id_panier]);
    if($produits->rowCount() > 0){
        $resultat_produits= $produits->fetch(PDO:: FETCH_ASSOC);
    }
    $produits->closeCursor();
}

if(isset($id_panier)){
    if($_SESSION['panier'][$id_panier]){
        $_SESSION['panier'][$id_panier]++;
    } else {
        $_SESSION['panier'][$id_panier] = 1;
    }
}

$table_panier = array_keys($_SESSION['panier']);
if(!empty($table_panier)){
    $produits_panier= $pdo->prepare("SELECT * FROM produits WHERE id IN (".implode(',', $table_panier).")");
    $produits_panier->execute();
    $resultat_produits_panier= $produits_panier->fetchAll(PDO:: FETCH_ASSOC);
    $produits_panier->closeCursor();
}

$total= 0;

if(isset($_GET['incremente'])){
    $increment= $_GET['incremente'];
    if(isset($_SESSION['panier'][$increment])){
        $_SESSION['panier'][$increment]++;
    }
}

if(isset($_GET['descrement'])){
    $descrement= $_GET['descrement'];
    if(isset($_SESSION['panier'][$descrement]) && $_SESSION['panier'][$descrement] > 1){
        $_SESSION['panier'][$descrement]--;
    } else {
        unset($_SESSION['panier'][$descrement]);
    }
}

isset($_SESSION['panier'][$panier['id']]) ? $_SESSION['panier'][$panier['id']]: 0;
?>

<script>
    $(document).ready(function(){
        $('.voir').click(function(event){
            event.preventDefault();
            var productId = $($this).data('id');
            $.post('panier.php', { id: productId }, function(reponse){
                $('#cart-count').text(reponse);
            })
        })
    })
</script>