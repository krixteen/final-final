<?php
include 'dbconn.php';

// Username at Password na gusto mo
$user = 'admin';
$pass = 'admin123';

// I-hash natin ang password para safe
$hashed_password = password_hash($pass, PASSWORD_DEFAULT);

// Linisin ang lumang admin at mag-insert ng bago
mysqli_query($conn, "DELETE FROM users WHERE username = '$user'");
$sql = "INSERT INTO users (username, password, full_name, role) 
        VALUES ('$user', '$hashed_password', 'System Administrator', 'Admin')";

if(mysqli_query($conn, $sql)) {
    echo "<h1>Success!</h1>";
    echo "Username: <b>admin</b><br>";
    echo "Password: <b>admin123</b><br><br>";
    echo "Puwede mo na itong i-login sa <a href='index.php'>index.php</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>