<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Magasin</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="container">

    <h2 class="bg-success text-white text-center p-2">Client</h2>
    <a href="client/ajout.php" class="btn btn-primary mb-2">Ajouter un client</a>
    <table class="table table-hover table-bordered mb-5">
        <thead>
            <tr>
                <th>Prénom</th>
                <th>Nom</th>
                <th>Adresse</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
                
                <?php
                    include "config.php";
                    $requete="SELECT * FROM `client`";
                    $execution=mysqli_query($connexion,$requete);
                    while($client=mysqli_fetch_assoc($execution)):
                    
                ?>

                <tr>
                <td><?php echo $client["prenom"] ?></td>
                <td><?php echo $client["nom"] ?></td>
                <td><?php echo $client["adresse"] ?></td>
                <td>
                    <a class="btn btn-primary" href="client/modifier.php?id_client=<?php echo $client["id_client"];?>">Modifier</a>
                    <a class="btn btn-danger" href="client/supprimer.php?id_client=<?php echo $client["id_client"];?>" onclick="return confirm('Voulez vous supprimer et enregister')">Supprimer</a>
                </td>

                <?php endwhile; ?>
            </tr>
        </tbody>
    </table>

    <h2 class="bg-success text-white text-center p-2">Commande</h2>
    <a href="commande/ajout.php" class="btn btn-primary mb-2">Ajouter une commande</a>
    <table class="table table-hover table-bordered mb-5">
        <thead>
            <tr>
                <th>Nom du produit</th>
                <th>Prix</th>
                <th>Client</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>    
            <?php
                include "config.php";
                $requete="SELECT * FROM `commande` INNER JOIN client ON client.id_client=commande.id_client";
                $execution=mysqli_query($connexion,$requete);
                while($commande=mysqli_fetch_assoc($execution)):
                
            ?>

            <tr>
                <td><?php echo $commande["nom_commande"] ?></td>
                <td><?php echo $commande["prix"] ?></td>
                <td><?php echo $commande["prenom"]?> <?php echo $commande["nom"]?></td>
                <td>
                    <a class="btn btn-primary" href="commande/modifier.php?id_commande=<?php echo $commande["id_commande"];?>">Modifier</a>
                    <a class="btn btn-danger" href="commande/supprimer.php?id_commande=<?php echo $commande["id_commande"];?>" onclick="return confirm('Voulez vous supprimer et enregister')">Supprimer</a>
                </td>
                <?php endwhile; ?>
            </tr>
        </tbody>
    </table>

</body>
</html>