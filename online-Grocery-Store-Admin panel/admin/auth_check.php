<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name('admin_panel');
    session_start();
}

if(!isset($_SESSION['admin_login'])){
    // Redirect to Admin Panel Login
    header("Location: ../login.php");
    exit();
}
?>
