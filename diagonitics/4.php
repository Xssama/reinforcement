<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>formulaire</title>
</head>
<body>
    <?php 
        if (isset($_POST['add'])) :
            $prix = trim($_POST['prix']);
            $options = [
                "options" => [
                    "max_range" => 50000,
                    "min_range" => 1000
                ]
            ];
            if (filter_var($prix, FILTER_VALIDATE_INT, $options) === false) :
    ?>
            <p> l'entrer: <?= htmlspecialchars($prix) ?> est pas valide!</p>
    <?php  else : ?>
            <p> l'entrer: <?= $prix ?> est valide!</p>
    <?php endif; ?>
    <?php endif; ?>
    <form method="POST">
        <label for="prix">prix: </label>
        <input type="text" name="prix" value="<?= htmlspecialchars($_POST['prix'] ?? "") ?>">
        <button type="submit" name="add">submit</button>
    </form>
</body>
</html>