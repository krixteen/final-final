<?php
include 'dbconn.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // I-update ang status ng buong vaccination course ng pasyente
    $sql = "UPDATE tracking SET status = 'Completed' WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        // Kapag success, ibabalik ka sa tracking page na may success message
        header("Location: tracking.php?msg=course_completed");
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
} else {
    header("Location: tracking.php");
}
?>