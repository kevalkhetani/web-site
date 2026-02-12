<?php
require 'session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) $_POST['product_id'];
    $qty = (int) ($_POST['quantity'] ?? 1);

    if ($qty < 1) $qty = 1;

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }
}

header("Location: index.php");
exit;
