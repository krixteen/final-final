<?php
session_start();
include 'dbconn.php';

if (isset($_GET['id']) && isset($_GET['amt'])) {
    $track_id = mysqli_real_escape_string($conn, $_GET['id']);
    $amount = mysqli_real_escape_string($conn, $_GET['amt']);

    // I-check kung may record na sa payments
    $check = mysqli_query($conn, "SELECT id FROM payments WHERE track_id = '$track_id'");
    
    if (mysqli_num_rows($check) > 0) {
        // Kung meron na, i-update lang sa Paid
        $sql = "UPDATE payments SET status = 'Paid', amount_paid = '$amount' WHERE track_id = '$track_id'";
    } else {
        // Kung wala pa, mag-insert ng bago
        $sql = "INSERT INTO payments (track_id, amount_paid, status) VALUES ('$track_id', '$amount', 'Paid')";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: billing_list.php?payment=success");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>