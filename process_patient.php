<?php
include 'dbconn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    // Kunin ang apt_id kung meron (galing sa hidden input natin sa patients.php)
    $apt_id = isset($_POST['apt_id']) ? mysqli_real_escape_string($conn, $_POST['apt_id']) : '';

    $sql = "INSERT INTO patients (patient_name, age, gender, contact_number, address) 
            VALUES ('$name', '$age', '$gender', '$contact', '$address')";

    if (mysqli_query($conn, $sql)) {
        
        // --- NEW LOGIC: ARCHIVE APPOINTMENT ---
        // Kapag may bitbit na apt_id, i-update ang status nito sa 'Visited'
        if (!empty($apt_id)) {
            $update_apt = "UPDATE appointments SET status = 'Visited' WHERE id = '$apt_id'";
            mysqli_query($conn, $update_apt);
        }

        header("Location: patients.php?msg=added");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>