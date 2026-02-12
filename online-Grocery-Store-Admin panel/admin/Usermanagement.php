<?php 
include "auth_check.php";
$conn = new mysqli("localhost", "root", "", "online_grocery_store");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

/* ================= DELETE USER ================= */
if (isset($_GET['delete'])) {
    $uid = (int)$_GET['delete'];
    $conn->query("DELETE FROM user_detail WHERE User_id = $uid");
    header("Location: Usermanagement.php");
    exit;
}

/* ================= FETCH USERS ================= */
$result = $conn->query("SELECT User_id, User_name, User_email FROM user_detail ORDER BY User_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Management</title>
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
}
.table tbody tr:hover {
    background:#f0fdf4;
}

/* ===== BUTTONS ===== */
.btn-add {
    background: linear-gradient(135deg,#22c55e,#16a34a);
    color:#fff;
    border:none;
    border-radius:10px;
}
.btn-add:hover { opacity:.9; }

.btn-delete {
    background:#dc3545;
    color:#fff;
    border:none;
    border-radius:8px;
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
        <li><a href="Usermanagement.php" class="active"><i class="fas fa-users"></i>Users</a></li>
        <li><a href="productmanagement.php"><i class="fas fa-box"></i>Products</a></li>
        <li><a href="Categorymanagement.php"><i class="fas fa-th-large"></i>Categories</a></li>
        <li><a href="OrderManagement.php"><i class="fas fa-shopping-cart"></i>Orders</a></li>
        <li><a href="contactus.php"><i class="fas fa-address-book"></i>Contact Us</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
    </ul>
</div>

<!-- ===== MAIN CONTENT ===== -->
<div class="main-panel">
<div class="page-card">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title"><i class="fas fa-users text-success me-2"></i>User Management</h3>
    <a href="add user.php" class="btn btn-add"><i class="fas fa-user-plus me-1"></i> Add User</a>
</div>

<div class="table-responsive">
<table class="table table-bordered table-hover">
<thead>
<tr>
    <th>Id</th>
    <th>Name</th>
    <th>Email</th>
    <th width="120">Delete</th>
</tr>
</thead>
<tbody>

<?php
$i = 1;
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($row['User_name']) ?></td>
    <td><?= htmlspecialchars($row['User_email']) ?></td>
    <td>
        <a href="?delete=<?= $row['User_id'] ?>" class="btn btn-sm btn-delete"
           onclick="return confirm('')">
           Delete
        </a>
    </td>
</tr>
<?php }} else { ?>
<tr>
    <td colspan="4" class="text-muted py-3">No Users Found</td>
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
