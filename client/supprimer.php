<?php
    include "../config.php";
    $id_client=$_GET["id_client"];
    $requete="DELETE FROM `client` WHERE id_client=$id_client";
    $execution=mysqli_query($connexion,$requete);
    if ($execution) {
        header("location:../index.php");
    }
?>