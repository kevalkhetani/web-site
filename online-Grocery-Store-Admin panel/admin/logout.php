<?php
session_start();

// YES → Logout
if (isset($_POST['confirm_logout'])) {
    session_unset();
    session_destroy();
    header("Location: ../login.php");
    exit();
}

// NO → Back to dashboard
if (isset($_POST['cancel_logout'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Logout | Admin Panel</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Favicon -->
<link rel="icon" href="assets/img/favicon.png" type="image/png">

<!-- Fonts & Icons -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
:root{
    --red:#ef4444;
    --dark:#0f172a;
    --muted:#64748b;
}

/* ===== BODY ===== */
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#020617,#1e293b);
}

/* ===== CARD ===== */
.logout-card{
    width:100%;
    max-width:420px;
    padding:45px;
    text-align:center;
    border-radius:26px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(20px);
    box-shadow:0 30px 60px rgba(0,0,0,0.35);
    animation:fadeUp .6s ease;
}

@keyframes fadeUp{
    from{opacity:0;transform:translateY(30px);}
    to{opacity:1;transform:translateY(0);}
}

/* ===== ICON ===== */
.icon{
    width:90px;
    height:90px;
    border-radius:50%;
    margin:0 auto 25px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:rgba(239,68,68,0.15);
    box-shadow:0 0 0 10px rgba(239,68,68,0.05);
}
.icon i{
    font-size:36px;
    color:#fecaca;
}

/* ===== TEXT ===== */
h2{
    color:#fff;
    font-size:26px;
    margin-bottom:10px;
}
p{
    color:#cbd5f5;
    font-size:15px;
    line-height:1.6;
    margin-bottom:35px;
}

/* ===== BUTTONS ===== */
.actions{
    display:flex;
    gap:14px;
}
.btn{
    flex:1;
    padding:14px;
    border:none;
    border-radius:14px;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:all .25s ease;
}

/* Cancel */
.btn-cancel{
    background:rgba(255,255,255,0.15);
    color:#e5e7eb;
}
.btn-cancel:hover{
    background:rgba(255,255,255,0.25);
    transform:translateY(-2px);
}

/* Logout */
.btn-logout{
    background:linear-gradient(135deg,#ef4444,#dc2626);
    color:#fff;
}
.btn-logout:hover{
    transform:translateY(-2px);
    box-shadow:0 15px 30px rgba(239,68,68,.45);
}

/* ===== FOOTER ===== */
.footer{
    margin-top:30px;
    font-size:12px;
    color:#94a3b8;
}
</style>
</head>

<body>

<div class="logout-card">

    <div class="icon">
        <i class="fas fa-right-from-bracket"></i>
    </div>

    <h2>Confirm Logout</h2>
    <p>
        You’re about to sign out from your admin account.<br>
        Do you really want to continue?
    </p>

    <form method="POST">
        <div class="actions">
            <button type="submit" name="cancel_logout" class="btn btn-cancel">
                Stay Here
            </button>
            <button type="submit" name="confirm_logout" class="btn btn-logout">
                Logout
            </button>
        </div>
    </form>

    <div class="footer">
        Online Grocery Store © 2026
    </div>

</div>

</body>
</html>
