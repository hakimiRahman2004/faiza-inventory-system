<?php
include "config/database.php";

if(isset($_POST['register'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // ABSOLUTE SECURITY CONFIGURATION: External web registrations default strictly to Customer status
    $role = 'Customer';
    $role_id = 3;

    // Validate account data isolation by ensuring Username uniqueness
    $check_user = mysqli_query($conn, "SELECT * FROM user WHERE Username='$username'");
    
    if(mysqli_num_rows($check_user) > 0) {
        $error = "This username is already registered! Please choose a different identification name.";
    } else {
        // Commit new customer authorization payload directly into the 'user' relational ledger
        $sql = "INSERT INTO user (Username, Password, Role_ID, Role) VALUES ('$username', '$password', $role_id, '$role')";
        
        if(mysqli_query($conn, $sql)){
            $success = "Your premium client profile has been provisioned successfully! Please proceed to login.";
        } else {
            $error = "Profile generation transaction aborted: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarikat Faiza - Premium Registration</title>
    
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

        /* Modern Split Card Container Matching Login Matrix */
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

        /* Left Side: Premium Brand Marketing Element */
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

        /* Right Side: Execution Registration Frame */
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

        .btn-register {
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

        .btn-register:hover {
            background-color: #e0a800 !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.35);
        }

        /* Responsive Breakpoints */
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
    
    <!-- Left Side: Grain Brand Info Box -->
    <div class="brand-side text-white">
        <div class="mb-3">
            <!-- Dedicated Agriculture Moisture / Rice Grain Identity Icon -->
            <i class="bi bi-moisture text-warning" style="font-size: 4rem; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));"></i>
        </div>
        <h3 class="fw-bold tracking-wide mb-1" style="letter-spacing: 1px;">JOIN US</h3>
        <span class="badge bg-warning text-dark fw-bold mb-3 px-3 py-1.5 rounded-pill" style="font-size: 0.75rem;">CLIENT PORTAL</span>
        <p class="text-white-50 small px-2">Registering grants immediate access to premium grain catalog allocations, transparent invoicing systems, and distribution schedules.</p>
    </div>
    
    <!-- Right Side: Registration Controls -->
    <div class="form-side text-white d-flex flex-column justify-content-center">
        
        <div class="mb-4">
            <h4 class="fw-bold mb-1">Create Account</h4>
            <p class="text-white-50 small">Configure your custom client credentials below</p>
        </div>

        <?php if(isset($error)): ?>
            <div class='alert alert-danger border-0 bg-danger bg-opacity-25 text-white small mb-4 py-3' role='alert'>
                <i class="bi bi-exclamation-circle-fill me-2"></i><?= $error; ?>
            </div>
        <?php endif; ?>

        <?php if(isset($success)): ?>
            <div class='alert alert-success border-0 bg-success bg-opacity-25 text-white small mb-4 py-3' role='alert'>
                <i class="bi bi-check-circle-fill me-2"></i><?= $success; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group-custom">
                <i class="bi bi-box-seam"></i>
                <input class="form-control custom-input" type="text" name="username" placeholder="Choose Your Username" required autocomplete="off">
            </div>

            <div class="input-group-custom">
                <i class="bi bi-shield-lock-fill"></i>
                <input class="form-control custom-input" type="password" name="password" placeholder="Create Secure Password" required>
            </div>

            <button class="btn btn-register w-100 mt-2 shadow-sm d-flex align-items-center justify-content-center gap-2" name="register">
                CREATE CLIENT ACCOUNT <i class="bi bi-arrow-right-circle-fill"></i>
            </button>
        </form>
        
        <div class="mt-4 pt-2 text-center text-md-start">
            <span class="text-white-50 small">Already registered?</span>
            <a href="index.php" class="text-warning small fw-bold text-decoration-none ms-1 hover-underline">Log In Here</a>
        </div>
        
        <div class="mt-4 pt-3 border-top border-white border-opacity-10 text-white-50" style="font-size: 0.75rem;">
            &copy; 2026 Syarikat Faiza Sdn. Bhd. All Rights Reserved.
        </div>
    </div>

</div>

</body>
</html>