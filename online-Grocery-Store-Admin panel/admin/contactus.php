<?php 
include "auth_check.php";

// ================= DATABASE CONNECTION =================
$conn = new mysqli("localhost", "root", "", "online_grocery_store");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// ================= DELETE MESSAGE =================
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $type = isset($_GET['type']) ? $_GET['type'] : 'contact';

    if($type == 'order'){
        if(isset($_GET['name']) && isset($_GET['date'])){
            $name = $conn->real_escape_string($_GET['name']);
            $date = $conn->real_escape_string($_GET['date']);
            $conn->query("DELETE FROM order_detail WHERE user_name = '$name' AND order_date = '$date'");
            $conn->query("DELETE FROM place_order WHERE full_name = '$name' AND order_date = '$date'");
        }
    } else {
        $conn->query("DELETE FROM contact_us WHERE id = $id");
    }
    header("Location: contactus.php");
    exit;
}

// ================= FETCH MESSAGES =================
$sql = "
SELECT 
    id, your_name, your_email, subject, your_message, created_at, 'contact' as type 
FROM contact_us 

UNION ALL 

SELECT 
    MIN(od.order_id) as id, 
    od.user_name as your_name, 
    po.mobile_number as your_email, 
    'Checkout Order' as subject, 
    po.delivery_address as your_message, 
    od.order_date as created_at, 
    'order' as type 
FROM order_detail od
LEFT JOIN place_order po 
    ON od.user_name = po.full_name 
    AND od.order_date = po.order_date
GROUP BY od.user_name, od.order_date 

ORDER BY created_at DESC
";

$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="assets/img/favicon.png" type="image/png">

<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/fonts.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ===== BODY ===== */
body {
    background:#f1f5f9;
    font-family:'Public Sans',sans-serif;
    margin:0;
    padding:0;
}

/* ===== SIDEBAR ===== */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100%;
    background: linear-gradient(180deg,#020617,#0f172a);
    color:#cbd5e1;
    padding-top:20px;
    transition: all 0.3s;
}

.sidebar .logo-header {
    text-align:center;
    margin-bottom:20px;
    border-bottom:1px solid rgba(255,255,255,.08);
    padding-bottom:20px;
}

.sidebar .logo-header img {
    height:40px;
}

.nav-secondary {
    list-style: none;
    padding-left:0;
}

.nav-secondary a {
    display:flex;
    align-items:center;
    padding:12px 20px;
    margin:6px 12px;
    border-radius:12px;
    text-decoration:none;
    color:#cbd5e1;
    font-weight:500;
    transition:0.3s;
}

.nav-secondary a i {
    margin-right:12px;
    width:20px;
    text-align:center;
}

.nav-secondary a:hover {
    background: rgba(255,255,255,.08);
    color:#fff !important;
    transform: translateX(6px);
}

.nav-secondary .active {
    background: linear-gradient(135deg,#22c55e,#16a34a);
    color:#fff !important;
    font-weight:600;
}

/* ===== MAIN PANEL ===== */
.main-panel {
    margin-left:260px;
    padding:35px;
}

/* ===== PAGE CARD ===== */
.page-card {
    background:#fff;
    border-radius:18px;
    padding:28px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

/* ===== PAGE TITLE ===== */
.page-title {
    font-weight:700;
    font-size:22px;
}

/* ===== TABLE ===== */
.table thead {
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:#fff;
}
.table th, .table td {
    text-align:center;
    vertical-align:middle;
    padding:8px;
}
.table tbody tr:hover {
    background:#f0fdf4;
}

/* ===== BADGES & BUTTONS ===== */
.user-badge{
    background:#198754;
    color:#fff;
    padding:4px 10px;
    border-radius:12px;
    font-size:13px;
}

.btn-delete {
    background:#dc3545;
    color:#fff;
    border:none;
    border-radius:8px;
    padding: 5px 10px;
}
.btn-delete:hover {
    background:#bb2d3b;
    color:#fff;
}
</style>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <div class="logo-header">
        <img src="assets/img/Untitled.jpg" alt="Logo">
    </div>

    <ul class="nav-secondary">
        <li><a href="index.php"><i class="fas fa-chart-line"></i>Dashboard</a></li>
        <li><a href="admin list.php"><i class="fas fa-user-shield"></i>Admins</a></li>
        <li><a href="Usermanagement.php"><i class="fas fa-users"></i>Users</a></li>
        <li><a href="productmanagement.php"><i class="fas fa-box"></i>Products</a></li>
        <li><a href="Categorymanagement.php"><i class="fas fa-th-large"></i>Categories</a></li>
        <li><a href="OrderManagement.php"><i class="fas fa-shopping-cart"></i>Orders</a></li>
        <li><a href="contactus.php" class="active"><i class="fas fa-address-book"></i>Contact Us</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
    </ul>
</div>

<!-- ===== MAIN CONTENT ===== -->
<div class="main-panel">
<div class="page-card">

<h3 class="page-title mb-4"><i class="fas fa-address-book text-success me-2"></i>Contact Us</h3>

<div class="table-responsive">
<table class="table table-bordered table-hover">
<thead>
<tr>
    <th>Id</th>
    <th>Name</th>
    <th>Email</th>
    <th>message</th>
    <th>Date</th>
    <th>Delete</th>
</tr>
</thead>
<tbody>
<?php
$i = 1;
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){ 
        // Create dynamic delete link based on type
        $deleteLink = "?delete=" . $row['id'] . "&type=" . $row['type'];
        if($row['type'] == 'order'){
            $deleteLink .= "&name=" . urlencode($row['your_name']) . "&date=" . urlencode($row['created_at']);
        }
?>
<tr>
    <td><?= $i++ ?></td>
    <td><span class="user-badge"><?= htmlspecialchars($row['your_name']); ?></span></td>
    <td><?= htmlspecialchars($row['your_email']); ?></td>
    <td style="max-width: 300px;"><?= htmlspecialchars($row['your_message']); ?></td>
    <td><?= date("d M Y", strtotime($row['created_at'])); ?></td>
    <td>
        <a href="<?= $deleteLink ?>" class="btn btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete this?');">
            <i class="fas fa-trash-alt"></i>
        </a>
    </td>
</tr>
<?php }} else { ?>
<tr>
    <td colspan="6" class="text-center text-muted py-3">No Messages Found</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

</div>
</div>

<script src="assets/js/core/bootstrap.bundle.min.js"></script>
</body>
</html>