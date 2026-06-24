<?php
session_start();
require __DIR__ . '/includes/db_pdo.php';
require_once __DIR__ . '/includes/lang.php';

// Check if the user is logged in
$is_logged_in = isset($_SESSION['user_id']);

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];
$total_price = 0;
$cart_products = [];

// Fetch product details for all IDs in the cart
if (!empty($cart)) {
    $placeholders = implode(',', array_fill(0, count($cart), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id IN ($placeholders)");
    $stmt->execute($cart);
    $cart_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Remove item from cart
if (isset($_POST['remove_item'])) {
    $product_id_to_remove = (int)$_POST['product_id'];
    $key = array_search($product_id_to_remove, $_SESSION['cart']);
    if ($key !== false) {
        unset($_SESSION['cart'][$key]);
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header("Location: cart.php" . (isset($_GET['lang']) ? '?lang=' . $_GET['lang'] : ''));
    exit();
}

// Group products by ID to calculate quantities
$product_quantities = array_count_values($cart);
?>

<?php include __DIR__ . '/includes/header.php'; ?>

    <div class="container mt-5 mb-5">
        <h1 class="mb-4" style="font-weight: 800; color: var(--text-primary);">
            <i class="fas fa-shopping-cart me-2"></i> <?php echo t('checkout'); ?>
        </h1>

        <?php if (empty($cart_products)): ?>
            <div class="alert alert-warning">
                <?php echo t('cart_empty'); ?> <a href="products.php"><?php echo t('go_back_products'); ?></a>
            </div>
        <?php else: ?>
            <?php 
            // Calculate total price
            foreach ($cart_products as $product) {
                $quantity = $product_quantities[$product['product_id']];
                $product_total = $product['price'] * $quantity;
                $total_price += $product_total;
            }
            ?>

            <div class="cart-summary mb-4">
                <h2 class="mb-4" style="font-weight: 700; color: var(--text-primary);"><?php echo t('cart_items'); ?></h2>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><?php echo t('product'); ?></th>
                                <th><?php echo t('price'); ?> ($)</th>
                                <th><?php echo t('quantity'); ?></th>
                                <th><?php echo t('total'); ?> ($)</th>
                                <th><?php echo t('actions'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_products as $product): ?>
                                <?php
                                $quantity = $product_quantities[$product['product_id']];
                                $product_total = $product['price'] * $quantity;
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo number_format($product['price'], 2); ?></td>
                                    <td><?php echo $quantity; ?></td>
                                    <td><?php echo number_format($product_total, 2); ?></td>
                                    <td>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="product_id" value="<?php echo (int)$product['product_id']; ?>">
                                            <button type="submit" name="remove_item" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash me-1"></i> <?php echo t('remove'); ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end">
                    <span class="cart-total"><?php echo t('total'); ?>: $<?php echo number_format($total_price, 2); ?></span>
                </div>
            </div>

            <?php if (!$is_logged_in): ?>
                <div class="alert alert-info">
                    <?php echo t('please_login_checkout'); ?> <a href="login.php"><?php echo t('login'); ?></a>
                </div>
            <?php else: ?>
                <!-- Shipping & Payment Form -->
                <div class="card p-4 mb-5">
                    <h2 class="mb-4" style="font-weight: 700; color: var(--text-primary);">
                        <i class="fas fa-credit-card me-2"></i> <?php echo t('shipping_payment'); ?>
                    </h2>
                    <form action="includes/confirm_checkout.php" method="POST" id="checkoutForm">
                        <div class="mb-3">
                            <label for="name" class="form-label"><?php echo t('full_name'); ?></label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label"><?php echo t('shipping_address'); ?></label>
                            <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label"><?php echo t('payment_method'); ?></label>
                            <select class="form-select" id="payment_method" name="payment_method" required onchange="showPaymentDetails(this.value)">
                                <option value=""><?php echo t('select_payment'); ?></option>
                                <option value="Credit Card"><?php echo t('credit_card'); ?></option>
                                <option value="PayPal"><?php echo t('paypal'); ?></option>
                                <option value="Cash on Delivery"><?php echo t('cash_on_delivery'); ?></option>
                            </select>
                        </div>

                        <!-- Credit Card Details -->
                        <div id="creditCardDetails" class="payment-details">
                            <h5 class="mb-3" style="color: var(--text-primary); font-weight: 600;">
                                <i class="fas fa-credit-card me-2"></i> <?php echo t('credit_card'); ?>
                            </h5>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="card_number" class="form-label"><?php echo t('card_number'); ?></label>
                                    <input type="text" class="form-control" id="card_number" name="card_number" 
                                           placeholder="0000 0000 0000 0000" maxlength="19"
                                           oninput="formatCardNumber(this)">
                                </div>
                                <div class="col-12">
                                    <label for="cardholder_name" class="form-label"><?php echo t('cardholder_name'); ?></label>
                                    <input type="text" class="form-control" id="cardholder_name" name="cardholder_name" 
                                           placeholder="<?php echo t('full_name'); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="expiry_date" class="form-label"><?php echo t('expiry_date'); ?></label>
                                    <input type="text" class="form-control" id="expiry_date" name="expiry_date" 
                                           placeholder="MM/YY" maxlength="5"
                                           oninput="formatExpiryDate(this)">
                                </div>
                                <div class="col-md-6">
                                    <label for="cvv" class="form-label"><?php echo t('cvv'); ?></label>
                                    <input type="password" class="form-control" id="cvv" name="cvv" 
                                           placeholder="•••" maxlength="4">
                                </div>
                            </div>
                        </div>

                        <!-- PayPal Details -->
                        <div id="paypalDetails" class="payment-details">
                            <h5 class="mb-3" style="color: var(--text-primary); font-weight: 600;">
                                <i class="fab fa-paypal me-2"></i> <?php echo t('paypal'); ?>
                            </h5>
                            <div class="mb-3">
                                <label for="paypal_email" class="form-label"><?php echo t('paypal_email'); ?></label>
                                <input type="email" class="form-control" id="paypal_email" name="paypal_email" 
                                       placeholder="you@example.com">
                            </div>
                        </div>

                        <!-- Cash on Delivery Details -->
                        <div id="codDetails" class="payment-details">
                            <h5 class="mb-3" style="color: var(--text-primary); font-weight: 600;">
                                <i class="fas fa-truck me-2"></i> <?php echo t('cash_on_delivery'); ?>
                            </h5>
                            <div class="mb-3">
                                <label for="phone" class="form-label"><?php echo t('phone_number'); ?></label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       placeholder="+964 7XX XXX XXXX">
                            </div>
                            <div class="mb-3">
                                <label for="delivery_time" class="form-label"><?php echo t('delivery_time'); ?></label>
                                <select class="form-select" id="delivery_time" name="delivery_time">
                                    <option value="morning"><?php echo t('morning'); ?></option>
                                    <option value="afternoon"><?php echo t('afternoon'); ?></option>
                                    <option value="evening"><?php echo t('evening'); ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-success btn-lg" id="confirmBtn">
                                <i class="fas fa-check me-2"></i> <?php echo t('confirm_order'); ?>
                            </button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <script>
    function showPaymentDetails(method) {
        // Hide all payment detail sections
        document.querySelectorAll('.payment-details').forEach(function(el) {
            el.classList.remove('active');
            // Remove required from hidden fields
            el.querySelectorAll('input, select').forEach(function(input) {
                input.removeAttribute('required');
            });
        });

        // Show the relevant section and add required attributes
        if (method === 'Credit Card') {
            var section = document.getElementById('creditCardDetails');
            section.classList.add('active');
            document.getElementById('card_number').setAttribute('required', 'required');
            document.getElementById('cardholder_name').setAttribute('required', 'required');
            document.getElementById('expiry_date').setAttribute('required', 'required');
            document.getElementById('cvv').setAttribute('required', 'required');
        } else if (method === 'PayPal') {
            var section = document.getElementById('paypalDetails');
            section.classList.add('active');
            document.getElementById('paypal_email').setAttribute('required', 'required');
        } else if (method === 'Cash on Delivery') {
            var section = document.getElementById('codDetails');
            section.classList.add('active');
            document.getElementById('phone').setAttribute('required', 'required');
        }
    }

    // Format card number with spaces
    function formatCardNumber(input) {
        var value = input.value.replace(/\D/g, '');
        var formatted = value.match(/.{1,4}/g);
        input.value = formatted ? formatted.join(' ') : '';
    }

    // Format expiry date with slash
    function formatExpiryDate(input) {
        var value = input.value.replace(/\D/g, '');
        if (value.length >= 2) {
            input.value = value.substring(0, 2) + '/' + value.substring(2, 4);
        } else {
            input.value = value;
        }
    }

    // Form validation
    document.getElementById('checkoutForm')?.addEventListener('submit', function(e) {
        var method = document.getElementById('payment_method').value;
        
        if (method === 'Credit Card') {
            var cardNum = document.getElementById('card_number').value.replace(/\s/g, '');
            if (cardNum.length < 13 || cardNum.length > 19) {
                e.preventDefault();
                alert('<?php echo getLang() === 'ar' ? 'يرجى إدخال رقم بطاقة صحيح' : (getLang() === 'ku' ? 'تکایە ژمارەی کارتێکی دروست بنووسە' : 'Please enter a valid card number'); ?>');
                return;
            }
            var cvv = document.getElementById('cvv').value;
            if (cvv.length < 3) {
                e.preventDefault();
                alert('<?php echo getLang() === 'ar' ? 'يرجى إدخال رمز أمان صحيح' : (getLang() === 'ku' ? 'تکایە ژمارەی پاراستنی دروست بنووسە' : 'Please enter a valid CVV'); ?>');
                return;
            }
        }
    });
    </script>

<?php include __DIR__ . '/includes/footer.php'; ?>
