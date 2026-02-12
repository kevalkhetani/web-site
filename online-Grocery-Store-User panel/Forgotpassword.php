<?php
$conn = mysqli_connect("localhost","root","","online_grocery_store");
if(!$conn){
    die("Database Connection Failed");
}

$msg = "";
$msg_type = "danger";
$showPasswordForm = false;
$email = "";

/* ===============================
   STEP 1 : VERIFY EMAIL
================================ */
if(isset($_POST['check_email'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $res = mysqli_query($conn, "SELECT User_id FROM user_detail WHERE User_email='$email'");
    if(mysqli_num_rows($res) == 1){
        $showPasswordForm = true;
        $msg = "Email verified. Set new password.";
        $msg_type = "success";
    } else {
        $msg = "Email not found!";
        $msg_type = "danger";
    }
}

/* ===============================
   STEP 2 : CHANGE PASSWORD
================================ */
if(isset($_POST['change_password'])){
    $email = $_POST['email'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if($new_password != $confirm_password){
        $msg = "Passwords do not match!";
        $msg_type = "danger";
        $showPasswordForm = true;
    } else {

        $hash = password_hash($new_password, PASSWORD_DEFAULT);

        $update = mysqli_query($conn,
            "UPDATE user_detail SET User_password='$hash' WHERE User_email='$email'");

        if($update){
            $msg = "Password changed successfully. Login now.";
            $msg_type = "success";
            $showPasswordForm = false;
        } else {
            $msg = "Password update failed!";
            $msg_type = "danger";
            $showPasswordForm = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password | Online Grocery Store</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background-image: url('is.jpg');
    background-size: cover;
    background-position: center;
    min-height:100vh;
    font-family: 'Segoe UI', sans-serif;
}
body::before{
    content:"";
    position:fixed;
    inset:0;
    background: rgba(0,0,0,0.6);
    z-index:-1;
}

/* CENTER BOX */
.login-wrapper{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.login-box{
    background: rgba(255,255,255,0.97);
    width:400px;
    padding:35px 30px;
    border-radius:20px;
    box-shadow:0 18px 45px rgba(0,0,0,0.45);
    animation:fadeIn .6s ease;
}
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

.login-box h3{
    text-align:center;
    font-weight:800;
    color:#1b5e20;
}

.form-control{
    border-radius:12px;
    height:48px;
    padding-left:45px;
}

.input-icon{
    position:absolute;
    left:15px;
    top:50%;
    transform:translateY(-50%);
    color:#2f7d32;
}

.btn-main{
    background:linear-gradient(135deg,#2f7d32,#1b5e20);
    border:none;
    border-radius:12px;
    padding:12px;
    font-weight:700;
}
.btn-main:hover{opacity:.9;}
</style>
</head>

<body>

<div class="login-wrapper">
<div class="login-box">

    <div class="text-center mb-3">
        <img src="images/image.png" height="65">
    </div>

    <h3>Reset Password 🔐</h3>
    <p class="text-center text-muted mb-4">Secure your account again</p>

    <?php if($msg!=""): ?>
        <div class="alert alert-<?= $msg_type ?> text-center p-2">
            <?= $msg ?>
        </div>
    <?php endif; ?>

    <!-- ================= EMAIL VERIFY ================= -->
    <?php if(!$showPasswordForm): ?>
    <form method="POST">

        <div class="mb-3 position-relative">
            <i class="bi bi-envelope input-icon"></i>
            <input type="email" name="email" class="form-control"
                   placeholder="Registered Email" required>
        </div>

        <button name="check_email" class="btn btn-main w-100">
            Verify Email
        </button>
    </form>
    <?php endif; ?>

    <!-- ================= RESET PASSWORD ================= -->
    <?php if($showPasswordForm): ?>
    <form method="POST">

        <input type="hidden" name="email" value="<?= $email ?>">

        <div class="mb-3 position-relative">
            <i class="bi bi-lock input-icon"></i>
            <input type="password" name="new_password" class="form-control"
                   placeholder="New Password" required>
        </div>

        <div class="mb-3 position-relative">
            <i class="bi bi-shield-lock input-icon"></i>
            <input type="password" name="confirm_password" class="form-control"
                   placeholder="Confirm Password" required>
        </div>

        <button name="change_password" class="btn btn-main w-100">
            Change Password
        </button>
    </form>
    <?php endif; ?>

    <div class="text-center mt-3">
        <a href="login.php" class="text-success fw-bold text-decoration-none">
            ← Back to Login
        </a>
    </div>

</div>
</div>

</body>
</html>
