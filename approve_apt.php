<?php
// approve_apt.php
session_start();
include 'dbconn.php';

// Check kung naka-login ang staff bago mag-approve
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // I-update ang status ng appointment
    $sql = "UPDATE appointments SET status = 'Scheduled' WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        // Kapag success, babalik sa appointments page na may success message
        header("Location: appointments.php?msg=approved");
    } else {
        // Kapag may error sa SQL
        echo "Error updating record: " . mysqli_error($conn);
    }
} else {
    // Kapag walang ID na nakuha, balik sa main page
    header("Location: appointments.php");
}
?>