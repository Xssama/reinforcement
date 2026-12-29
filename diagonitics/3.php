<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>formulaire</title>
</head>
<body>
    <?php 
        if (isset($_POST['add-user'])) {
            echo "bonjour " . $_POST['name'] . " !";
        }
    ?>
    <form method="POST">
        <label for="name">Nom: </label>
        <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? "") ?>">
        <button type="submit" name="add-user">submit</button>
    </form>
</body>
</html>