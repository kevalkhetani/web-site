<?php
$host = "localhost";   // Database Host
$user = "root";        // Database Username
$pass = "";            // Database Password
$dbname = "online_grocery_store";  // Database Name

// Create Connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check Connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
