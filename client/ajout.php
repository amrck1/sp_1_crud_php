<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'ajout d'un client</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="container">
    <h2 class="bg-primary text-center text-white p-2 m-2">Ajout d'un client</h2>
    <form action="traitement.php" method="post">
        <label for="prenom" class="form-label">Prénom :</label>
        <input type="text" name="prenom" id="prenom" class="form-control" required>
        <label for="nom" class="form-label">Nom :</label>
        <input type="text" name="nom" id="nom" class="form-control" required>
        <label for="adresse" class="form-label">Adresse :</label>
        <input type="text" name="adresse" id="adresse" class="form-control" required>
        <input type="submit" value="Ajouter" class="btn btn-primary mt-2">
    </form>
</body>
</html>