<?php
    include "../config.php";
    $id_commande=$_GET["id_commande"];
    $requete="SELECT * FROM `commande` INNER JOIN client ON client.id_client=commande.id_client WHERE id_commande=$id_commande";
    $execution=mysqli_query($connexion,$requete);
    $commande=mysqli_fetch_assoc($execution);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de modification d'une commande</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="container">
    <h2 class="bg-primary text-center text-white p-2 m-2">Modification d'une commande</h2>
    <form action="traitement_modifier.php" method="post">

        <input type="hidden" name="id_commande" value="<?php echo $commande["id_commande"];?>">

        <label for="nom_commande" class="form-label">Nom du produit :</label>
        <input type="text" name="nom_commande" id="nom_commande" class="form-control" value="<?php echo $commande["nom_commande"];?>" required>
        <label for="prix" class="form-label">Prix :</label>
        <input type="text" name="prix" id="prix" class="form-control" value="<?php echo $commande["prix"];?>" required>
        <label for="id_client" class="form-label">Client :</label>
        <select name="id_client" id="id_client" class="form-select">
            
            <?php
                include "../config.php";
                $requete="SELECT * FROM `client`";
                $execution=mysqli_query($connexion,$requete);
                while($client=mysqli_fetch_assoc($execution)):
                
            ?>
            <option value="<?php echo $client["id_client"] ?>"><?php echo $client["nom"] ?></option>
            <?php endwhile; ?>
        </select>
        <input type="submit" value="Modifier" class="btn btn-primary mt-2">
    </form>
</body>
</html>