<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access Security Control
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

include "config/database.php";

// 1. Check if the ID parameter is passed via URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Invalid or missing Customer ID!'); window.location.href='manageoderbyemp.php';</script>";
    exit();
}

$customer_id = mysqli_real_escape_string($conn, $_GET['id']);

// 2. Fetch customer profile data & main order information from database
$query_cust = "SELECT c.*, o.Order_ID, o.OrderDate, o.Status 
               FROM customer c
               LEFT JOIN `order` o ON c.Customer_ID = o.Customer_ID
               WHERE c.Customer_ID = '$customer_id'";

$result_cust = mysqli_query($conn, $query_cust);
$customer = mysqli_fetch_assoc($result_cust);

// If customer record does not exist
if (!$customer) {
    echo "<script>alert('Customer record not found!'); window.location.href='manageoderbyemp.php';</script>";
    exit();
}

$order_id = $customer['Order_ID'];
$order_status = !empty($customer['Status']) ? ucfirst(strtolower($customer['Status'])) : 'Pending';

// 3. Fetch specific item breakdown from order_details table
$items = [];
if (!empty($order_id)) {
    $query_items = "SELECT od.Quantity, p.Name AS Product_Name, p.Category AS Product_Category
                    FROM order_details od
                    LEFT JOIN product p ON od.Product_ID = p.Product_ID
                    WHERE od.Order_ID = '$order_id'";
                    
    $result_items = mysqli_query($conn, $query_items);
    if ($result_items) {
        while ($row = mysqli_fetch_assoc($result_items)) {
            $items[] = $row;
        }
    }
}

include "includes/header.php";
?>

<style>
    body {
        background: linear-gradient(rgba(6, 78, 59, 0.8), rgba(2, 44, 34, 0.9)), url('bg.jpg') no-repeat center center fixed !important;
        background-size: cover !important;
        min-height: 100vh;
        color: #ffffff;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.12) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
    }

    .info-label {
        color: #ffc107;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .info-value {
        font-size: 1.1rem;
        font-weight: 500;
        margin-bottom: 15px;
    }

    .detail-table {
        color: #ffffff !important;
        vertical-align: middle;
    }

    .detail-table thead th {
        background-color: rgba(255, 255, 255, 0.15) !important;
        color: #ffc107 !important;
        border-bottom: 2px solid rgba(255, 255, 255, 0.2) !important;
        text-transform: uppercase;
        font-size: 0.85rem;
    }

    .detail-table td {
        background: transparent !important;
        color: #ffffff !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
        padding: 12px 12px !important;
    }
</style>

<div class="container py-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary border-opacity-50">
        <h2 class="fw-bold m-0 text-white">
            <i class="bi bi-search me-2 text-warning"></i>Customer Order Details
        </h2>
        <a href="manageoderbyemp.php" class="btn btn-outline-light btn-sm px-3 shadow-sm">
            <i class="bi bi-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="glass-card h-100">
                <h5 class="fw-bold text-white border-bottom border-secondary border-opacity-25 pb-2 mb-4">
                    <i class="bi bi-person-badge-fill me-2 text-warning"></i>Customer Profile
                </h5>
                
                <div class="info-label">System Order ID</div>
                <div class="info-value text-warning fw-bold">#<?= !empty($order_id) ? htmlspecialchars($order_id) : 'No Record'; ?></div>

                <div class="info-label">Full Name</div>
                <div class="info-value"><?= htmlspecialchars($customer['Name']); ?></div>

                <div class="info-label">Contact Email</div>
                <div class="info-value text-break"><?= htmlspecialchars($customer['ContactEmail']); ?></div>

                <div class="info-label">Phone Number</div>
                <div class="info-value"><?= htmlspecialchars($customer['Phone']); ?></div>

                <div class="info-label">Checkout Date</div>
                <div class="info-value"><?= !empty($customer['OrderDate']) ? htmlspecialchars($customer['OrderDate']) : 'N/A'; ?></div>

                <div class="info-label">Order Status</div>
                <div class="mt-2">
                    <?php 
                    // Dynamic styling based on status value
                    $badgeClass = 'bg-warning text-dark'; // Default Pending
                    if (strcasecmp($order_status, 'Completed') == 0) {
                        $badgeClass = 'bg-success text-white';
                    } elseif (strcasecmp($order_status, 'Cancelled') == 0) {
                        $badgeClass = 'bg-danger text-white';
                    }
                    ?>
                    <span class="badge <?= $badgeClass; ?> px-3 py-2 rounded-2 fw-bold text-uppercase shadow-sm">
                        <i class="bi bi-clock-history me-1"></i><?= htmlspecialchars($order_status); ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="glass-card h-100">
                <h5 class="fw-bold text-white border-bottom border-secondary border-opacity-25 pb-2 mb-4">
                    <i class="bi bi-box-seam-fill me-2 text-warning"></i>Shopping Cart Contents
                </h5>

                <div class="table-responsive">
                    <table class="table detail-table m-0">
                        <thead>
                            <tr>
                                <th width="50%">Product / Item Name</th>
                                <th width="25%">Category</th>
                                <th width="25%" class="text-center">Quantity (Qty)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($items)): ?>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td class="fw-semibold text-white">
                                            <?= htmlspecialchars($item['Product_Name'] ?? 'Item #' . $order_id); ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary bg-opacity-50 px-2.5 py-1.5 text-capitalize">
                                                <?= htmlspecialchars($item['Product_Category'] ?? 'General'); ?>
                                            </span>
                                        </td>
                                        <td class="text-center fw-bold text-warning">
                                            <?= htmlspecialchars($item['Quantity']); ?> Box / Pack
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-white-50">
                                        <i class="bi bi-exclamation-triangle fs-2 d-block mb-2 text-warning"></i>
                                        No item breakdown details found for this order.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<?php include "includes/footer.php"; ?>