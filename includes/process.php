<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = (int)($_POST['product_id'] ?? 0);

    if ($action === 'add' && $productId > 0) {
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));
        // Add product ID to the cart array N times
        for ($i = 0; $i < $quantity; $i++) {
            $_SESSION['cart'][] = $productId;
        }
        // For AJAX requests, return JSON instead of redirect
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            echo json_encode(['success' => true, 'cart_count' => count($_SESSION['cart'])]);
            exit();
        }
    } elseif ($action === 'remove' && $productId > 0) {
        // Find and remove product ID from the cart array
        if (($key = array_search($productId, $_SESSION['cart'])) !== false) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }
    }
}

header('Location: ../cart.php');
exit();