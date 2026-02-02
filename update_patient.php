<?php
include 'dbconn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $sql = "UPDATE patients SET patient_name='$name', contact_number='$contact', address='$address' WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: patients.php?msg=updated");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>