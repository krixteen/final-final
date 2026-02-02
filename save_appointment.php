<?php
session_start();
include 'dbconn.php';

// Kunin ang data mula sa SweetAlert form
$patient_id = $_GET['patient_id'] ?? null;
$date       = $_GET['date'] ?? null;
$reason     = $_GET['reason'] ?? null;

if ($patient_id && $date && $reason) {
    // Siguraduhin na tugma ang column names dito sa ginawa nating SQL sa taas
    $sql = "INSERT INTO appointments (patient_id, appointment_date, reason, status) 
            VALUES ('$patient_id', '$date', '$reason', 'Scheduled')";

    if (mysqli_query($conn, $sql)) {
        header("Location: appointments.php?msg=saved");
        exit();
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
} else {
    echo "Error: Missing fields. Please fill up the form correctly.";
}
?>