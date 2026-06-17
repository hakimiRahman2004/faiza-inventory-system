<?php
session_start();
include "config/database.php";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM user WHERE Username='$username' AND Password='$password'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);

        $_SESSION['user'] = $user['Username'];
        $_SESSION['id'] = $user['User_ID'];
        $_SESSION['role'] = $user['Role']; 

        if($user['Role'] == 'Admin') {
            header("Location: dashboard.php"); 
            exit();
        } 
        elseif($user['Role'] == 'Employee') {
            header("Location: employee_dashboard.php"); 
            exit();
        } 
        elseif($user['Role'] == 'Customer') {
            header("Location: customer_store.php"); 
            exit();
        }
        else {
            header("Location: dashboard.php");
            exit();
        }

    } else {
        $error = "Invalid Username or Password combination!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarikat Faiza - Inventory Login</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: linear-gradient(rgba(6, 78, 59, 0.8), rgba(2, 44, 34, 0.95)), url('bg.jpg') no-repeat center center fixed !important;
            background-size: cover !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        /* Modern Modern Split Card Container */
        .split-container {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 24px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 850px;
            overflow: hidden;
            display: flex;
        }

        /* Left Side: Brand Showcase */
        .brand-side {
            background: rgba(2, 44, 34, 0.45);
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            width: 45%;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Right Side: Form Controls */
        .form-side {
            padding: 50px 45px;
            width: 55%;
            background: rgba(255, 255, 255, 0.03);
        }

        .custom-input {
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
            padding: 14px 15px 14px 45px !important; 
            border-radius: 12px !important;
            font-size: 0.95rem;
        }

        .custom-input::placeholder {
            color: rgba(255, 255, 255, 0.5) !important;
        }

        .custom-input:focus {
            background: rgba(255, 255, 255, 0.15) !important;
            border-color: #ffc107 !important;
            box-shadow: 0 0 10px rgba(255, 193, 7, 0.4) !important;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 22px;
        }

        .input-group-custom i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.5);
            z-index: 4;
            font-size: 1.1rem;
        }

        .btn-login {
            background-color: #ffc107 !important;
            border: none !important;
            color: #022c22 !important;
            font-weight: 700;
            padding: 14px !important;
            border-radius: 12px !important;
            letter-spacing: 0.5px;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-login:hover {
            background-color: #e0a800 !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.35);
        }

        /* Responsive styling for small laptops / mobiles */
        @media (max-width: 768px) {
            .split-container {
                flex-direction: column;
                max-width: 430px;
            }
            .brand-side {
                width: 100%;
                padding: 35px 20px 20px 20px;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            .form-side {
                width: 100%;
                padding: 35px 30px;
            }
        }
    </style>
</head>
<body>

<div class="split-container">
    
    <div class="brand-side text-white">
        <div class="mb-3 animate-bounce">
            <i class="bi bi-flower3 text-warning" style="font-size: 4rem; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));"></i>
        </div>
        <h3 class="fw-bold tracking-wide mb-1" style="letter-spacing: 1px;">FAIZA</h3>
        <span class="badge bg-warning text-dark fw-bold mb-3 px-3 py-1.5 rounded-pill" style="font-size: 0.75rem;">INVENTORY SYSTEM</span>
        <p class="text-white-50 small px-2">Premium quality grain tracking, batch analysis and resource distribution logistics hub.</p>
    </div>
    
    <div class="form-side text-white d-flex flex-column justify-content-center">
        
        <div class="mb-4">
            <h4 class="fw-bold mb-1">Welcome Back</h4>
            <p class="text-white-50 small">Please log in to manage your corporate account</p>
        </div>

        <?php if(isset($error)): ?>
            <div class='alert alert-danger border-0 bg-danger bg-opacity-25 text-white small mb-4 py-3' role='alert'>
                <i class="bi bi-exclamation-circle-fill me-2"></i><?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group-custom">
                <i class="bi bi-person-badge"></i>
                <input class="form-control custom-input" type="text" name="username" placeholder="Username / Account ID" required autocomplete="off">
            </div>

            <div class="input-group-custom">
                <i class="bi bi-shield-lock"></i>
                <input class="form-control custom-input" type="password" name="password" placeholder="Password" required>
            </div>

            <button class="btn btn-login w-100 mt-2 shadow-sm d-flex align-items-center justify-content-center gap-2" name="login">
                SIGN IN SECURELY <i class="bi bi-arrow-right-circle-fill"></i>
            </button>
        </form>
        
        <div class="mt-4 pt-2 text-center text-md-start d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="text-white-50 small">New supplier or client?</span>
                <a href="customer_register.php" class="text-warning small fw-bold text-decoration-none ms-1 hover-underline">Create Account</a>
            </div>
        </div>
        
        <div class="mt-4 pt-3 border-top border-white border-opacity-10 text-white-50" style="font-size: 0.75rem;">
            &copy; 2026 Syarikat Faiza Sdn. Bhd. All Rights Reserved.
        </div>
    </div>

</div>

</body>
</html>