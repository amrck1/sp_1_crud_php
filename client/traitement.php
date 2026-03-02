<?php
    include "../config.php";

    if ($_SERVER['REQUEST_METHOD']=="POST") {
        $prenom = $_POST["prenom"];
        $nom = $_POST["nom"];
        $adresse = $_POST["adresse"];
        
        $requete="INSERT INTO `client`(`prenom`, `nom`, `adresse`) VALUES ('$prenom','$nom','$adresse')";
        $execution=mysqli_query($connexion,$requete);

        if ($execution) {
            header("location:../index.php");
        }
    }
?>