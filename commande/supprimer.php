<?php
    include "../config.php";
    $id_commande=$_GET["id_commande"];
    $requete="DELETE FROM `commande` WHERE id_commande=$id_commande";
    $execution=mysqli_query($connexion,$requete);
    if ($execution) {
        header("location:../index.php");
    }
?>