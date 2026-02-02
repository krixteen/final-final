<?php
// Database connection details
$hostname = "localhost";
$username = "root";
$password = "";
$database = "bitecenterfinal";

$conn = mysqli_connect($hostname, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/**
 * logAction Function
 * Prevents "Fatal error: Cannot redeclare logAction()" by checking if it exists first.
 * Used for the Audit Trail feature.
 */
if (!function_exists('logAction')) {
    function logAction($conn, $user_id, $action, $details) {
        // Sanitize inputs to prevent SQL Injection
        $u_id = mysqli_real_escape_string($conn, $user_id);
        $act  = mysqli_real_escape_string($conn, $action);
        $dtls = mysqli_real_escape_string($conn, $details);
        
        $sql = "INSERT INTO audit_logs (user_id, action, details) 
                VALUES ('$u_id', '$act', '$dtls')";
                
        return mysqli_query($conn, $sql);
    }
}
?>