<?php
// slide ?
session_start();

// slide 67
if (isset($_POST['nom']) && isset($_POST['prenom']) && isset($_POST['points'])) {
    // slide 63
    $_SESSION['persons'][] = array(
        'nom' => $_POST['nom'],
        'prenom' => $_POST['prenom'],
        // slide 62
        'points' => (int) $_POST['points']
    );
}

// slide ?
header('Location: index.php');
exit;
