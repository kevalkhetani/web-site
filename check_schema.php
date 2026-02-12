<?php
$conn = mysqli_connect("localhost", "root", "", "online_grocery_store");
$res = mysqli_query($conn, "DESCRIBE user_order");
while ($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
?>
