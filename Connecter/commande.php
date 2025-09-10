<?php
function inscription ($nom, $email, $mdp, $cmdp){
    if(require(__DIR__.'/base.php')){
        $insertion= $pdo->prepare("INSERT INTO users (nom, email, mdp, cmdp) VALUES (:nom, :email, :mdp, :cmdp)");
        $insertion->bindValue(':nom',$nom);
        $insertion->bindValue(':email',$email);
        $insertion->bindValue(':mdp',password_hash($mdp, PASSWORD_DEFAULT));
        $insertion->bindValue(':cmdp',password_hash($cmdp, PASSWORD_DEFAULT));
        $insertion->execute();
        $insertion->closeCursor();
    }
}


function conctact ($nom, $email, $numero, $message){
    if(require(__DIR__.'/base.php')){
        $send= $pdo->prepare("INSERT INTO contacts (nom_complet, email, numero, message) VALUES (:nom_complet, :email, :numero, :message)");
        $send->bindValue(':nom_complet',$nom);
        $send->bindValue(':email',$email);
        $send->bindValue(':numero',$numero);
        $send->bindValue(':message',$message);
        $send->execute();
        $send->closeCursor();
    }
}

function affichageDesVehicules (){
    if(require(__DIR__.'/base.php')){
        $affichage= $pdo->prepare("SELECT * FROM vehicules ORDER BY id DESC");
        $affichage->execute();

        
        $data_affiche= $affichage->fetchAll(PDO:: FETCH_OBJ);
        return $data_affiche;
    }
}

function afficheDuVhicule($id){
    if(require(__DIR__.'/base.php')){
        $voir_id= $pdo->prepare("SELECT * FROM vehicules WHERE id= ?");
        $voir_id->execute([$id]);

        if($voir_id->rowCount() > 0){
            $data_id= $voir_id->fetchAll(PDO:: FETCH_OBJ);
            return $data_id;
        }
    }
}

function trois_affiche(){
    if(require(__DIR__.'/base.php')){
        $trois= $pdo->prepare("SELECT * FROM vehicules ORDER BY id DESC LIMIT 3");

        $trois->execute();

        $data_trois= $trois->fetchAll(PDO:: FETCH_OBJ);
        return $data_trois;
    }
}

function insertion_commentaires($commentaires, $notes, $vehicules_id, $users_id) {
    if(require(__DIR__.'/base.php')) {
        $comment = $pdo->prepare("INSERT INTO commentaires (commentaire, note, date_insertion, vehicules_id, users_id) VALUES (?, ?, NOW(), ?, ?)");
        $comment->execute([$commentaires, $notes, $vehicules_id, $users_id]);
        $comment->closeCursor();
    }
}


function affichage_commentaires($vehicule_id) {
    if(require(__DIR__.'/base.php')) {
        $commentaires = $pdo->prepare(
            "SELECT users.nom, vehicules.id, commentaires.users_id, commentaire, note, date_insertion, vehicules_id, id_commentaire
            FROM commentaires
            LEFT JOIN users ON users.nom = commentaires.users_id
            LEFT JOIN vehicules ON vehicules.id = commentaires.vehicules_id
            WHERE vehicules.id = :vehicules_id
            ORDER BY id DESC"
        );
        
        $commentaires->execute([':vehicules_id' => $vehicule_id]);

        $id_commentaire = $commentaires->fetchAll(PDO::FETCH_OBJ);
        $commentaires->closeCursor();
        
        return $id_commentaire;
    }
}

// function afficheOneCommentaire($id){
//     if(require(__DIR__.'/base.php')){
//         $one_commente = $pdo->prepare("SELECT * FROM commentaires WHERE id_commentaire = :id_commentaire");
//         $one_commente->bindValue(':id_commentaire', $id);
//         $one_commente->execute();

//         if($one_commente->rowCount() > 0){
//             $table_commente = $one_commente->fetchAll(PDO:: FETCH_OBJ);
//             return $table_commente;
//         }

//         $one_commente->closeCursor();
//     }
// }

function afficheOneCommentaire($id){
    if(require(__DIR__.'/base.php')){
        $one_commente = $pdo->prepare("SELECT * FROM commentaires WHERE id_commentaire = :id_commentaire");
        $one_commente->bindValue(':id_commentaire', $id);
        $one_commente->execute();

        if($one_commente->rowCount() > 0){
            $table_commente = $one_commente->fetchAll(PDO::FETCH_OBJ);
            return $table_commente;
        } else {
            echo "Aucun commentaire trouvé pour cet ID.";
        }

        $one_commente->closeCursor();
    }
    return null;
}

function modification($commentaire, $note, $vehicules_id, $users_id, $id_com) {
    if(require(__DIR__.'/base.php')){
        $modification = $pdo->prepare("UPDATE commentaires SET commentaire = ?, note = ?, vehicules_id = ?, users_id = ? WHERE id_commentaire= ?");
        $modification->execute([$commentaire, $note, $vehicules_id, $users_id, $id_com]);
        $modification->closeCursor();
    }
}

// function modifi($commentaire, $note, $vehicules_id, $users_id, $id_com) {
//     if(require(__DIR__.'/base.php')) {
//         $modification = $pdo->prepare(
//             "UPDATE commentaires SET commentaire = :commentaire, note = :note, vehicules_id = :vehicules_id, users_id = :users_id 
//             WHERE id_commentaire = :id_commentaire"
//         );
//         $modification->bindParam(":commentaire", $commentaire);
//         $modification->bindParam(":note", $note);
//         $modification->bindParam(":vehicules_id", $vehicules_id);
//         $modification->bindParam(":id_commentaire", $id_com);
//         $modification->bindParam(":users_id", $users_id);
//         $modification->execute();
//     }
// }

function suppression($id){
    if(require(__DIR__.'/base.php')){
        $supprimer= $pdo->prepare("DELETE FROM commentaires WHERE id_commentaire= ?");
        $supprimer->execute([$id]);
        $supprimer->closeCursor();
    }
}

function recherche($search){
    // Inclure le fichier de connexion à la base de données
    if(require(__DIR__.'/base.php')){
        // Préparer la requête SQL avec des paramètres
        $recherche = $pdo->prepare("SELECT * FROM vehicules WHERE nom_complet LIKE ? OR description LIKE ?");
        $searchTerm = "%$search%";
        $recherche->execute([$searchTerm, $searchTerm]);
    
        // Vérifier si des résultats ont été trouvés
        if ($recherche->rowCount() > 0) {
            $resultat = $recherche->fetchAll(PDO::FETCH_OBJ);
            return $resultat;
        }

        $recherche->closeCursor();
    }
}

function panierAchat(){
    if(require(__DIR__.'/base.php')){
        $panier= $pdo->prepare("SELECT * FROM panier ORDER BY id DESC");
        $panier->execute();
        $resultat_panier= $panier->fetchAll(PDO:: FETCH_ASSOC);
        return $resultat_panier;
    }
}

// function img_similaire(){
//     if(require(__DIR__.'/base.php')){
//         $similaire= $pdo->prepare("SELECT nom_complet, `image` FROM vehicules WHERE %nom_complet%= :nom_complet, `image`= :`image`");
//         $similaire->execute();

//         if($similaire->rowCount() > 0){
//             $data_similaire= $similaire->fetchAll(PDO:: FETCH_OBJ);
//             return $data_similaire;
//         }
//     }
// }
?>