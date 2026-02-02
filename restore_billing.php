<?php
include 'dbconn.php';
if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    // Ibalik sa 0 ang is_deleted para lumitaw ulit sa Billing List
    $sql = "UPDATE payments SET is_deleted = 0 WHERE track_id = '$id'";
    if(mysqli_query($conn, $sql)) {
        header("Location: history.php?restored=success");
    }
}
?>