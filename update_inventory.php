<?php
include 'dbconn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and get the inputs
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand_name']);
    $batch = mysqli_real_escape_string($conn, $_POST['batch_number']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock_count']);
    $price = mysqli_real_escape_string($conn, $_POST['price']); // Bagong field para sa presyo
    $expiry = mysqli_real_escape_string($conn, $_POST['expiration_date']);

    // Auto-compute status base sa stock
    $status = ($stock <= 10) ? 'Low Stock' : 'Stable';

    // Updated SQL Query: Isinama ang price='$price'
    $sql = "UPDATE inventory SET 
            brand_name='$brand', 
            batch_number='$batch', 
            stock_count='$stock', 
            price='$price', 
            expiration_date='$expiry',
            status='$status' 
            WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: inventory.php?updated=success");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>