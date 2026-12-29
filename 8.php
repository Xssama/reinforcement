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
            <th>client</th>
            <th>prix_jour</th>
        </thead>
        <tbody>
            <?php 
                $location_QE = $connection->prepare("SELECT v.modele, l.client, v.prix_jour FROM locations AS l
                INNER JOIN velos AS v ON v.id = l.velo_id");
                $location_QE->execute();
                while($location = $location_QE->fetch()):
            ?>
            <tr>
                <td><?= htmlspecialchars($location['modele']) ?></td>
                <td><?= htmlspecialchars($location['client']) ?></td>
                <td><?= htmlspecialchars($location['prix_jour']) ?></td>

            </tr>
            <?php endwhile ?>
        </tbody>
    </table>
</body>
</html>