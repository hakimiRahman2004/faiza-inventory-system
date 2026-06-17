<?php
// 1. Start session at the very top
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. SECURITY: Redirect to login page if user session is missing
if (!isset($_SESSION['user'])) {
    header("Location: index.php"); 
    exit();
}

// 3. DATABASE CONNECTION
include "config/database.php"; 

// 4. DYNAMIC BACK TO DASHBOARD URL LOGIC
$back_url = "employee_dashboard.php"; 
$is_admin = false;

if (isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin') {
    $is_admin = true;
}
elseif (isset($_SESSION['user']) && strpos(strtolower($_SESSION['user']), 'admin') !== false) {
    $is_admin = true;
}
elseif (isset($_SESSION['status']) && strtolower($_SESSION['status']) === 'admin') {
    $is_admin = true;
}
elseif (isset($_SESSION['user_type']) && strtolower($_SESSION['user_type']) === 'admin') {
    $is_admin = true;
}

if ($is_admin === true) {
    $back_url = "admin_dashboard.php"; 
}

// 5. QUERY DATA: Fetch all customer data ordered by newest first
$query = "SELECT * FROM customer ORDER BY Customer_ID DESC"; 
$data = mysqli_query($conn, $query); 
?>

<?php include "includes/header.php"; ?>

<style>
    body {
        background: linear-gradient(rgba(6, 78, 59, 0.75), rgba(2, 44, 34, 0.9)), url('bg.jpg') no-repeat center center fixed !important;
        background-size: cover !important;
        min-height: 100vh;
        color: #ffffff;
    }

    .glass-container {
        background: rgba(255, 255, 255, 0.12) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
    }

    /* Premium Instant Search Input Styling */
    .search-container {
        max-width: 450px;
        margin-bottom: 15px !important; /* Memastikan ada jarak bawah */
    }

    .search-input {
        background: rgba(255, 255, 255, 0.08) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
        border-radius: 30px 0 0 30px !important; /* Lengkung sebelah kiri sahaja */
        padding: 10px 20px !important; /* Tambah padding dalam supaya input lebih tebal & cantik */
        transition: all 0.3s ease;
    }
    
    .search-input::placeholder {
        color: rgba(255, 255, 255, 0.4) !important;
    }

    .search-input:focus {
        background: rgba(255, 255, 255, 0.15) !important;
        border-color: #ffc107 !important;
        box-shadow: 0 0 15px rgba(255, 193, 7, 0.2) !important;
    }

    .search-icon-box {
        background: rgba(255, 255, 255, 0.08) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        border-left: none !important;
        border-radius: 0 30px 30px 0 !important; /* Lengkung sebelah kanan sahaja */
        color: #ffc107 !important;
        padding-right: 20px !important;
        padding-left: 15px !important;
    }

    /* Pembungkus Khas untuk Jadual bagi Elak Terhimpit */
    .table-container-wrapper {
        margin-top: 25px !important;
        border-top: 1px solid rgba(255, 255, 255, 0.08); /* Garis pemisah halus */
        padding-top: 20px;
    }

    .custom-table {
        color: #ffffff !important;
        vertical-align: middle;
    }

    .custom-table thead th {
        background-color: rgba(255, 255, 255, 0.15) !important;
        color: #ffc107 !important; 
        border-bottom: 2px solid rgba(255, 255, 255, 0.3) !important;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
    }

    .custom-table tbody tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
        transition: background-color 0.2s ease;
    }

    .custom-table tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.05) !important;
    }

    .custom-table td {
        background: transparent !important;
        color: #ffffff !important;
        padding: 15px 12px !important;
    }

    .btn-custom-action {
        border-radius: 8px;
        padding: 6px 14px;
        font-weight: 500;
        transition: transform 0.2s;
    }

    .btn-custom-action:hover {
        transform: scale(1.05);
    }
</style>

<div class="container py-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary">
        <h2 class="fw-bold m-0 text-white">
            <i class="bi bi-receipt me-2 text-warning"></i>Customer Orders (Pending)
        </h2>
        <a href="<?= $back_url; ?>" class="btn btn-outline-light px-3 shadow-sm">
            <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <div class="glass-container">
        
        <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3 pb-2">
            <div class="text-white-50 small pt-2">
                <i class="bi bi-info-circle me-1 text-warning"></i> Showing all active pending requests
            </div>
            <div class="input-group search-container shadow-sm">
                <input type="text" id="instantSearch" class="form-control search-input" 
                       placeholder="Type to filter ID, name, or phone instantly...">
                <span class="input-group-text search-icon-box"><i class="bi bi-lightning-charge-fill"></i></span>
            </div>
        </div>

        <div class="table-responsive table-container-wrapper">
            <table class="table custom-table m-0" id="orderTable">
                <thead>
                    <tr>
                        <th width="12%">Order ID</th>
                        <th width="28%">Customer Name</th>
                        <th width="25%">Contact Email</th>
                        <th width="20%">Phone No.</th>
                        <th width="15%" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($data && mysqli_num_rows($data) > 0) { ?>
                        <?php while($row = mysqli_fetch_assoc($data)){ ?>
                            <tr class="order-row">
                                <td class="fw-bold text-warning search-target">#<?= $row['Customer_ID']; ?></td>
                                <td class="fw-semibold search-target"><?= htmlspecialchars($row['Name']); ?></td>
                                <td class="search-target"><?= htmlspecialchars($row['ContactEmail']); ?></td>
                                <td class="search-target"><?= htmlspecialchars($row['Phone']); ?></td>
                                <td class="text-center">
                                    <a href="view_oder.php?id=<?= $row['Customer_ID']; ?>" class="btn btn-warning btn-sm btn-custom-action shadow-sm">
                                        <i class="bi bi-eye me-1"></i>See Details
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr id="noDataRowDefault">
                            <td colspan="5" class="text-center py-5 text-white-50">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-warning"></i>
                                No pending customer orders available in the system.
                            </td>
                        </tr>
                    <?php } ?>
                    
                    <tr id="noMatchRow" style="display: none;">
                        <td colspan="5" class="text-center py-5 text-white-50">
                            <i class="bi bi-search-heart fs-2 d-block mb-2 text-warning"></i>
                            No matching customer records found.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script>
    document.getElementById('instantSearch').addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        const rows = document.querySelectorAll('.order-row');
        let visibleRowsCount = 0;

        rows.forEach(row => {
            const searchTargets = row.querySelectorAll('.search-target');
            let matchFound = false;

            searchTargets.forEach(target => {
                if (target.textContent.toLowerCase().includes(query)) {
                    matchFound = true;
                }
            });

            if (matchFound) {
                row.style.display = '';
                visibleRowsCount++;
            } else {
                row.style.display = 'none';
            }
        });

        const noMatchRow = document.getElementById('noMatchRow');
        if (noMatchRow) {
            if (visibleRowsCount === 0 && rows.length > 0) {
                noMatchRow.style.display = '';
            } else {
                noMatchRow.style.display = 'none';
            }
        }
    });
</script>

<?php include "includes/footer.php"; ?>