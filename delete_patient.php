<?php
include 'dbconn.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Dahil sa database setup natin (ON DELETE CASCADE),
    // automatic na mabubura rin ang tracking records ng patient na ito.
    $sql = "DELETE FROM patients WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: patients.php?msg=deleted");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>