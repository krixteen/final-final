<?php
session_start();
include 'dbconn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // SQL query para hanapin ang user
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    // Dito natin malalaman kung may error sa database connection o query
    if (!$result) {
        die("Database Error: " . mysqli_error($conn));
    }

    if ($row = mysqli_fetch_assoc($result)) {
        // I-check natin kung plain text o hashed ang password
        if (password_verify($password, $row['password']) || $password == $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['full_name'] = $row['full_name'];

            header("Location: dashboard.php");
            exit();
        } else {
            // Kung nahanap ang username pero hindi tugma ang password
            die("Mali ang password! Ang nilagay mo ay: " . htmlspecialchars($password));
        }
    } else {
        // Kung walang ganitong username sa database
        die("User not found! Walang account na may username na: " . htmlspecialchars($username));
    }
}
?>