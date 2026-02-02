<?php 
session_start();
include 'dbconn.php'; 

if (isset($_POST['save_billing'])) {
    $patient_id = mysqli_real_escape_string($conn, $_POST['patient_id']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    
    // Base sa screenshot mo, ID 2 ang Verorab
    $vaccine_id = 2; 

    // 1. I-save ang Billing record
    $insert_query = "INSERT INTO billing (patient_id, service_description, amount, created_at) 
                     VALUES ('$patient_id', '$description', '$amount', NOW())";
    
    if (mysqli_query($conn, $insert_query)) {
        
        // 2. AUTO-DEDUCT: Binago ko ang 'quantity' sa 'stock_count' base sa DB mo
        $update_inventory = "UPDATE inventory 
                             SET stock_count = stock_count - 1 
                             WHERE id = '$vaccine_id' AND stock_count > 0";
        
        if (mysqli_query($conn, $update_inventory)) {
            
            // 3. AUTO-STATUS: I-update ang status base sa stock_count at min_stock_level
            $status_check = "UPDATE inventory 
                             SET status = CASE 
                                WHEN stock_count <= 0 THEN 'Out of Stock'
                                WHEN stock_count <= min_stock_level THEN 'Low Stock'
                                ELSE 'Available'
                             END
                             WHERE id = '$vaccine_id'";
            mysqli_query($conn, $status_check);
        }
        
        header("Location: billing.php?success=1");
        exit();
    }
}
?>