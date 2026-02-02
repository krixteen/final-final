<?php
session_start();
include 'dbconn.php';

// Siguraduhin na ang user ay naka-login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // I-update ang status pabalik sa 0 (Active)
    $sql = "UPDATE patients SET status = 0 WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        // I-redirect pabalik sa history.php na may success message
        header("Location: history.php?restored=success");
        exit();
    } else {
        // Kung magka-error, i-redirect na may error message
        header("Location: history.php?restored=error");
        exit();
    }
} else {
    // Kung walang ID na nakuha, balik sa history
    header("Location: history.php");
    exit();
}
?>