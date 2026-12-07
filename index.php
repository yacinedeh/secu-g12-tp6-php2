<?php
// slide ?
session_start();

// slide ?
if (!isset($_SESSION['persons'])) {
    // slide 64
    $_SESSION['persons'] = array(
        array('nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5),
        array('nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10),
        array('nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15)
    );
}

// slide 60
$persons = $_SESSION['persons'];

// slide 65
$lignes = count($persons);

// slide 60
$points = 0;

// slide 69
foreach ($persons as $person) {
    // slide 66
    $points += $person['points'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <table>
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
                <th class="col_chkbox">Select</th>
            </tr>
            <?php
            // slide 60
            $numero = 1;

            // slide 69
            foreach ($persons as $person) {
                // slide ?
                $nom = htmlspecialchars($person['nom']);
                $prenom = htmlspecialchars($person['prenom']);

                // slide 27
                echo "<tr class='row'>";
                echo "<td class='col_number'>$numero</td>";
                echo "<td class='col_text'>$nom</td>";
                echo "<td class='col_text'>$prenom</td>";
                echo "<td class='col_number'>" . $person['points'] . "</td>";
                echo "<td class='col_chkbox'><input type='checkbox'></td>";
                echo "</tr>";

                // slide 66
                $numero++;
            }
            ?>
        </table>

        <div class="summary">
            <span id="p1"><?php /* slide 25 */ echo $lignes; ?> ligne(s)</span>
            <span id="p3">Total point(s)= <?php /* slide 25 */ echo $points; ?></span>
        </div>

        <div class="controls">
            <!-- slide 6 -->
            <form action="dataJson.php" method="get">
                <button type="submit" class="btn console">Console Tableau</button>
            </form>
            <!-- slide 6 -->
            <form action="formDelete.php" method="get">
                <button type="submit" class="btn delete">Supprimer</button>
            </form>
            <!-- slide 6 -->
            <form action="formAdd.php" method="get">
                <button type="submit" class="btn add">Ajouter</button>
            </form>
        </div>
    </div>
</body>
</html>
