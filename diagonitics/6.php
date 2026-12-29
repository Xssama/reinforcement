<?php

use Dba\Connection;

    try {
        $host = "localhost";
        $dbname = "velo_nador";
        $user = "root";
        $password = "";
        $connection = new PDO(
            "mysql:host=$host; dbname=$dbname",
            $user, $password
        );

    } catch (PDOException $e) {
        echo "Erreur: " . $e->getMessage();
        die();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>velos</title>
</head>
<body>
    <?php 
        if (isset($_POST['ajouter-velo'])) {
            $modele = $_POST['modele'];
            $reference = $_POST['reference'];
            $prix = $_POST['prix'] * 100;

            $add_bycicle_QE = $connection->prepare("INSERT INTO velos (modele, reference, prix_jour)
                VALUES (:modele, :reference, :prix)");
            try {
                $add_bycicle_QE->execute([
                    ':modele' => $modele,
                    ':reference' => $reference,
                    ':prix' => $prix
                ]);

                echo "<p> le velo etait enregistrer avec succee.";
            } catch (PDOException $e) {
                echo "Erreur: " . $e->getMessage();
            }            
        }
    ?>

    <form method="POST"">
        <label for="modele">Modele: </label>
        <input type="text" name="modele">
        <label for="reference">Reference</label>
        <input type="text" name="reference">
        <label for="prix">Prix (DH)</label>
        <input type="number" name="prix">

        <button type="submit" name="ajouter-velo">ajouter</button>
    </form>
</body>
</html>