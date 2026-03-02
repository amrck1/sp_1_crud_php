<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'ajout d'une commande</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="container">
    <h2 class="bg-primary text-center text-white p-2 m-2">Ajout d'une commande</h2>
    <form action="traitement.php" method="post">
        <label for="nom_commande" class="form-label">Nom du produit :</label>
        <input type="text" name="nom_commande" id="nom_commande" class="form-control" required>
        <label for="prix" class="form-label">Prix :</label>
        <input type="number" name="prix" id="prix" class="form-control" required>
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

        <input type="submit" value="Ajouter" class="btn btn-primary mt-2">
    </form>
</body>
</html>