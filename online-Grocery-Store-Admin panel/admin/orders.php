<?php
session_name('admin_panel');
session_start();

// Assuming admin login check happens in a header file.

/* ===============================
   DATABASE CONNECTION
================================ */
$conn = mysqli_connect("localhost","root","","online_grocery_store");
if(!$conn){
    die("Database Connection Failed");
}

/* ===============================
   FETCH ORDERS
================================ */
$orders = [];
$sql = "SELECT * FROM order_detail ORDER BY order_date DESC";
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Group by a unique key for each order
        $order_key = $row['user_name'] . '|' . $row['order_date'];
        if (!isset($orders[$order_key])) {
            $orders[$order_key] = [
                'user_name' => $row['user_name'],
                'customer_phone' => $row['customer_phone'],
                'customer_address' => $row['customer_address'],
                'order_date' => $row['order_date'],
                'items' => [],
                'grand_total' => 0,
            ];
        }
        $orders[$order_key]['items'][] = $row;
        $orders[$order_key]['grand_total'] += $row['total_amount'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Orders | Admin Panel</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/kaiadmin.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#f1f5f9;
    font-family: 'Public Sans', sans-serif;
}

.page-title {
    font-size: 23px;
    font-weight: 600;
    color: #444444;
    margin-bottom: 20px;
}

.order-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
    margin-bottom: 30px;
}

.order-header {
    padding: 1.25rem;
    border-bottom: 1px solid #ebecec;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.order-header .order-id {
    font-weight: 600;
    font-size: 1.1rem;
}

.customer-details p {
    margin-bottom: 0.5rem;
    font-size: 14px;
}

.customer-details i {
    width: 20px;
    text-align: center;
    margin-right: 5px;
    color: #1572E8;
}

.table thead th {
    background-color: #f6f9fc;
}
</style>
</head>
<body>
<div class="wrapper">
    <!-- Assuming a main panel and sidebar structure from kaiadmin template -->
    <div class="main-panel" style="width: 100%;">
        <div class="container">
            <div class="page-inner">
                <div class="page-header">
                    <h4 class="page-title">Customer Orders</h4>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <?php if (empty($orders)): ?>
                            <div class="card">
                                <div class="card-body text-center">
                                    <p class="text-muted">No orders found.</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($orders as $key => $order): ?>
                                <div class="card order-card">
                                    <div class="card-header order-header">
                                        <div>
                                            <div class="order-id">Order from: <?= htmlspecialchars($order['user_name']) ?></div>
                                            <small class="text-muted"><?= date('d M Y, h:i A', strtotime($order['order_date'])) ?></small>
                                        </div>
                                        <div class="text-end">
                                            <strong class="text-success fs-5">₹ <?= number_format($order['grand_total'], 2) ?></strong>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 customer-details">
                                                <h5 class="mb-3">Delivery Details</h5>
                                                <p><i class="bi bi-person-fill"></i> <strong>Name:</strong> <?= htmlspecialchars($order['user_name']) ?></p>
                                                <p><i class="bi bi-telephone-fill"></i> <strong>Phone:</strong> <?= htmlspecialchars($order['customer_phone']) ?></p>
                                                <p><i class="bi bi-geo-alt-fill"></i> <strong>Address:</strong> <?= htmlspecialchars($order['customer_address']) ?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <h5 class="mb-3">Order Items</h5>
                                                <table class="table table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>Product</th>
                                                            <th class="text-center">Qty</th>
                                                            <th class="text-end">Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($order['items'] as $item): ?>
                                                            <tr>
                                                                <td><?= htmlspecialchars($item['product_name']) ?></td>
                                                                <td class="text-center"><?= $item['product_quantity'] ?></td>
                                                                <td class="text-end">₹ <?= number_format($item['total_amount'], 2) ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>