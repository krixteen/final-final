<?php
include 'dbconn.php';

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Check muna kung may record na sa payments
    $check = mysqli_query($conn, "SELECT * FROM payments WHERE track_id = '$id'");
    
    if(mysqli_num_rows($check) > 0) {
        // I-update lang ang is_deleted status
        $sql = "UPDATE payments SET is_deleted = 1 WHERE track_id = '$id'";
    } else {
        // Kung wala pang payment record, gawa tayo ng bago na naka-archive na agad
        $sql = "INSERT INTO payments (track_id, status, is_deleted) VALUES ('$id', 'Pending', 1)";
    }
    
    if(mysqli_query($conn, $sql)) {
        header("Location: billing_list.php?msg=archived");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>