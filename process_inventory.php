<?php
session_start();
include 'dbconn.php';

// Check if user is logged in for the Audit Trail
$current_user = $_SESSION['user_id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // --- 1. DELETE ACTION ---
    if ($action == 'delete') {
        $id = mysqli_real_escape_string($conn, $_POST['vaccine_id']);
        
        // Get brand name before deleting for the log
        $get_brand = mysqli_query($conn, "SELECT brand_name FROM inventory WHERE id = '$id'");
        $brand_data = mysqli_fetch_assoc($get_brand);
        $brand_name = $brand_data['brand_name'];

        $sql = "DELETE FROM inventory WHERE brand_name = '$brand_name'";
        
        if (mysqli_query($conn, $sql)) {
            logAction($conn, $current_user, "DELETE", "Deleted all stock entries for brand: $brand_name");
            header("Location: inventory.php?delete=success");
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }
    }

    // --- 2. RESTOCK ACTION ---
    if ($action == 'restock') {
        $id = mysqli_real_escape_string($conn, $_POST['vaccine_id']);
        $added_qty = mysqli_real_escape_string($conn, $_POST['added_qty']);

        // Get brand name for the log
        $get_brand = mysqli_query($conn, "SELECT brand_name FROM inventory WHERE id = '$id'");
        $brand_data = mysqli_fetch_assoc($get_brand);
        $brand_name = $brand_data['brand_name'];

        $sql = "UPDATE inventory SET stock_count = stock_count + $added_qty WHERE id = '$id'";
        
        if (mysqli_query($conn, $sql)) {
            logAction($conn, $current_user, "RESTOCK", "Added $added_qty units to $brand_name");
            header("Location: inventory.php?restock=success");
        } else {
            echo "Error updating stock: " . mysqli_error($conn);
        }
    }

    // --- 3. ADD NEW ACTION ---
    if ($action == 'add') {
        $brand = mysqli_real_escape_string($conn, $_POST['brand_name']);
        $stock = mysqli_real_escape_string($conn, $_POST['stock_count']);
        $price = mysqli_real_escape_string($conn, $_POST['price']);
        $expiry = mysqli_real_escape_string($conn, $_POST['expiration_date']);

        $sql = "INSERT INTO inventory (brand_name, stock_count, price, expiration_date, status, min_stock_level, unit) 
                VALUES ('$brand', '$stock', '$price', '$expiry', 'In Stock', 5, 'Units')";
        
        if (mysqli_query($conn, $sql)) {
            logAction($conn, $current_user, "ADD", "Added new vaccine: $brand with $stock units");
            header("Location: inventory.php?add=success");
        } else {
            echo "Error adding vaccine: " . mysqli_error($conn);
        }
    }
} else {
    header("Location: inventory.php");
    exit();
}
?>