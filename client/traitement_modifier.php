<?php
    include "../config.php";

    if ($_SERVER['REQUEST_METHOD']=="POST") {
        $id_client=$_POST["id_client"];
        $prenom = $_POST["prenom"];
        $nom = $_POST["nom"];
        $adresse = $_POST["adresse"];

        $requete="UPDATE `client` SET `prenom`='$prenom',`nom`='$nom',`adresse`='$adresse' WHERE id_client=$id_client";
        $execution=mysqli_query($connexion,$requete);

        if ($execution) {
            header("location:../index.php");
        }
    }
?>