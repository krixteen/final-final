<?php
// Siguraduhin na walang space sa itaas ng <?php tag na ito!
ob_start(); // Sinisigurado na gagana ang redirect kahit may accidental output
session_start();
include 'dbconn.php';

// Check kung naka-login na
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['loginbtn'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']); 

    $query = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            // SUCCESS: Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = !empty($user['fullname']) ? $user['fullname'] : $user['username'];
            $_SESSION['role'] = $user['role'];

            // Pinalitan natin ng JavaScript redirect para siguradong tutuloy kahit sa localhost
            echo "<script>window.location.href='dashboard.php';</script>";
            exit();
        } else {
            $error = "Mali ang password! Ang nilagay mo ay: " . htmlspecialchars($password);
        }
    } else {
        $error = "User not found! Walang account na may username na: " . htmlspecialchars($username);
    }
}
ob_end_flush();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - ABC Final</title>
    </head>
<body>
    </body>
</html>