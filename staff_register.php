<?php
// Safely initialize the session state without duplicate configuration conflicts
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "config/database.php";

/* STRICT SECURITY CHECK:
   Using strtolower() ensures compliance regardless of whether the session role 
   is stored as 'Admin' or 'admin', shielding the route against unauthorized session mutation.
*/
if (!isset($_SESSION['user']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_POST['register_staff'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    // Define systemic Role_ID assignments mapping to structural privileges
    $role_id = ($role == 'Admin') ? 1 : 2;

    // Validate if the input username already occupies an active database record identity
    $check_user = mysqli_query($conn, "SELECT * FROM user WHERE Username='$username'");
    
    if (mysqli_num_rows($check_user) > 0) {
        $error = "Registration aborted! This staff username is already allocated within the system.";
    } else {
        // Construct transaction entry payload for the new corporate user account profile
        $sql = "INSERT INTO user (Username, Password, Role_ID, Role) VALUES ('$username', '$password', $role_id, '$role')";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Staff account has been successfully credentialed as <strong>$role</strong>!";
        } else {
            $error = "Database execution engine structural fault: " . mysqli_error($conn);
        }
    }
}
?>

<?php include "includes/header.php"; ?>

<style>
    body {
        background: linear-gradient(rgba(4, 47, 31, 0.82), rgba(2, 22, 17, 0.95)), url('bg.jpg') no-repeat center center fixed !important;
        background-size: cover !important;
        min-height: 100vh;
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        color: #ffffff;
    }

    /* Unified Glassmorphic Pill Header Layout */
    .glass-pill-header {
        background: rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 14px;
    }

    /* Premium Modern Glassmorphism Card Container */
    .glass-form-card {
        background: rgba(255, 255, 255, 0.07) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-radius: 16px;
        padding: 35px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4) !important;
    }

    /* Premium Input & Dropdown Architecture */
    .custom-input, .custom-select {
        background: rgba(255, 255, 255, 0.06) !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        padding: 12px 15px !important;
        font-size: 0.95rem;
        transition: all 0.2s ease-in-out;
    }

    /* Sanitizing dropdown viewport elements for multi-platform web browsers */
    .custom-select option {
        color: #1e293b !important;
        background-color: #ffffff !important;
    }

    .custom-input::placeholder {
        color: rgba(255, 255, 255, 0.35) !important;
    }

    .custom-input:focus, .custom-select:focus {
        background: rgba(255, 255, 255, 0.12) !important;
        border-color: #fbbf24 !important; /* Corporate Amber Gold Accent */
        box-shadow: 0 0 12px rgba(251, 191, 36, 0.35) !important;
    }

    .form-label {
        font-weight: 600;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
        color: rgba(255, 255, 255, 0.9);
    }
</style>

<div class="container py-5">
    
    <div class="d-flex justify-content-between align-items-center p-4 mb-5 text-white glass-pill-header shadow-sm">
        <div class="d-flex align-items-center">
            <div class="p-2 bg-warning bg-opacity-10 rounded-3 me-3 border border-warning border-opacity-25">
                <i class="bi bi-person-gear fs-3 text-warning"></i>
            </div>
            <div>
                <h3 class="fw-bold m-0 tracking-wide">Staff Registration Center</h3>
                <small class="text-white-50">Provision and authorize fresh user credentials into internal management nodes</small>
            </div>
        </div>
        <a href="dashboard.php" class="btn btn-outline-light px-4 py-2 rounded-3 fw-semibold shadow-sm">
            <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            
            <div class="glass-form-card">
                <p class="text-white-50 small mb-4">
                    <i class="bi bi-shield-lock-fill text-warning me-1.5"></i> Authenticated Session: <strong class="text-white"><?= htmlspecialchars($_SESSION['user']); ?> (Admin)</strong>. Authorized profile accounts will instantly sync with local internal inventory access directories.
                </p>

                <?php if (isset($error)): ?>
                    <div class='alert alert-danger border-0 bg-danger bg-opacity-25 text-white small mb-4 d-flex align-items-center rounded-3'>
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5 text-danger-light"></i>
                        <div><?= $error; ?></div>
                    </div>
                <?php endif; ?>

                <?php if (isset($success)): ?>
                    <div class='alert alert-success border-0 bg-success bg-opacity-25 text-white small mb-4 d-flex align-items-center rounded-3'>
                        <i class="bi bi-check-circle-fill me-2 fs-5 text-success-light"></i>
                        <div><?= $success; ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <div class="mb-4">
                        <label class="form-label mb-2"><i class="bi bi-person-fill text-warning me-1.5"></i> New Username</label>
                        <input type="text" 
                               class="form-control custom-input" 
                               name="username" 
                               placeholder="Enter Staff ID or Employee Name" 
                               required 
                               autocomplete="off">
                    </div>

                    <div class="mb-4">
                        <label class="form-label mb-2"><i class="bi bi-key-fill text-warning me-1.5"></i> Temporary Password</label>
                        <input type="password" 
                               class="form-control custom-input" 
                               name="password" 
                               placeholder="Create a secure temporary authorization key" 
                               required>
                    </div>

                    <div class="mb-5">
                        <label class="form-label mb-2"><i class="bi bi-briefcase-fill text-warning me-1.5"></i> Assign Access Role</label>
                        <select class="form-select custom-select" name="role" required>
                            <option value="" disabled selected>-- Select Staff Privilege Level --</option>
                            <option value="Admin">Admin (Full Administrative Access)</option>
                            <option value="Employee">Employee (Warehouse Stock & Operations)</option>
                        </select>
                    </div>

                    <div class="pt-3 border-top border-secondary border-opacity-25">
                        <button type="submit" 
                                class="btn btn-warning w-100 py-2.5 rounded-3 fw-bold text-dark shadow-sm" 
                                name="register_staff">
                            <i class="bi bi-person-plus-fill me-2"></i>Authorize & Create Account
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<?php include "includes/footer.php"; ?>