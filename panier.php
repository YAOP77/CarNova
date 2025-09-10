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

$table_panier = array_keys($_SESSION['panier']);
if(!empty($table_panier)){
    $table_produit = $pdo->prepare("SELECT * FROM vehicules WHERE id IN (".implode(',', $table_panier).")");
    $table_produit->execute();
    $resultat_table = $table_produit->fetchAll(PDO:: FETCH_ASSOC);
}

$total = 0;

// if(isset($_GET['id'])){
//     $id_panier = $_GET['id'];
//     $produit = $pdo->prepare("SELECT * FROM vehicules WHERE id = ?");
//     $produit->execute([$id_panier]);

//     if($produit->rowCount() > 0){
//         $resultat_produit= $produit->fetch(PDO:: FETCH_ASSOC);
//     }
// }

// if(isset($id_panier)){
//     if(isset($_SESSION['panier'][$id_panier])){
//         $_SESSION['panier'][$id_panier]++;
//     } else {
//         $_SESSION['panier'][$id_panier] = 1;
//     }
// }

// if(isset($_GET['increment'])){
//     $increment= $_GET['increment'];
//     if(isset($_SESSION['panier'][$increment])){
//         $_SESSION['panier'][$increment]++ ;
//     }
// }

// if(isset($_GET['descrement'])){
//     $descrement= $_GET['descrement'];
//     if(isset($_SESSION['panier'][$descrement]) && $_SESSION['panier'][$descrement] > 1){
//         $_SESSION['panier'][$descrement]-- ;
//     } else {
//         unset($_SESSION['panier'][$descrement]);
//     }
// }

// if(isset($_GET['delete'])){
//     $id_delete = $_GET['delete'];
//     unset($_SESSION['panier'][$id_delete]);
// }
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
            /* background: linear-gradient(0deg, rgba(15,15,15,1) 91%, rgba(115,115,115,1) 100%); */
        }
        main {
            /* padding: 150px; */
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
                                <a href="#" class="decrement" data-id="<?= $panier['id'] ?>">
                                    <button class="btn btn-dark"><i class="fa-solid fa-minus fa-sm" style="color: #ffffff;"></i></button>
                                </a>
                                <span class="p-2"><?= isset($_SESSION['panier'][$panier['id']]) ? $_SESSION['panier'][$panier['id']] : 0 ?></span>
                                <a href="#" class="increment" data-id="<?= $panier['id'] ?>">
                                    <button class="btn btn-dark"><i class="fa-solid fa-plus fa-sm" style="color: #ffffff;"></i></button>
                                </a>
                            </td>
                            <td class="pt-5 fw-bold text-white">
                                <a href="#" class="delete" data-id="<?= $panier['id'] ?>" title="supprimer">
                                    <i class="fa-solid fa-trash-can fa-xl" style="color: #d91c1c;"></i>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                    <?php $total += $panier['prix'] * (isset($_SESSION['panier'][$panier['id']]) ? $_SESSION['panier'][$panier['id']]: 0); ?>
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

<!-- SCRIPT AJAX -->
<script>
    $(document).ready(function(){
        $('.decrement').click(function(event){
            event.preventDefault();
            var productId = $(this).data('id');
            $.post("Parametre panier/descrement-panier.php", { id: productId }, function(response){
                location.reload();
            })
        })

        $('.increment').click(function(event){
            event.preventDefault();
            var productId = $(this).data('id');
            $.post("Parametre panier/increment-panier.php", { id: productId }, function(response){
                location.reload();
            })
        })

        $('.delete').click(function(event){
            event.preventDefault();
            var productId = $(this).data('id');
            $.post("Parametre panier/delete-panier.php", { id: productId }, function(response){
                location.reload();
            })
        })
        
    })
</script>