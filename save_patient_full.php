<?php
session_start();
include 'dbconn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Linisin ang inputs para iwas SQL Injection
    $name      = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $age       = mysqli_real_escape_string($conn, $_POST['age']);
    $address   = mysqli_real_escape_string($conn, $_POST['address']);
    
    // Bite Details
    $bite_date = mysqli_real_escape_string($conn, $_POST['bite_date']);
    $category  = mysqli_real_escape_string($conn, $_POST['category']);
    $body_part = mysqli_real_escape_string($conn, $_POST['body_part']);

    // 2. SAVE PATIENT sa 'patients' table
    $sql_p = "INSERT INTO patients (patient_name, age, address) 
              VALUES ('$name', '$age', '$address')";
    
    if (mysqli_query($conn, $sql_p)) {
        // Kunin ang ID na kaka-generate lang para sa pasyenteng ito
        $p_id = mysqli_insert_id($conn); 

        // 3. AUTO-COMPUTE VACCINE DATES
        // Day 0 = Ngayon (Araw ng unang turok)
        $day0  = date('Y-m-d');
        $day3  = date('Y-m-d', strtotime($day0 . ' +3 days'));
        $day7  = date('Y-m-d', strtotime($day0 . ' +7 days'));
        $day28 = date('Y-m-d', strtotime($day0 . ' +28 days'));

        // 4. SAVE TO TRACKING TABLE
        // Dito papasok yung patient_id para magkadugtong ang record nila
        $sql_t = "INSERT INTO tracking (
                    patient_id, 
                    bite_date, 
                    category, 
                    body_part, 
                    day_0, 
                    day_3, 
                    day_7, 
                    day_28, 
                    d3_status, 
                    d7_status, 
                    d28_status
                  ) VALUES (
                    '$p_id', 
                    '$bite_date', 
                    '$category', 
                    '$body_part', 
                    '$day0', 
                    '$day3', 
                    '$day7', 
                    '$day28', 
                    'Pending', 
                    'Pending', 
                    'Pending'
                  )";

        if (mysqli_query($conn, $sql_t)) {
            // Success! Redirect sa appointments page na may success message
            header("Location: appointments.php?msg=success");
            exit();
        } else {
            // Error sa tracking table pero na-save ang patient
            echo "<div style='color:red; font-family:sans-serif; padding:20px;'>
                    <b>Tracking Error:</b> " . mysqli_error($conn) . "
                    <br>Patient was saved but schedule was not created.
                  </div>";
        }
    } else {
        // Error sa patients table
        echo "<div style='color:red; font-family:sans-serif; padding:20px;'>
                <b>Database Error:</b> " . mysqli_error($conn) . "
              </div>";
    }
} else {
    // Kapag sinubukang i-access ang file nang hindi nag-submit ng form
    header("Location: add_patient.php");
    exit();
}
?>