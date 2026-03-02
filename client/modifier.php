<?php
    include "../config.php";
    $id_client=$_GET["id_client"];
    $requete="SELECT * FROM `client` WHERE id_client=$id_client";
    $execution=mysqli_query($connexion,$requete);
    $client=mysqli_fetch_assoc($execution);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de modification d'un client</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="container">
    <h2 class="bg-primary text-center text-white p-2 m-2">Modification d'un client</h2>
    <form action="traitement_modifier.php" method="post">

        <input type="hidden" name="id_client" value="<?php echo $client["id_client"];?>">
        <label for="prenom" class="form-label">Préom :</label>
        <input type="text" name="prenom" id="prenom" class="form-control" value="<?php echo $client["prenom"];?>" required>
        <label for="nom" class="form-label">Nom :</label>
        <input type="text" name="nom" id="nom" class="form-control" value="<?php echo $client["nom"];?>" required>
        <label for="adresse" class="form-label">Adresse :</label>
        <input type="text" name="adresse" id="adresse" class="form-control" value="<?php echo $client["adresse"];?>" required>
        <input type="submit" value="Modifier" class="btn btn-primary mt-2">
    </form>
</body>
</html>