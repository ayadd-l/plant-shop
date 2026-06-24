<?php
session_start();
require __DIR__ . '/db_pdo.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if the user is logged in
    if (!isset($_SESSION['user_id'])) {
        die("Error: You must be logged in to place an order.");
    }

    $user_id = $_SESSION['user_id'];

    // Validate that the cart exists and is not empty
    if (empty($_SESSION['cart'])) {
        die("Error: Your cart is empty.");
    }

    // Capture user details
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $payment_method = trim($_POST['payment_method'] ?? '');

    // Validate user details
    if (empty($name) || empty($address) || empty($payment_method)) {
        die("Error: All fields are required.");
    }

    // Build a payment details summary (for display purposes only, no real card numbers stored)
    $payment_details = '';
    if ($payment_method === 'Credit Card') {
        $card_last4 = substr(str_replace(' ', '', $_POST['card_number'] ?? ''), -4);
        $cardholder = trim($_POST['cardholder_name'] ?? '');
        $payment_details = "Card ending in ****$card_last4, Name: $cardholder";
    } elseif ($payment_method === 'PayPal') {
        $paypal_email = trim($_POST['paypal_email'] ?? '');
        $payment_details = "PayPal: $paypal_email";
    } elseif ($payment_method === 'Cash on Delivery') {
        $phone = trim($_POST['phone'] ?? '');
        $delivery_time = trim($_POST['delivery_time'] ?? '');
        $payment_details = "Phone: $phone, Delivery Time: $delivery_time";
    }

    // Group product IDs in the cart by quantity
    $cart = $_SESSION['cart'];
    $product_quantities = array_count_values($cart);

    // Calculate total order price and validate product existence
    $placeholders = implode(',', array_fill(0, count($product_quantities), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id IN ($placeholders)");
    $stmt->execute(array_keys($product_quantities));
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($products)) {
        die("Error: Invalid products in your cart.");
    }

    $total_price = 0;
    foreach ($products as $product) {
        $product_id = $product['product_id'];
        $quantity = $product_quantities[$product_id];
        $total_price += $product['price'] * $quantity;
    }

    try {
        // Start transaction
        $pdo->beginTransaction();

        // Insert into orders table
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, name, address, payment_method, order_date) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$user_id, $name, $address, $payment_method]);
        $order_id = $pdo->lastInsertId();

        // Insert into order_items table
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($products as $product) {
            $product_id = $product['product_id'];
            $quantity = $product_quantities[$product_id];
            $price = $product['price'];
            $stmt->execute([$order_id, $product_id, $quantity, $price]);
        }

        // Commit transaction
        $pdo->commit();

        // Clear the cart
        unset($_SESSION['cart']);

        // Redirect to the confirmation page
        header("Location: ../order_confirmation.php?order_id=$order_id");
        exit();
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        die("Error: Failed to process your order. Please try again.");
    }
} else {
    die("Invalid request method.");
}
?>
