<?php
session_start();
include 'dbconn.php';

if (isset($_POST['save_tracking'])) {
    // 1. Kunin ang mga data mula sa form
    $patient_id = mysqli_real_escape_string($conn, $_POST['patient_id']);
    $vaccine_id = mysqli_real_escape_string($conn, $_POST['vaccine_id']); // Siguraduhin na nakuha ito
    $animal_type = mysqli_real_escape_string($conn, $_POST['animal_type']);
    $bite_site = mysqli_real_escape_string($conn, $_POST['bite_site']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $weight = mysqli_real_escape_string($conn, $_POST['weight']);
    $day_0 = mysqli_real_escape_string($conn, $_POST['day_0']);
    $day_3 = mysqli_real_escape_string($conn, $_POST['day_3']);
    $day_7 = mysqli_real_escape_string($conn, $_POST['day_7']);
    $day_28 = mysqli_real_escape_string($conn, $_POST['day_28']);

    // STEP 1: I-check kung may stock pa
    $check_stock = mysqli_query($conn, "SELECT stock_count FROM inventory WHERE id = '$vaccine_id'");
    $inv = mysqli_fetch_assoc($check_stock);

    if (!$inv || $inv['stock_count'] <= 0) {
        echo "<script>alert('Error: Out of stock na ang brand na ito o hindi nahanap ang vaccine!'); window.location='tracking.php';</script>";
        exit();
    }

    // STEP 2: I-insert sa tracking table (DINAGDAGAN NG vaccine_id)
    $sql = "INSERT INTO tracking (patient_id, vaccine_id, animal_type, bite_site, category, weight, day_0, day_3, day_7, day_28, status) 
            VALUES ('$patient_id', '$vaccine_id', '$animal_type', '$bite_site', '$category', '$weight', '$day_0', '$day_3', '$day_7', '$day_28', 'Ongoing')";

    if (mysqli_query($conn, $sql)) {
        
        // STEP 3: Automatic bawas sa Inventory
        $update_inventory = "UPDATE inventory SET stock_count = stock_count - 1 WHERE id = '$vaccine_id'";
        mysqli_query($conn, $update_inventory);

        header("Location: tracking.php?status=success");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>