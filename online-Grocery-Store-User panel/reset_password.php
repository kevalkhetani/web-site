<?php
$conn = mysqli_connect("localhost","root","","online_grocery_store");
if(!$conn){
    die("Database Connection Failed");
}

$email = "p@gmail.com";
$new_pass = "123";
$new_hash = password_hash($new_pass, PASSWORD_DEFAULT);

$sql = "UPDATE user_detail SET User_password='$new_hash' WHERE User_email='$email'";
if(mysqli_query($conn, $sql)){
    echo "Password for $email reset to '$new_pass' successfully.\n";
} else {
    echo "Error updating password: " . mysqli_error($conn);
}
?>
