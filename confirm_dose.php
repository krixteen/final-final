<?php
include 'dbconn.php';

if (isset($_GET['id']) && isset($_GET['dose'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $doseField = mysqli_real_escape_string($conn, $_GET['dose']);

    // 1. Kunin muna ang vaccine_id para malaman kung anong bawas sa inventory
    $get_vaccine = mysqli_query($conn, "SELECT vaccine_id FROM tracking WHERE id = '$id'");
    $row = mysqli_fetch_assoc($get_vaccine);
    $v_id = $row['vaccine_id'];

    // 2. I-update ang status ng specific dose (d3_status, d7_status, o d28_status)
    $update_sql = "UPDATE tracking SET $doseField = 'Done' WHERE id = '$id'";

    if (mysqli_query($conn, $update_sql)) {
        // 3. AUTOMATIC: Bawasan ang stock sa Inventory ng 1 unit
        // Ginamit ko ang 'stock_count' base sa huling code mo sa Inventory
        mysqli_query($conn, "UPDATE inventory SET stock_count = stock_count - 1 WHERE id = '$v_id'");
        
        // Balik sa appointments.php na may success message
        header("Location: appointments.php?status=dose_confirmed");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>