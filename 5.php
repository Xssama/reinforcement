<?php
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
    <table>
        <thead>
            <th>modele</th>
            <th>reference</th>
            <th>prix_jour</th>
        </thead>
        <tbody>
            <?php 
                $velos_QE = $connection->prepare("SELECT * FROM velos");
                $velos_QE->execute();
                while($velo = $velos_QE->fetch()):
            ?>
            <tr>
                <td><?= htmlspecialchars($velo['modele']) ?></td>
                <td><?= htmlspecialchars($velo['reference']) ?></td>
                <td><?= htmlspecialchars($velo['prix_jour']) ?></td>

            </tr>
            <?php endwhile ?>
        </tbody>
    </table>
</body>
</html>