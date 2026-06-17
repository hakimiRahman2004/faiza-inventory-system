<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $quantity = intval($_POST['quantity']);

    if ($quantity < 1) {
        $quantity = 1;
    }

    // Insert new item or update quantity in the session cart
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = [
            'name' => $product_name,
            'category' => $category,
            'quantity' => $quantity
        ];
    }

    // ADDITION: Store flash message in session to be displayed on the store page
    $_SESSION['cart_success'] = "Successfully added <strong>" . htmlspecialchars($product_name) . "</strong> (" . $quantity . " units) to your cart!";

    // Redirect back to the store page
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
?>