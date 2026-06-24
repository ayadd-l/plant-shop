<?php
include __DIR__ . '/includes/db.php';
$id = (int)$_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE product_id = $id")->fetch_assoc();

// Fetch related products
$related_products = $conn->query("SELECT * FROM products WHERE product_id != $id LIMIT 9")->fetch_all(MYSQLI_ASSOC);

// Break related products into groups of 3 per slide
$related_chunks = array_chunk($related_products, 3);
?>

<?php include __DIR__ . '/includes/header.php'; ?>

    <div class="container mt-5 mb-5">
        <div class="product-container">
            <div class="row g-4">
                <div class="col-md-5">
                    <img src="<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>" class="product-image img-fluid">
                </div>
                <div class="col-md-7 product-details d-flex flex-column">
                    <div>
                        <h1><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></h1>
                        <div class="price">$<?php echo number_format($product['price'], 2); ?></div>
                        <p><?php echo nl2br(htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8')); ?></p>
                    </div>
                    <div class="add-to-cart-container align-items-center gap-3">
                        <div class="quantity-selector">
                            <button type="button" class="qty-btn qty-minus" onclick="decreaseQty(this)">-</button>
                            <input type="number" class="qty-input" id="qty-<?php echo (int)$product['product_id']; ?>" value="1" min="1" max="99" readonly>
                            <button type="button" class="qty-btn qty-plus" onclick="increaseQty(this)">+</button>
                        </div>
                        
                        <form id="add-to-cart-form-<?php echo (int)$product['product_id']; ?>" class="add-to-cart-form mb-0">
                            <input type="hidden" name="product_id" value="<?php echo (int)$product['product_id']; ?>">
                            <input type="hidden" name="action" value="add">
                            <button type="button" class="btn btn-success add-to-cart-button" data-product-id="<?php echo (int)$product['product_id']; ?>">
                                <i class="fas fa-cart-plus me-2"></i> <?php echo t('add_to_cart'); ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (!empty($related_products)) : ?>
            <div id="relatedProductsCarousel" class="carousel slide mt-5" data-bs-ride="carousel">
                <h2 class="section-title mb-4"><?php echo t('related_products'); ?></h2>
                <div class="carousel-inner">
                    <?php $isFirst = true; ?>
                    <?php foreach ($related_chunks as $chunk): ?>
                        <div class="carousel-item <?php echo $isFirst ? 'active' : ''; ?>">
                            <div class="row justify-content-center g-3">
                                <?php foreach ($chunk as $rel): ?>
                                    <div class="col-6 col-sm-4 col-md-3 text-center px-3">
                                        <a href="product-detail.php?id=<?php echo (int)$rel['product_id']; ?>" class="text-decoration-none">
                                            <div class="card product-card" style="border: 1px solid var(--border-color);">
                                                <img src="<?php echo htmlspecialchars($rel['image'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                    class="card-img-top" 
                                                    style="height: 200px; object-fit: cover;" 
                                                    alt="<?php echo htmlspecialchars($rel['name'], ENT_QUOTES, 'UTF-8'); ?>">
                                                <div class="card-body">
                                                    <h6 class="card-title text-truncate"><?php echo htmlspecialchars($rel['name'], ENT_QUOTES, 'UTF-8'); ?></h6>
                                                    <p class="product-price small mb-0">$<?php echo number_format($rel['price'], 2); ?></p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php $isFirst = false; ?>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#relatedProductsCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#relatedProductsCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        <?php endif; ?>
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
                    $('#cart-badge-container').load('includes/header.php #cart-badge-container > *');
                    
                    // Reset quantity selector back to 1
                    if (qtyInput.length) {
                        qtyInput.val(1);
                    }
                    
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
