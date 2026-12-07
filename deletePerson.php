<?php
// slide ?
session_start();

// slide 67
if (isset($_POST['id']) && isset($_SESSION['persons'])) {
    // slide 62
    $index = (int) $_POST['id'] - 1;

    // slide 67
    if (array_key_exists($index, $_SESSION['persons'])) {
        // slide ?
        unset($_SESSION['persons'][$index]);

        // slide 65
        $_SESSION['persons'] = array_values($_SESSION['persons']);
    }
}

// slide ?
header('Location: index.php');
exit;
