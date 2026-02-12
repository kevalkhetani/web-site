<?php include "auth_check.php";

/* ================= DATABASE ================= */
$conn = new mysqli("localhost","root","","online_grocery_store");
if($conn->connect_error){ die("DB Error"); }

/* ================= COUNTS ================= */
$user     = $conn->query("SELECT COUNT(*) total FROM user_detail")->fetch_assoc();
$order    = $conn->query("SELECT COUNT(*) total FROM order_detail")->fetch_assoc();
$category = $conn->query("SELECT COUNT(*) total FROM category_detail")->fetch_assoc();
$product  = $conn->query("SELECT COUNT(*) total FROM product_detail")->fetch_assoc();

/* ================= DAY GRAPH ================= */
$dQ=$conn->query("
SELECT DAY(order_date) as d, COUNT(*) as t
FROM order_detail 
WHERE YEAR(order_date)=YEAR(CURDATE()) 
AND MONTH(order_date)=MONTH(CURDATE()) 
GROUP BY d
ORDER BY d
");

$days = [];     // x-axis labels (dates)
$dData = [];    // y-axis values (orders)
while($r=$dQ->fetch_assoc()){
    $days[] = $r['d'];    // day number (1,2,3...)
    $dData[] = $r['t'];   // order quantity
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="assets/img/favicon.png" type="image/png">

<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/fonts.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<style>
body{background:#f1f5f9;font-family:'Public Sans',sans-serif}
.sidebar{position:fixed;left:0;top:0;width:260px;height:100%;background:linear-gradient(180deg,#020617,#0f172a);color:#cbd5e1;padding-top:20px}
.logo-header{text-align:center;margin-bottom:20px;border-bottom:1px solid rgba(255,255,255,.08);padding-bottom:20px}
.logo-header img{height:40px}
.nav-secondary{list-style:none;padding:0}
.nav-secondary a{display:flex;align-items:center;padding:13px 22px;margin:6px 12px;border-radius:12px;color:#cbd5e1;text-decoration:none;font-weight:500;transition:.3s}
.nav-secondary a i{width:26px;margin-right:18px;font-size:16px}
.nav-secondary a:hover{background:rgba(255,255,255,.08);color:#fff;transform:translateX(6px)}
.nav-secondary .active{background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff;font-weight:600}
.main-panel{margin-left:260px;padding:35px}
.stat-cards{display:flex;flex-wrap:wrap;gap:25px;margin-bottom:40px;justify-content:center}
.stat-card{flex:1;min-width:180px;border-radius:20px;color:#fff;padding:25px;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;box-shadow:0 15px 40px rgba(0,0,0,.12);transition:all .3s;cursor:pointer;text-decoration:none;}
.stat-card:hover{transform:translateY(-6px);box-shadow:0 20px 50px rgba(0,0,0,.2)}
.stat-icon{font-size:48px;opacity:.9;margin-bottom:15px;}
.stat-info h2{font-size:36px;font-weight:700;margin:0}
.stat-info span{opacity:.85;font-size:16px;margin-top:6px;display:block}
.bg-users{background:linear-gradient(135deg,#6366f1,#4f46e5)}
.bg-orders{background:linear-gradient(135deg,#22c55e,#16a34a)}
.bg-categories{background:linear-gradient(135deg,#fbbf24,#f59e0b)}
.bg-products{background:linear-gradient(135deg,#38bdf8,#0ea5e9)}
.graph-card{background:#fff;border-radius:20px;padding:25px;box-shadow:0 15px 40px rgba(0,0,0,.1)}
.graph-title{font-weight:700;font-size:18px;margin-bottom:15px}
</style>
</head>
<body>

<div class="sidebar">
 <div class="logo-header"><img src="assets/img/Untitled.jpg"></div>
 <ul class="nav-secondary">
   <li><a href="index.php" class="active"><i class="fas fa-chart-line"></i><span>Dashboard</span></a></li>
   <li><a href="admin list.php"><i class="fas fa-user-shield"></i><span>Admins</span></a></li>
   <li><a href="Usermanagement.php"><i class="fas fa-users"></i><span>Users</span></a></li>
   <li><a href="productmanagement.php"><i class="fas fa-box"></i><span>Products</span></a></li>
   <li><a href="Categorymanagement.php"><i class="fas fa-th-large"></i><span>Categories</span></a></li>
   <li><a href="OrderManagement.php"><i class="fas fa-shopping-cart"></i><span>Orders</span></a></li>
   <li><a href="contactus.php"><i class="fas fa-address-book"></i><span>Contact Us</span></a></li>
   <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
 </ul>
</div>

<div class="main-panel">
<h3 class="fw-bold mb-4"> Dashboard Overview</h3>

<div class="stat-cards">
 <!-- Clickable Stat Cards -->
 <a href="Usermanagement.php" class="stat-card bg-users">
    <i class="fas fa-users stat-icon"></i>
    <div class="stat-info">
       <h2><?= $user['total'] ?></h2>
       <span>Total Users</span>
    </div>
 </a>

 <a href="OrderManagement.php" class="stat-card bg-orders">
    <i class="fas fa-shopping-cart stat-icon"></i>
    <div class="stat-info">
       <h2><?= $order['total'] ?></h2>
       <span>Total Orders</span>
    </div>
 </a>

 <a href="Categorymanagement.php" class="stat-card bg-categories">
    <i class="fas fa-th-large stat-icon"></i>
    <div class="stat-info">
       <h2><?= $category['total'] ?></h2>
       <span>Total Categories</span>
    </div>
 </a>

 <a href="productmanagement.php" class="stat-card bg-products">
    <i class="fas fa-box stat-icon"></i>
    <div class="stat-info">
       <h2><?= $product['total'] ?></h2>
       <span>Total Products</span>
    </div>
 </a>
</div>

<div class="row g-4">
 <div class="col-12">
   <div class="graph-card">
     <div class="graph-title"> Day Wise Orders (Current Month)</div>
     <canvas id="dayChart"></canvas>
   </div>
 </div>
</div>
</div>

<script>
// Register DataLabels plugin
Chart.register(ChartDataLabels);

const ctx = document.getElementById('dayChart').getContext('2d');

// Create nice gradient
const gradient = ctx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(16, 185, 129, 0.4)'); // Emerald/Green top
gradient.addColorStop(1, 'rgba(16, 185, 129, 0.05)'); // Faded bottom

const opt = {
    responsive: true,
    plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: '#1e293b',
            padding: 12,
            titleFont: { size: 13 },
            bodyFont: { size: 13 },
            callbacks: {
                label: function(context) {
                    return ' Orders: ' + context.parsed.y;
                }
            }
        },
        datalabels: {
            align: 'top',
            anchor: 'end',
            offset: 4,
            backgroundColor: function(context) {
                return context.dataset.data[context.dataIndex] < 10 ? '#ef4444' : '#10b981'; // Red or Green bg for label
            },
            borderRadius: 4,
            color: 'white',
            font: { weight: 'bold', size: 10 },
            formatter: Math.round
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            title: { display: true, text: 'Orders Quantity', color: '#64748b' },
            grid: { color: '#e2e8f0', borderDash: [5, 5] },
            ticks: { color: '#64748b' }
        },
        x: {
            grid: { display: false },
            title: { display: true, text: 'Date (Day)', color: '#64748b' },
            ticks: { color: '#64748b' }
        }
    }
};

// Day Graph Line Chart with Gradient and Conditional Points
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($days) ?>,
        datasets: [{
            label: 'Day Orders',
            data: <?= json_encode($dData) ?>,
            borderColor: '#10b981', // Consistent Emerald Green Line
            backgroundColor: gradient,
            fill: true,
            tension: 0, // Sharp lines
            pointRadius: 3,
            pointHoverRadius: 5,
            pointBackgroundColor: function(context) {
                // Red dot if < 10, Green otherwise
                var val = context.dataset.data[context.dataIndex];
                return val < 10 ? '#ef4444' : '#10b981';
            },
            pointBorderColor: '#ffffff',
            pointBorderWidth: 2
        }]
    },
    options: opt
});
</script>

</body>
</html>
