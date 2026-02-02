<?php
include 'dbconn.php';

if(isset($_GET['id']) && isset($_GET['column'])) {
    $id = $_GET['id'];
    $column = $_GET['column']; // d3_status, d7_status, o d28_status
    
    // I-update ang status ng specific day
    $sql = "UPDATE tracking SET $column = 'Done' WHERE id = '$id'";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: appointments.php?msg=VisitConfirmed");
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>