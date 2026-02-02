<?php
session_start();
include 'dbconn.php';

if (isset($_POST['loginbtn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check kung tama ang column names: useremail, userpassword
    $sql = "SELECT * FROM users WHERE useremail='$email' AND userpassword='$password' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $userdata = mysqli_fetch_assoc($result);
        
        // I-set ang session. Siguraduhin na 'id', 'username', at 'role' ay existing columns sa table mo.
        $_SESSION['userid'] = $userdata['id'];
        $_SESSION['full_name'] = $userdata['username']; 
        $_SESSION['role'] = $userdata['role']; 
        
        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: index.php?error=failed");
        exit();
    }
}
?>