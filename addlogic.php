<?php
include 'dbconn.php';

if(isset($_POST['save_patient'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);

    $sql = "INSERT INTO patients (firstname, lastname, age, gender) 
            VALUES ('$fname', '$lname', '$age', '$gender')";

    if(mysqli_query($conn, $sql)) {
        header("Location: patients.php?success=1");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>