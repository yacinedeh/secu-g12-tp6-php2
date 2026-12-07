<?php
// slide ?
session_start();

// slide 67
if (!isset($_SESSION['persons'])) {
    // slide ?
    header('Location: index.php');
    exit;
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

// slide ?
$json = json_encode(array('data' => $persons, 'lignes' => $lignes, 'points' => $points));
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form_page">
        <p class="json"><?php /* slide 25 */ echo htmlspecialchars($json); ?></p>
        <!-- slide 6 -->
        <form action="index.php" method="get">
            <button type="submit" class="btn add">Retour</button>
        </form>
    </div>
</body>
</html>
