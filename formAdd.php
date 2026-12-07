<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form_page">
        <!-- slide 6 -->
        <form action="addPerson.php" method="post">
            <p>
                <label for="nom">Nom:</label>
                <input type="text" id="nom" name="nom" required>
            </p>
            <p>
                <label for="prenom">Prénom:</label>
                <input type="text" id="prenom" name="prenom" required>
            </p>
            <p>
                <label for="points">Points:</label>
                <input type="number" id="points" name="points" required>
            </p>
            <button type="submit" class="btn add">Ajouter</button>
            <a href="index.php" class="btn cancel">Annuler</a>
        </form>
    </div>
</body>
</html>
