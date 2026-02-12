<?php
$conn = mysqli_connect("localhost","root","","online_grocery_store");
if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

echo "\n--- Table Structure: user_detail ---\n";
$result = mysqli_query($conn, "DESCRIBE user_detail");
if($result) {
    while($row = mysqli_fetch_assoc($result)) {
        echo "Field: " . str_pad($row['Field'], 20) . " Type: " . $row['Type'] . "\n";
    }
} else {
    echo "Error describing table: " . mysqli_error($conn);
}

echo "\n--- Users (First 5) ---\n";
$result = mysqli_query($conn, "SELECT User_id, User_name, User_email, User_password FROM user_detail LIMIT 5");
if($result) {
    while($row = mysqli_fetch_assoc($result)) {
        $len = strlen($row['User_password']);
        echo "ID: " . $row['User_id'] . "\n";
        echo "Name: " . $row['User_name'] . "\n";
        echo "Email: " . $row['User_email'] . "\n";
        echo "Pass: " . $row['User_password'] . "\n";
        echo "Len: " . $len . "\n";
        echo "--------------------------\n";
    }
} else {
    echo "Error selecting users: " . mysqli_error($conn);
}

echo "\n--- Password Verification Test for p@gmail.com ---\n";
$check_query = mysqli_query($conn, "SELECT User_password FROM user_detail WHERE User_email='p@gmail.com'");
if($check_query && mysqli_num_rows($check_query) > 0) {
    $row = mysqli_fetch_assoc($check_query);
    $hash = $row['User_password'];
    
    $candidates = ['123', '1234', '12345', '123456', 'password', 'admin', 'parin'];
    $found = false;
    foreach($candidates as $pass) {
        if(password_verify($pass, $hash)) {
            echo "MATCH FOUND! The password is: $pass\n";
            $found = true;
            break;
        }
    }
    if(!$found) {
        echo "No match found among common passwords.\n";
    }
} else {
    echo "User p@gmail.com not found for verification test.\n";
}
?>
