<?php
session_start();

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "online_grocery_store");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// ================= VARIABLES =================
$msg = "";
$showPasswordForm = false;
$email = "";

// ================= STEP 1: CHECK EMAIL =================
if (isset($_POST['check_email'])) {
    $email = trim($_POST['email']);

    $check = $conn->query("SELECT * FROM admin_detail WHERE admin_email='$email'");
    if ($check->num_rows == 1) {
        $showPasswordForm = true;
        $msg = "✅ Email verified! Enter new password.";
    } else {
        $msg = "❌ Email not found!";
    }
}

// ================= STEP 2: CHANGE PASSWORD =================
if (isset($_POST['change_password'])) {
    $email = trim($_POST['email']);
    $new_password = trim($_POST['new_password']);

    $update = $conn->query("UPDATE admin_detail SET admin_password='$new_password' WHERE admin_email='$email'");
    if ($update) {
        $msg = "✅ Password updated successfully! Redirecting to login...";
        $showPasswordForm = false;
        header("Refresh: 2; url=login.php");
    } else {
        $msg = "❌ Password update failed!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* ===== BODY ===== */
body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Segoe UI', sans-serif;
    background: #0f172a;
    overflow: hidden;
}

/* ===== GLASS CARD ===== */
.glass-card {
    width: 100%;
    max-width: 400px;
    background: rgba(255,255,255,0.1);
    border-radius: 20px;
    backdrop-filter: blur(20px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.6);
    padding: 40px 30px;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.2);
}

/* ===== TITLE ===== */
.glass-card h3 {
    color: #22c55e;
    font-size: 1.9rem;
    font-weight: 700;
    margin-bottom: 25px;
}

/* ===== ALERT ===== */
.alert {
    font-size: 14px;
    padding: 10px 15px;
    border-radius: 12px;
}

/* ===== INPUTS ===== */
.form-floating>.form-control {
    background: rgba(255,255,255,0.15);
    border: none;
    border-radius: 12px;
    color: #fff;
}

.form-floating>.form-control:focus {
    border: 1px solid #22c55e;
    box-shadow: 0 0 8px rgba(34,197,94,0.4);
}

.form-floating>label {
    color: #fff;
}

/* ===== PASSWORD TOGGLE ===== */
.input-group-text {
    background: rgba(255,255,255,0.15);
    border-left: none;
    cursor: pointer;
}

/* ===== BUTTON ===== */
.btn-main {
    background: linear-gradient(135deg,#22c55e,#16a34a);
    border: none;
    color: #fff;
    font-weight: 700;
    border-radius: 14px;
    padding: 12px;
    width: 100%;
}

.btn-main:hover {
    background: linear-gradient(135deg,#16a34a,#22c55e);
}

/* ===== LINK ===== */
a {
    color: #fff;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="glass-card">
    <h3><i class="bi bi-shield-lock me-2"></i>Forgot Password</h3>

    <?php if (!empty($msg)): ?>
        <div class="alert alert-info"><?= htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <!-- STEP 1 -->
    <?php if (!$showPasswordForm): ?>
        <form method="POST" autocomplete="off">
            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
                <label>Email Address</label>
            </div>

            <button type="submit" name="check_email" class="btn btn-main">
                Verify Email
            </button>
        </form>
    <?php endif; ?>

    <!-- STEP 2 -->
    <?php if ($showPasswordForm): ?>
        <form method="POST" autocomplete="off">
            <input type="hidden" name="email" value="<?= htmlspecialchars($email); ?>">

            <div class="form-floating mb-3">
                <div class="input-group">
                    <input type="password" name="new_password" id="new_password" class="form-control" placeholder="New Password" required>
                    <span class="input-group-text" onclick="togglePassword()">
                        <i class="bi bi-eye-slash" id="eyeIcon"></i>
                    </span>
                </div>
            </div>

            <button type="submit" name="change_password" class="btn btn-main">
                Change Password
            </button>
        </form>
    <?php endif; ?>

    <div class="mt-3">
        <a href="login.php">← Back to Login</a>
    </div>
</div>

<script>
function togglePassword() {
    const pwd = document.getElementById("new_password");
    const eye = document.getElementById("eyeIcon");

    if (pwd.type === "password") {
        pwd.type = "text";
        eye.classList.replace("bi-eye-slash","bi-eye");
    } else {
        pwd.type = "password";
        eye.classList.replace("bi-eye","bi-eye-slash");
    }
}
</script>

</body>
</html>
