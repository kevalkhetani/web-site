<?php
$conn = mysqli_connect("localhost", "root", "", "online_grocery_store");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

echo "--- order_detail schema ---\n";
$res = mysqli_query($conn, "DESCRIBE order_detail");
while ($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}

echo "\n--- place_order schema ---\n";
$res = mysqli_query($conn, "DESCRIBE place_order");
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        print_r($row);
    }
} else {
    echo "place_order table does not exist.\n";
}
?>
