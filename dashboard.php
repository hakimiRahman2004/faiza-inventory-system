<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "config/database.php";

// Strict Access Control for Admin Core View
if (!isset($_SESSION['user']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: index.php");
    exit();
}

// ==========================================
// SQL DATA AGGREGATION FOR VISUALIZATION
// ==========================================

// 1. Fetch Product Count Grouped by Category
$product_data = mysqli_query($conn, "SELECT Category, COUNT(*) as Total FROM product GROUP BY Category");
$prod_categories = [];
$prod_counts = [];
while ($row = mysqli_fetch_assoc($product_data)) {
    $prod_categories[] = $row['Category'];
    $prod_counts[] = (int)$row['Total'];
}

// 2. Fetch Raw Materials and map how many Finished Goods depend on them
$raw_mapping_data = mysqli_query($conn, "
    SELECT rm.Name, COUNT(p.RawMat_ID) as LinkedProducts 
    FROM raw_materials rm 
    LEFT JOIN product p ON rm.RawMat_ID = p.RawMat_ID 
    GROUP BY rm.RawMat_ID
");
$raw_materials_names = [];
$linked_products_counts = [];
while ($row = mysqli_fetch_assoc($raw_mapping_data)) {
    $raw_materials_names[] = $row['Name'];
    $linked_products_counts[] = (int)$row['LinkedProducts'];
}
?>

<?php include "includes/header.php"; ?>

<style>
    body {
        background: linear-gradient(rgba(4, 47, 31, 0.85), rgba(2, 22, 17, 0.97)), url('bg.jpg') no-repeat center center fixed !important;
        background-size: cover !important;
        min-height: 100vh;
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        color: #ffffff;
    }

    .glass-panel-header {
        background: rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 16px;
    }

    .subsystem-card {
        background: rgba(255, 255, 255, 0.06) !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 14px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .subsystem-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3) !important;
    }

    /* Premium Heavy Glassmorphic Chart Containers */
    .glass-chart-card {
        background: rgba(13, 27, 22, 0.65) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5) !important;
        height: 100%;
    }

    .badge-admin {
        background-color: #fbbf24;
        color: #1e293b;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .kpi-container {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        padding: 15px;
    }
</style>

<div class="container py-5">
    
    <!-- TOP CONTROL CENTRE BANNER -->
    <div class="d-flex justify-content-between align-items-center p-4 mb-5 text-white glass-panel-header shadow-sm">
        <div class="d-flex align-items-center">
            <div class="p-2 bg-success bg-opacity-10 rounded-3 me-3 border border-success border-opacity-25">
                <i class="bi bi-cpu fs-3 text-success"></i>
            </div>
            <div>
                <h3 class="fw-bold m-0 tracking-wide">Control Centre Dashboard</h3>
                <small class="text-white-50">Authorized System Access • Role: <span class="badge badge-admin px-2 py-0.5 rounded text-uppercase">Admin</span></small>
            </div>
        </div>
        <div>
            <span class="text-white-50 me-3 small">Active Admin: <strong class="text-white"><?= htmlspecialchars($_SESSION['user']); ?></strong></span>
            <a href="logout.php" class="btn btn-danger px-4 py-2 rounded-3 fw-semibold shadow-sm">
                <i class="bi bi-box-arrow-right me-2"></i>Sign Out
            </a>
        </div>
    </div>

    <!-- SUBSYSTEM NAVIGATION SECTIONS -->
    <h5 class="text-white-50 uppercase tracking-wider mb-4 text-xs fw-bold"><i class="bi bi-grid-3x3-gap-fill me-2 text-warning"></i>MANAGEMENT SUBSYSTEMS</h5>
    <div class="row g-4 mb-5">
        <!-- RAW MATERIALS -->
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 subsystem-card border-start border-3 border-info">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <i class="bi bi-box-seam fs-2 text-info mb-3 d-block"></i>
                        <h5 class="fw-bold text-white mb-2">Raw Materials</h5>
                        <p class="text-white-50 small mb-4">Track warehouse inventory levels, raw material batches, and monitor current item stock levels.</p>
                    </div>
                    <a href="raw_materials/list.php" class="text-info fw-semibold text-decoration-none small d-flex align-items-center justify-content-between pt-3 border-top border-secondary border-opacity-10">
                        Open Modules <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <!-- SUPPLIERS -->
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 subsystem-card border-start border-3 border-warning">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <i class="bi bi-truck fs-2 text-warning mb-3 d-block"></i>
                        <h5 class="fw-bold text-white mb-2">Suppliers</h5>
                        <p class="text-white-50 small mb-4">Manage distribution partners profiles, vendor contacts, procurement networks and logs.</p>
                    </div>
                    <a href="suppliers/list.php" class="text-warning fw-semibold text-decoration-none small d-flex align-items-center justify-content-between pt-3 border-top border-secondary border-opacity-10">
                        Manage Records <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <!-- PRODUCTS -->
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 subsystem-card border-start border-3 border-success">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <i class="bi bi-tags fs-2 text-success mb-3 d-block"></i>
                        <h5 class="fw-bold text-white mb-2">Products</h5>
                        <p class="text-white-50 small mb-4">Review finalized commercial product catalogs, active packaging states, and sales-ready units.</p>
                    </div>
                    <a href="products/list.php" class="text-success fw-semibold text-decoration-none small d-flex align-items-center justify-content-between pt-3 border-top border-secondary border-opacity-10">
                        View Catalog <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <!-- MANAGE STAFF -->
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 subsystem-card border-start border-3 border-danger">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <i class="bi bi-person-gear fs-2 text-danger mb-3 d-block"></i>
                        <h5 class="fw-bold text-white mb-2">Manage Staff</h5>
                        <p class="text-white-50 small mb-4">Provision system access privileges, register new Administrators, and audit operational personnel.</p>
                    </div>
                    <a href="staff_register.php" class="text-danger fw-semibold text-decoration-none small d-flex align-items-center justify-content-between pt-3 border-top border-secondary border-opacity-10">
                        Access Control <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- NEW SECTION: HIGH-INTENSITY ANALYTICS & MONITOR -->
    <h5 class="text-white-50 uppercase tracking-wider mb-4 text-xs fw-bold">
        <i class="bi bi-shield-shaded me-2 text-warning"></i>OPERATIONAL INTELLIGENCE & METRICS
    </h5>

    <!-- LIVE KPI RINGKASAN COUNTERS -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="d-flex align-items-center kpi-container">
                <div class="p-2.5 bg-info bg-opacity-10 rounded-3 text-info me-3"><i class="bi bi-box-seam fs-4"></i></div>
                <div>
                    <small class="text-white-50 d-block uppercase tracking-wider style-xs">Total Raw Materials</small>
                    <h4 class="fw-bold m-0 text-white"><?= count($raw_materials_names); ?> <span class="fs-6 fw-normal text-white-50">SKUs</span></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-center kpi-container">
                <div class="p-2.5 bg-success bg-opacity-10 rounded-3 text-success me-3"><i class="bi bi-tags fs-4"></i></div>
                <div>
                    <small class="text-white-50 d-block uppercase tracking-wider style-xs">Active Products Listed</small>
                    <h4 class="fw-bold m-0 text-white"><?= array_sum($prod_counts); ?> <span class="fs-6 fw-normal text-white-50">Items</span></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-center kpi-container" style="border-color: rgba(239, 68, 68, 0.25);">
                <div class="p-2.5 bg-danger bg-opacity-10 rounded-3 text-danger me-3"><i class="bi bi-exclamation-octagon fs-4"></i></div>
                <div>
                    <small class="text-white-50 d-block uppercase tracking-wider style-xs">Dormant Materials Alert</small>
                    <h4 class="fw-bold m-0 text-danger">
                        <?php 
                            $critical_count = 0;
                            foreach($linked_products_counts as $count) { if($count == 0) $critical_count++; }
                            echo $critical_count;
                        ?>
                        <span class="fs-6 fw-normal text-white-50">Unlinked</span>
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <!-- CARTS MAIN GRID -->
    <div class="row g-4">
        <!-- CHART: PRODUCT CATEGORIES -->
        <div class="col-md-5">
            <div class="glass-chart-card d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="fw-bold text-white mb-1"><i class="bi bi-pie-chart me-2 text-warning"></i>Product Diversity</h5>
                            <p class="text-white-50 small mb-4">Proportion of finished goods matrix segmented by trade categories.</p>
                        </div>
                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 small px-2 py-1">Live Map</span>
                    </div>
                </div>
                <div style="position: relative; height:280px; width:100%">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>

        <!-- CHART: RAW MATERIAL TRACKING -->
        <div class="col-md-7">
            <div class="glass-chart-card d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="fw-bold text-white mb-1"><i class="bi bi-bar-chart-steps me-2 text-success"></i>Material Utilization Index</h5>
                            <p class="text-white-50 small mb-4">Active downstream products linked to each raw asset profile.</p>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 small px-2 py-1">Linked Nodes</span>
                    </div>
                </div>
                <div style="position: relative; height:280px; width:100%">
                    <canvas id="dependencyChart"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- INTEGRASI CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const productCategories = <?= json_encode($prod_categories); ?>;
    const productCounts = <?= json_encode($prod_counts); ?>;
    const rawMaterialsNames = <?= json_encode($raw_materials_names); ?>;
    const linkedProductsCounts = <?= json_encode($linked_products_counts); ?>;

    // --- 1. CONFIGURATION: SLEEK HOLLOW DOUGHNUT CHART ---
    const ctxCategory = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctxCategory, {
        type: 'doughnut',
        data: {
            labels: productCategories.length ? productCategories : ['No Data'],
            datasets: [{
                data: productCounts.length ? productCounts : [0],
                backgroundColor: [
                    'rgba(16, 185, 129, 0.85)', // Premium Emerald
                    'rgba(59, 130, 246, 0.85)', // Tech Blue
                    'rgba(245, 158, 11, 0.85)', // Amber Gold
                    'rgba(139, 92, 246, 0.85)'  // Royal Purple
                ],
                borderColor: '#0b1512', // Gap warna gelap mengikut tema latar belakang
                borderWidth: 3,
                hoverOffset: 12
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '74%', // Menukarkan doughnut menjadi ring halus yang moden
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        color: 'rgba(255, 255, 255, 0.8)',
                        padding: 15,
                        font: { size: 11, weight: '600' },
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                }
            }
        }
    });

    // --- 2. CONFIGURATION: INTELLIGENT CONDITIONAL ALERT BAR CHART ---
    // Logik dinamik: Jika bahan mentah mempunyai 0 produk bertumpu, ia bertukar Merah.
    const barBackgrounds = linkedProductsCounts.map(count => 
        count === 0 ? 'rgba(239, 68, 68, 0.35)' : 'rgba(52, 211, 153, 0.25)'
    );
    const barBorders = linkedProductsCounts.map(count => 
        count === 0 ? '#ef4444' : '#10b981'
    );

    const ctxDependency = document.getElementById('dependencyChart').getContext('2d');
    new Chart(ctxDependency, {
        type: 'bar',
        data: {
            labels: rawMaterialsNames.length ? rawMaterialsNames : ['No Data'],
            datasets: [{
                label: 'Linked Finished Goods',
                data: linkedProductsCounts.length ? linkedProductsCounts : [0],
                backgroundColor: barBackgrounds,
                borderColor: barBorders,
                borderWidth: 2,
                borderRadius: 5,
                barThickness: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            let val = context.parsed.y;
                            return val === 0 ? '⚠️ Critical: No downstream products!' : ` Linked to ${val} items`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { 
                        color: 'rgba(255, 255, 255, 0.6)', 
                        font: { size: 10, weight: '500' },
                        maxRotation: 45,  // Pusingkan label 45 darjah supaya tidak bertindih
                        minRotation: 45
                    }
                },
                y: {
                    grid: { color: 'rgba(255, 255, 255, 0.06)' },
                    ticks: { 
                        color: 'rgba(255, 255, 255, 0.6)', 
                        stepSize: 1,
                        beginAtZero: true 
                    }
                }
            }
        }
    });
</script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<?php include "includes/footer.php"; ?>