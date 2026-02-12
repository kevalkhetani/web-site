<?php
session_name('admin_panel');
session_start();

/* DATABASE CONNECTION */
$conn = mysqli_connect("localhost","root","","online_grocery_store");
if(!$conn){
    die("Database Connection Failed");
}

$error = "";

if(isset($_POST['login'])){

    $email    = mysqli_real_escape_string($conn, $_POST['admin_email']);
    $password = $_POST['admin_password'];

    $query = "SELECT * FROM admin_detail WHERE admin_email='$email'";
    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) == 1){

        $admin = mysqli_fetch_assoc($result);

        // 1. Check if password matches hash (Secure)
        if(password_verify($password, $admin['admin_password'])){
            session_regenerate_id(true);
            $_SESSION['admin_id']    = $admin['admin_id'];
            $_SESSION['admin_name']  = $admin['admin_name'];
            $_SESSION['admin_email'] = $admin['admin_email'];
            $_SESSION['admin_login'] = true;
            header("Location: admin/index.php");
            exit;
        }
        // 2. Check if password matches plain text (Legacy & Migration)
        else if($password == $admin['admin_password']){
            // Upgrade to hash
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            $uid = $admin['admin_id'];
            mysqli_query($conn, "UPDATE admin_detail SET admin_password='$new_hash' WHERE admin_id='$uid'");

            session_regenerate_id(true);
            $_SESSION['admin_id']    = $admin['admin_id'];
            $_SESSION['admin_name']  = $admin['admin_name'];
            $_SESSION['admin_email'] = $admin['admin_email'];
            $_SESSION['admin_login'] = true;
            header("Location: admin/index.php");
            exit;
        } else {
            $error = "❌ Invalid email or password";
        }

    }else{
        $error = "❌ Admin not found in database";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Secure Login</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #198754;
            --secondary: #28a745;
            --accent: #d4edda;
            --dark-bg: #f0f2f5;
            --card-bg: rgba(255, 255, 255, 0.95);
            --border: rgba(0, 0, 0, 0.1);
            --text: #212529;
            --text-dim: #6c757d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: var(--dark-bg);
            background-image: url('../online-Grocery-Store-User panel/is.jpg');
            background-size: cover;
            background-position: center;
            position: relative;
        }

        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(3px);
        }

        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .glass-card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 60px 45px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        }

        .header {
            text-align: center;
            margin-bottom: 45px;
        }

        .icon-box {
            width: 84px;
            height: 84px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            box-shadow: 0 10px 25px rgba(25, 135, 84, 0.3);
            transition: all 0.5s ease;
            color: white;
        }

        .glass-card:hover .icon-box {
            transform: rotate(0deg) scale(1.05);
        }

        .icon-box i {
            font-size: 38px;
            color: #fff;
        }

        h1 {
            font-size: 32px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: var(--text-dim);
            font-size: 15px;
        }

        .input-group {
            margin-bottom: 24px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 1px;
            padding-left: 5px;
        }

        .input-field {
            position: relative;
        }

        .input-field i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-dim);
            font-size: 18px;
            transition: all 0.3s ease;
        }

        input {
            width: 100%;
            padding: 18px 20px 18px 55px;
            background: #f8f9fa;
            border: 1px solid var(--border);
            border-radius: 16px;
            color: var(--text);
            font-size: 16px;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            background: #fff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.15);
        }

        input:focus + i {
            color: var(--primary);
        }

        .password-toggle {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-dim);
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 5px;
        }

        .password-toggle:hover {
            color: var(--text);
        }

        .extra-links {
            display: flex;
            justify-content: flex-end;
            margin-top: -10px;
            margin-bottom: 30px;
        }

        .extra-links a {
            color: var(--text-dim);
            text-decoration: none;
            font-size: 13px;
            transition: color 0.3s ease;
        }

        .extra-links a:hover {
            color: var(--primary);
        }

        .login-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 16px;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(25, 135, 84, 0.25);
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(25, 135, 84, 0.4);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .error-toast {
            background: rgba(255, 71, 87, 0.1);
            border: 1px solid rgba(255, 71, 87, 0.3);
            border-radius: 12px;
            padding: 15px;
            color: #ff4757;
            font-size: 14px;
            text-align: center;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            color: var(--text-dim);
            font-size: 13px;
        }

        .footer i {
            color: #ff4757;
            margin: 0 4px;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .glass-card {
                padding: 40px 25px;
            }
            h1 { font-size: 26px; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="glass-card">
            <div class="header">
                <div class="icon-box">
                    <i class="fas fa-leaf"></i>
                </div>
                <h1>Admin Login</h1>
                <p class="subtitle">Secure access to grocery management</p>
            </div>

            <?php if($error != ""){ ?>
                <div class="error-toast">
                    <i class="fas fa-circle-exclamation"></i>
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form method="POST">
                <div class="input-group">
                    <label>Email Address</label>
                    <div class="input-field">
                        <input type="email" name="admin_email" placeholder="admin@example.com" required>
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <div class="input-field">
                        <input type="password" name="admin_password" id="password" placeholder="••••••••" required>
                        <i class="fas fa-lock"></i>
                        <span class="password-toggle" onclick="togglePassword()">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </span>
                    </div>
                </div>

                <div class="extra-links">
                    <a href="Forgotpassword.php">Forgot password?</a>
                </div>

                <button type="submit" name="login" class="login-btn">
                    <span>Sign In</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <div class="footer">
                &copy; 2026 Crafted with <i class="fas fa-heart"></i> for Quality Service
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>
