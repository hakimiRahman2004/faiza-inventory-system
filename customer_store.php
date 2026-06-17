<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

include "config/database.php";

// Fetch available products from database
$products = mysqli_query($conn, "SELECT * FROM product");

// Calculate total item count currently in the shopping cart
$total_cart_items = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_cart_items += $item['quantity'];
    }
}
?>
<?php include "includes/header.php"; ?>

<style>
    body {
        background: linear-gradient(rgba(6, 78, 59, 0.8), rgba(2, 44, 34, 0.9)), url('bg.jpg') no-repeat center center fixed !important;
        background-size: cover !important;
        min-height: 100vh;
        color: #ffffff;
    }
    
    .product-box {
        background: rgba(255, 255, 255, 0.12) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        border-radius: 16px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    }

    .qty-input {
        background: rgba(255, 255, 255, 0.15) !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
        border-radius: 8px !important;
        max-width: 90px;
    }

    .qty-input:focus {
        border-color: #ffc107 !important;
        box-shadow: 0 0 5px rgba(255, 193, 7, 0.5) !important;
    }

    .cat-badge {
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 5px 10px;
        border-radius: 20px;
    }
</style>

<div class="container py-5">
    
    <div class="d-flex justify-content-between align-items-center mb-5 pb-3 border-bottom border-secondary border-opacity-50">
        <h2 class="fw-bold m-0 text-white">
            <i class="bi bi-shop me-2 text-warning"></i>Faiza E-Store
        </h2>
        <div class="d-flex align-items-center gap-3">
            
            <a href="chartcustomer.php" class="btn btn-warning position-relative px-3 fw-bold text-dark shadow-sm">
                <i class="bi bi-cart-fill me-2"></i>View Cart
                <?php if ($total_cart_items > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white">
                        <?= $total_cart_items; ?>
                    </span>
                <?php endif; ?>
            </a>

            <a href="logout.php" class="btn btn-outline-danger px-4">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
        </div>
    </div>

    <?php if (isset($_SESSION['cart_success'])): ?>
        <div class="alert alert-success border-0 bg-success bg-opacity-25 text-white d-flex align-items-center alert-dismissible fade show p-3 mb-4 rounded-3 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill text-warning fs-4 me-3"></i>
            <div>
                <?= $_SESSION['cart_success']; ?>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['cart_success']); ?>
    <?php endif; ?>

    <div class="mb-4">
        <h4 class="fw-semibold m-0">Welcome, <span class="text-warning"><?= htmlspecialchars($_SESSION['user']); ?></span> 👋</h4>
        <p class="text-white-50 small">Please choose premium high-quality products distributed by Syarikat Faiza and configure your item order volumes below.</p>
    </div>

    <div class="row g-4">
        <?php if(mysqli_num_rows($products) > 0) { ?>
            <?php while($p = mysqli_fetch_assoc($products)){ ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card p-3 h-100 product-box text-white">
                        <div class="card-body d-flex flex-column justify-content-between">
                            
                            <div>
                                <span class="badge bg-warning text-dark cat-badge fw-bold mb-3">
                                    <i class="bi bi-bookmark-fill me-1"></i><?= htmlspecialchars($p['Category']); ?>
                                </span>
                                <h5 class="fw-bold text-white mb-3" style="line-height: 1.4;"><?= htmlspecialchars($p['Name']); ?></h5>
                            </div>

                            <form action="managechart.php" method="POST" class="mt-3">
                                
                                <input type="hidden" name="product_id" value="<?= $p['Product_ID']; ?>">
                                <input type="hidden" name="product_name" value="<?= htmlspecialchars($p['Name']); ?>">
                                <input type="hidden" name="category" value="<?= htmlspecialchars($p['Category']); ?>">

                                <div class="d-flex align-items-center justify-content-between pt-3 border-top border-secondary border-opacity-25">
                                    
                                    <div class="d-flex align-items-center gap-2">
                                        <label class="small text-white-50">Amount:</label>
                                        <input type="number" name="quantity" class="form-control form-control-sm qty-input text-center fw-bold" 
                                               value="1" min="1" max="100" required>
                                    </div>

                                    <button type="submit" name="add_to_cart" class="btn btn-sm btn-light px-3 py-2 fw-bold text-dark rounded-3 transition">
                                        <i class="bi bi-cart-plus-fill me-1 text-success"></i>Add to Cart
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-basket3 text-white-50" style="font-size: 3rem;"></i>
                <p class="text-white-50 mt-2">Store catalog is empty. There are no active products available for sale right now.</p>
            </div>
        <?php } ?>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<?php include "includes/footer.php"; ?>