<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure only authenticated users (employees or admins) can access
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

include "config/database.php";
include "includes/header.php"; // Shared header component
?>

<style>
    body {
        background: linear-gradient(rgba(6, 78, 59, 0.85), rgba(2, 44, 34, 0.95)), url('bg.jpg') no-repeat center center fixed !important;
        background-size: cover !important;
        min-height: 100vh;
        color: #ffffff;
    }

    .glass-sidebar {
        background: rgba(255, 255, 255, 0.08) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-right: 1px solid rgba(255, 255, 255, 0.15) !important;
        min-height: calc(100vh - 70px);
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.12) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        border-radius: 16px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .glass-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
    }

    .nav-link-custom {
        color: rgba(255, 255, 255, 0.75) !important;
        border-radius: 8px;
        transition: all 0.2s;
        padding: 12px 15px;
        display: block;
        text-decoration: none;
        margin-bottom: 5px;
    }

    .nav-link-custom:hover, .nav-link-custom.active {
        background: rgba(255, 193, 7, 0.2) !important;
        color: #ffc107 !important;
        font-weight: 600;
    }
</style>

<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-3 col-lg-2 px-0 glass-sidebar d-none d-md-block pt-4">
            <div class="px-3 mb-4">
                <small class="text-white-50 text-uppercase fw-bold letter-spacing-1">Main Menu</small>
            </div>
            <div class="px-2">
                <a href="../employee_dashboard.php" class="nav-link-custom active">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
                <a href="raw_materials/list.php" class="nav-link-custom">
                    <i class="bi bi-box-seam me-2"></i> Raw Materials
                </a>
                <a href="products/list.php" class="nav-link-custom">
                    <i class="bi bi-cart-check me-2"></i> Product List
                </a>
                <a href="manageoderbyemp.php" class="nav-link-custom">
                    <i class="bi bi-receipt me-2"></i> Customer Orders
                </a>
                
                <div class="border-top border-secondary border-opacity-25 my-4 mx-2"></div>
                
                <a href="logout.php" class="nav-link-custom text-danger">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </div>
        </div>

        <div class="col-md-9 col-lg-10 px-md-4 pt-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary border-opacity-50">
                <h2 class="fw-bold m-0 text-white">
                    <i class="bi bi-person-badge me-2 text-warning"></i>Employee Workspace
                </h2>
                <span class="badge bg-warning text-dark px-3 py-2 fw-bold">
                    Session: <?= htmlspecialchars($_SESSION['user']); ?>
                </span>
            </div>

            <p class="text-white-50 small mb-4">Welcome back. Here is the operational overview of your physical warehouse inventory systems today:</p>

            <div class="row g-4">
                
                <div class="col-md-4">
                    <div class="card glass-card p-4 text-white h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold m-0">Raw Materials</h5>
                            <i class="bi bi-box-seam text-warning" style="font-size: 2rem;"></i>
                        </div>
                        <p class="small text-white-50">Monitor and update active raw stock balances held in warehouse reserves.</p>
                        <a href="raw_materials/list.php" class="btn btn-outline-warning btn-sm mt-auto w-100 py-2">
                            Open Material Inventory
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card glass-card p-4 text-white h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold m-0">Product List</h5>
                            <i class="bi bi-cart-check text-warning" style="font-size: 2rem;"></i>
                        </div>
                        <p class="small text-white-50">Review stock quantities of processed finished goods ready for market distribution.</p>
                        <a href="products/list.php" class="btn btn-outline-warning btn-sm mt-auto w-100 py-2">
                            Open Product Catalog
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card glass-card p-4 text-white h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold m-0">Customer Orders</h5>
                            <i class="bi bi-receipt text-warning" style="font-size: 2rem;"></i>
                        </div>
                        <p class="small text-white-50">Manage item packaging queues, fulfillment processes, and pending receipts.</p>
                        <a href="manageoderbyemp.php" class="btn btn-outline-warning btn-sm mt-auto w-100 py-2">
                            View Orders Queue
                        </a>
                    </div>
                </div>

            </div> </div> </div> </div> <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<?php include "includes/footer.php"; ?>