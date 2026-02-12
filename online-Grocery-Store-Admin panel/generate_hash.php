<?php
// Run this file in your browser to get a hash for a password
// Example: http://localhost/.../generate_hash.php

$password = "123"; // Change this to the password you want to hash
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<strong>Password:</strong> " . $password . "<br>";
echo "<strong>Hash to insert in DB:</strong> " . $hash;
?>