<?php
// Create user_cart table for persistent cart

$conn = mysqli_connect("localhost", "root", "", "online_grocery_store");
if(!$conn){
    die("Connection Failed");
}

$sql = "CREATE TABLE IF NOT EXISTS user_cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_product (user_id, product_id)
)";

if(mysqli_query($conn, $sql)){
    echo "✅ user_cart table created successfully!<br>";
    echo "You can delete this file now.";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
