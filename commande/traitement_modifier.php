<?php
    include "../config.php";

    if ($_SERVER['REQUEST_METHOD']=="POST") {
        $id_commande=$_POST["id_commande"];
        $nom_commande = $_POST["nom_commande"];
        $prix = $_POST["prix"];
        $id_client = $_POST["id_client"];

        $requete="UPDATE `commande` SET `nom_commande`='$nom_commande',`prix`='$prix',`id_client`='$id_client' WHERE id_commande=$id_commande";
        $execution=mysqli_query($connexion,$requete);

        if ($execution) {
            header("location:../index.php");
        }
    }
?>