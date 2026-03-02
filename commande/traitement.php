<?php
    include "../config.php";

    if ($_SERVER['REQUEST_METHOD']=="POST") {
        $nom_commande = $_POST["nom_commande"];
        $prix = $_POST["prix"];
        $id_client = $_POST["id_client"];

        $requete="INSERT INTO `commande`(`nom_commande`, `prix`, `id_client`) VALUES ('$nom_commande','$prix','$id_client')";
        $execution=mysqli_query($connexion,$requete);

        if ($execution) {
            header("location:../index.php");
        }
    }
?>