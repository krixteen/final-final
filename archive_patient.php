<?php
session_start();
include 'dbconn.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // I-update ang status sa 1
    $sql = "UPDATE patients SET status = 1 WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        // REDIRECT AGAD: Dito ang sikreto para hindi lumabas yung blank page
        header("Location: patients.php?msg=archived");
        exit();
    }
}
?>