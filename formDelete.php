<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form_page">
        <!-- slide 6 -->
        <form action="deletePerson.php" method="post">
            <p>
                <label for="id">ID:</label>
                <input type="number" id="id" name="id" min="1" required>
            </p>
            <button type="submit" class="btn delete">Supprimer</button>
            <a href="index.php" class="btn cancel">Annuler</a>
        </form>
    </div>
</body>
</html>
