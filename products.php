<?php
include __DIR__ . '/includes/db.php';

// Get search and sort parameters from the URL
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? '';

// Start building the query
$query = "SELECT * FROM products WHERE 1=1";

// If the user entered a search term, filter by product name
if ($search !== '') {
    $search_esc = $conn->real_escape_string($search);
    $query .= " AND name LIKE '%$search_esc%'";
}

// Apply sorting based on the user's choice
switch ($sort) {
    case 'price_asc':
        $query .= " ORDER BY price ASC";
        break;
    case 'price_desc':
        $query .= " ORDER BY price DESC";
        break;
    case 'name_asc':
        $query .= " ORDER BY name ASC";
        break;
    case 'name_desc':
        $query .= " ORDER BY name DESC";
        break;
    default:
        break;
}

// Execute the query
$result = $conn->query($query);
?>

<?php include __DIR__ . '/includes/header.php'; ?>

    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-store me-2"></i> <?php echo t('our_products'); ?></h1>
    </div>

    <div class="container">
        <!-- Utility Bar for Search and Sort -->
        <form method="get" class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
            <!-- Preserve language -->
            <input type="hidden" name="lang" value="<?php echo getLang(); ?>">
            <div class="d-flex gap-2">
                <input type="text" name="search" class="form-control" style="max-width: 300px;" placeholder="<?php echo t('search_products'); ?>" aria-label="<?php echo t('search_products'); ?>" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
                <button type="submit" class="btn btn-secondary"><?php echo t('search'); ?></button>
            </div>
            <div>
                <select class="form-select" name="sort" onchange="this.form.submit()" style="max-width: 250px;">
                    <option value="" <?php echo $sort === '' ? 'selected' : ''; ?>><?php echo t('sort_by'); ?></option>
                    <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>><?php echo t('price_low_high'); ?></option>
                    <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>><?php echo t('price_high_low'); ?></option>
                    <option value="name_asc" <?php echo $sort === 'name_asc' ? 'selected' : ''; ?>><?php echo t('name_a_z'); ?></option>
                    <option value="name_desc" <?php echo $sort === 'name_desc' ? 'selected' : ''; ?>><?php echo t('name_z_a'); ?></option>
                </select>
            </div>
        </form>

        <!-- Products Grid -->
        <div class="row g-4">
            <?php
            if ($result->num_rows > 0):
                while ($product = $result->fetch_assoc()):
                    // Show badge
                    $badge = "";
                    if ($product['price'] < 100) {
                        $badge = '<span class="badge bg-danger badge-position">' . t('sale') . '</span>';
                    } else if ($product['product_id'] > 5) {
                        $badge = '<span class="badge bg-success badge-position">' . t('new') . '</span>';
                    }
            ?>
                    <div class="col-lg-4 col-md-6 fade-in-up">
                        <div class="product-card card">
                            <div class="position-relative overflow-hidden">
                                <?php echo $badge; ?>
                                <a href="product-detail.php?id=<?php echo (int)$product['product_id']; ?>">
                                    <img src="<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>" class="card-img-top" style="height: 350px; object-fit: cover;" alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>">
                                </a>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-truncate" title="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>
                                </h5>
                                <p class="product-price mb-2"><?php echo number_format($product['price'], 2); ?> $</p>

                                <div class="mt-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <!-- Details Button -->
                                        <a href="product-detail.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm"><?php echo t('details'); ?></a>
                                        
                                        <!-- Quantity Selector -->
                                        <div class="quantity-selector">
                                            <button type="button" class="qty-btn qty-minus" onclick="decreaseQty(this)">-</button>
                                            <input type="number" class="qty-input" id="qty-<?php echo (int)$product['product_id']; ?>" value="1" min="1" max="99" readonly>
                                            <button type="button" class="qty-btn qty-plus" onclick="increaseQty(this)">+</button>
                                        </div>
                                    </div>
                                    
                                    <!-- Add to Cart Button -->
                                    <form id="add-to-cart-form-<?php echo (int)$product['product_id']; ?>" class="add-to-cart-form mb-0">
                                        <input type="hidden" name="product_id" value="<?php echo (int)$product['product_id']; ?>">
                                        <input type="hidden" name="action" value="add">
                                        <button type="button" class="btn btn-success btn-sm w-100 add-to-cart-button" data-product-id="<?php echo (int)$product['product_id']; ?>">
                                            <i class="fas fa-cart-plus me-1"></i> <?php echo t('add_to_cart'); ?>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
                endwhile;
            else:
                echo '<div class="col-12"><div class="alert alert-warning">' . t('no_products') . '</div></div>';
            endif;
            ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    function increaseQty(btn) {
        var input = btn.parentNode.querySelector('.qty-input');
        var val = parseInt(input.value);
        if (val < 99) {
            input.value = val + 1;
        }
    }

    function decreaseQty(btn) {
        var input = btn.parentNode.querySelector('.qty-input');
        var val = parseInt(input.value);
        if (val > 1) {
            input.value = val - 1;
        }
    }

    $(document).ready(function() {
        $('.add-to-cart-button').on('click', function() {
            var productId = $(this).data('product-id');
            var qtyInput = $('#qty-' + productId);
            var quantity = qtyInput.length ? parseInt(qtyInput.val()) : 1;

            var formData = {
                product_id: productId,
                action: 'add',
                quantity: quantity
            };

            $.ajax({
                url: 'includes/process.php',
                type: 'POST',
                data: formData,
                success: function(response) {
                    // Reload the cart count
                    $('#cart-badge-container').load('includes/header.php #cart-badge-container > *');
                    
                    // Reset quantity selector back to 1
                    if (qtyInput.length) {
                        qtyInput.val(1);
                    }
                    
                    // Trigger the Bootstrap toast
                    var toastElement = document.getElementById('toast-notification');
                    if (toastElement) {
                        var toast = new bootstrap.Toast(toastElement);
                        toast.show();
                    }
                },
                error: function() {
                    alert('<?php echo t('failed_add_cart'); ?>');
                }
            });
        });
    });
    </script>

<?php include __DIR__ . '/includes/footer.php'; ?>
