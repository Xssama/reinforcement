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
        $velo_id = $_GET['id'];
        $velo_QE = $connection->prepare('SELECT * FROM velos
            WHERE id=:velo_id
        ');
        try {
            $velo_QE->execute([
            ':velo_id' => $velo_id
            ]);
            $velo = $velo_QE->fetch();
        } catch (PDOException $e) {
            echo "Erreur: " . $e->getMessage();
        
        }
    ?>
    <?php 
        if (isset($_POST['modifier-velo'])) {
            $prix = $_POST['prix'] * 100;

            $add_bycicle_QE = $connection->prepare("UPDATE velos
                SET prix_jour=:prix
                WHERE id=:velo_id");
            try {
                $add_bycicle_QE->execute([
                    ':prix' => $prix,
                    ':velo_id' => $velo_id
                ]);

                echo "<p> le velo etait modifier avec succee.";
            } catch (PDOException $e) {
                echo "Erreur: " . $e->getMessage();
            }            
        }
    ?>

    <form method="POST"">
        
        <label for="prix">Prix (DH)</label>
        <input type="number" name="prix" value="<?= htmlspecialchars($velo['prix_jour'] / 100) ?>">

        <button type="submit" name="modifier-velo">modifier</button>
    </form>
</body>
</html>