<?php
session_start();
session_unset(); // Tanggalin lahat ng session variables
session_destroy(); // Sirain ang session
header("Location: index.php"); // Balik sa login page
exit();
?>