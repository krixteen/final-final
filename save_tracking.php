<?php
// 1. Simulan ang session at i-connect sa database
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'dbconn.php';

if (isset($_POST['save_tracking'])) {
    // 2. Kunin ang mga data mula sa form
    // Siguraduhin na ang 'vaccine_id' ay ang numeric ID mula sa inventory table
    $patient_id = mysqli_real_escape_string($conn, $_POST['patient_id']);
    $vaccine_id = mysqli_real_escape_string($conn, $_POST['vaccine_id']);
    $dose_number = mysqli_real_escape_string($conn, $_POST['dose_number']);
    $date_given = mysqli_real_escape_string($conn, $_POST['date_given']);
    $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);

    // 3. STEP 1: I-check muna kung may stock pa sa Inventory
    $check_stock = mysqli_query($conn, "SELECT vials_in_stock, vaccine_name FROM inventory WHERE id = '$vaccine_id'");
    $inventory_data = mysqli_fetch_assoc($check_stock);

    if ($inventory_data['vials_in_stock'] <= 0) {
        // Kung zero na ang stock, itigil ang proseso at mag-error
        header("Location: tracking.php?error=out_of_stock");
        exit();
    }

    // 4. STEP 2: I-insert ang record sa vaccine_tracking table
    $insert_query = "INSERT INTO vaccine_tracking (patient_id, vaccine_id, dose_number, date_administered, remarks) 
                     VALUES ('$patient_id', '$vaccine_id', '$dose_number', '$date_given', '$remarks')";

    if (mysqli_query($conn, $insert_query)) {
        
        // 5. STEP 3: ETO ANG MAGIC - Bawasan ang stock sa Inventory (-1)
        $update_stock = "UPDATE inventory 
                         SET vials_in_stock = vials_in_stock - 1 
                         WHERE id = '$vaccine_id'";
        
        mysqli_query($conn, $update_stock);

        // 6. Redirect pabalik sa tracking page na may success message
        header("Location: tracking.php?status=success");
        exit();
    } else {
        // Error handling kung hindi nag-save
        echo "Error saving record: " . mysqli_error($conn);
    }
}
?>